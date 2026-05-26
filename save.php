<?php
// ============================================================
// save.php – Create new registration OR update existing one
// POST JSON body → { isUpdate, mNumber (if update), ...fields, members[] }
// ============================================================
require_once 'config.php';

$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!$data) {
    echo json_encode(['success' => false, 'error' => 'Invalid JSON payload']);
    exit;
}

$pdo      = getDB();
$isUpdate = !empty($data['isUpdate']);

try {
    $pdo->beginTransaction();

    // ── Generate or use M-Number ─────────────────────────────
    if ($isUpdate) {
        $mNumber = $data['mNumber'] ?? '';
        if (!$mNumber) throw new Exception('M नंबर आवश्यक आहे (update साठी)');
        // Verify it exists
        $chk = $pdo->prepare("SELECT id FROM families WHERE m_number = ?");
        $chk->execute([$mNumber]);
        $existing = $chk->fetch();
        if (!$existing) throw new Exception("M नंबर सापडला नाही: $mNumber");
        $familyId = $existing['id'];
    } else {
        // New registration – generate M number
        $village = $data['village'] ?? '';
        $vCode   = villageCode($village);

        // Lock the counter row for this village
        $cntStmt = $pdo->prepare("SELECT last_num FROM m_counter WHERE village_code = ? FOR UPDATE");
        $cntStmt->execute([$vCode]);
        $row = $cntStmt->fetch();
        if (!$row) {
            // Insert if missing
            $pdo->prepare("INSERT INTO m_counter (village_code, last_num) VALUES (?, 0)")->execute([$vCode]);
            $nextNum = 1;
        } else {
            $nextNum = (int)$row['last_num'] + 1;
        }
        $pdo->prepare("UPDATE m_counter SET last_num = ? WHERE village_code = ?")->execute([$nextNum, $vCode]);
        $mNumber = sprintf('M-%s-%04d', $vCode, $nextNum);
    }

    // ── Build family row ─────────────────────────────────────
    $headDOB   = safeDate($data['headDOB']   ?? null);
    $nextVisit = safeDate($data['nextVisit'] ?? null);

    $familyFields = [
        'village'          => $data['village']          ?? '',
        'vasti'            => $data['vasti']             ?? '',
        'family_type'      => $data['familyType']        ?? '',
        'member_count'     => (int)($data['memberCount'] ?? 1),
        'head_name'        => $data['headName']          ?? '',
        'head_gender'      => $data['headGender']        ?? '',
        'head_dob'         => $headDOB,
        'head_mobile'      => $data['headMobile']        ?? '',
        'occupation'       => $data['occupation']        ?? '',
        'education'        => $data['education']         ?? '',
        'married_status'   => $data['marriedStatus']     ?? '',
        'has_aadhar'       => (int)!empty($data['hasAadhar']),
        'aadhar_number'    => $data['aadharNumber']      ?? '',
        'has_ayushman'     => (int)!empty($data['hasAyushman']),
        'ayushman_id'      => $data['ayushmanID'] ?? ($data['ayushmanId'] ?? ''),
        'has_illness'      => (int)!empty($data['hasIllness']),
        'illness_desc'     => $data['illnessDesc']       ?? '',
        'illness_cert'     => $data['illnessCert']       ?? '',
        'illness_treatment'=> $data['illnessTreatment']  ?? '',
        'has_operation'    => (int)!empty($data['hasOperation']),
        'operation_desc'   => $data['operationDesc']     ?? '',
        'is_pregnant'      => (int)!empty($data['isPregnant']),
        'pregnancy_months' => (int)($data['pregnancyMonths'] ?? 0),
        'menstrual_regular'=> $data['menstrualRegular']  ?? '',
        'next_visit'       => $nextVisit,
    ];

    if ($isUpdate) {
        // UPDATE existing family
        $setClauses = implode(', ', array_map(fn($k) => "`$k` = ?", array_keys($familyFields)));
        $stmt = $pdo->prepare("UPDATE families SET $setClauses WHERE m_number = ?");
        $stmt->execute([...array_values($familyFields), $mNumber]);

        // Delete old members and re-insert
        $pdo->prepare("DELETE FROM members WHERE m_number = ?")->execute([$mNumber]);
    } else {
        // INSERT new family
        $familyFields['m_number'] = $mNumber;
        $cols     = implode(', ', array_map(fn($k) => "`$k`", array_keys($familyFields)));
        $holders  = implode(', ', array_fill(0, count($familyFields), '?'));
        $stmt     = $pdo->prepare("INSERT INTO families ($cols) VALUES ($holders)");
        $stmt->execute(array_values($familyFields));
        $familyId = (int)$pdo->lastInsertId();
    }

    // For update, get family id
    if ($isUpdate) {
        $r2 = $pdo->prepare("SELECT id FROM families WHERE m_number = ?");
        $r2->execute([$mNumber]);
        $familyId = (int)$r2->fetchColumn();
    }

    // ── Insert members ───────────────────────────────────────
    $members = $data['members'] ?? [];
    if (!empty($members)) {
        $mStmt = $pdo->prepare("
            INSERT INTO members
              (family_id, m_number, name, relation, gender, dob, aadhar,
               has_ayushman, ayushman_id, married, occupation, education,
               has_illness, illness_desc, illness_cert, illness_treatment,
               has_operation, operation_desc,
               is_pregnant, pregnancy_months, menstrual_regular, next_visit)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
        ");
        foreach ($members as $m) {
            $mDOB       = safeDate($m['dob']       ?? null);
            $mNextVisit = safeDate($m['nextVisit'] ?? null);
            $mStmt->execute([
                $familyId,
                $mNumber,
                $m['name']              ?? '',
                $m['relation']          ?? '',
                $m['gender']            ?? '',
                $mDOB,
                $m['aadhar']            ?? '',
                (int)!empty($m['hasAyushman']),
                $m['ayushmanId']        ?? '',
                $m['married']           ?? '',
                $m['occupation']        ?? '',
                $m['education']         ?? '',
                (int)!empty($m['hasIllness']),
                $m['illnessDesc']       ?? '',
                $m['illnessCert']       ?? '',
                $m['illnessTreatment']  ?? '',
                (int)!empty($m['hasOperation']),
                $m['operationDesc']     ?? '',
                (int)!empty($m['isPregnant']),
                (int)($m['pregnancyMonths'] ?? 0),
                $m['menstrualRegular']  ?? '',
                $mNextVisit,
            ]);
        }
    }

    $pdo->commit();
    echo json_encode(['success' => true, 'mNumber' => $mNumber]);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
