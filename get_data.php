<?php
// ============================================================
// get_data.php
//   GET ?m=M-KD-0001   → single family record + members
//   GET ?all=1          → all families (for admin panel)
//   GET (no params)     → all families
// ============================================================
require_once 'config.php';

$pdo = getDB();

try {
    $mNumber = isset($_GET['m']) ? trim($_GET['m']) : null;

    if ($mNumber) {
        // ── Single record ────────────────────────────────────
        $stmt = $pdo->prepare("SELECT * FROM families WHERE m_number = ?");
        $stmt->execute([$mNumber]);
        $family = $stmt->fetch();

        if (!$family) {
            echo json_encode(['success' => false, 'error' => "M नंबर '$mNumber' सापडला नाही"]);
            exit;
        }

        $mStmt = $pdo->prepare("SELECT * FROM members WHERE m_number = ? ORDER BY id");
        $mStmt->execute([$mNumber]);
        $members = $mStmt->fetchAll();

        // Extra photos
        try {
            $epStmt = $pdo->prepare("SELECT photo_path FROM extra_photos WHERE m_number = ? ORDER BY uploaded_at");
            $epStmt->execute([$mNumber]);
            $extraPhotos = array_column($epStmt->fetchAll(), 'photo_path');
        } catch (Exception $e) { $extraPhotos = []; }

        echo json_encode([
            'success' => true,
            'data'    => formatFamily($family, $members, $extraPhotos),
        ]);

    } else {
        // ── All records (admin panel) ────────────────────────
        $families = $pdo->query("SELECT * FROM families ORDER BY submitted_at DESC")->fetchAll();
        $allMembers = $pdo->query("SELECT * FROM members ORDER BY family_id, id")->fetchAll();

        // Group members by m_number
        $memberMap = [];
        foreach ($allMembers as $m) {
            $memberMap[$m['m_number']][] = $m;
        }

        // Extra photos grouped by m_number
        try {
            $allExtra = $pdo->query("SELECT m_number, photo_path FROM extra_photos ORDER BY uploaded_at")->fetchAll();
            $extraMap = [];
            foreach ($allExtra as $ep) {
                $extraMap[$ep['m_number']][] = $ep['photo_path'];
            }
        } catch (Exception $e) { $extraMap = []; }

        $result = [];
        foreach ($families as $f) {
            $result[] = formatFamily($f, $memberMap[$f['m_number']] ?? [], $extraMap[$f['m_number']] ?? []);
        }

        echo json_encode(['success' => true, 'data' => $result]);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

// ── Helpers ─────────────────────────────────────────────────
function formatFamily(array $f, array $members, array $extraPhotos = []): array {
    return [
        'id'               => (int)$f['id'],
        'mNumber'          => $f['m_number'],
        'village'          => $f['village'],
        'vasti'            => $f['vasti'],
        'familyType'       => $f['family_type'],
        'memberCount'      => (int)$f['member_count'],
        'headName'         => $f['head_name'],
        'headGender'       => $f['head_gender'],
        'headDOB'          => $f['head_dob'],
        'headMobile'       => $f['head_mobile'],
        'occupation'       => $f['occupation'],
        'education'        => $f['education'],
        'marriedStatus'    => $f['married_status'],
        'hasAadhar'        => (bool)$f['has_aadhar'],
        'aadharNumber'     => $f['aadhar_number'],
        'hasAyushman'      => (bool)$f['has_ayushman'],
        'ayushmanId'       => $f['ayushman_id'],
        'hasIllness'       => (bool)$f['has_illness'],
        'illnessDesc'      => $f['illness_desc'],
        'illnessCert'      => $f['illness_cert'],
        'illnessTreatment' => $f['illness_treatment'],
        'hasOperation'     => (bool)$f['has_operation'],
        'operationDesc'    => $f['operation_desc'],
        'isPregnant'       => (bool)$f['is_pregnant'],
        'pregnancyMonths'  => (int)$f['pregnancy_months'],
        'menstrualRegular' => $f['menstrual_regular'],
        'nextVisit'        => $f['next_visit'],
        'photoPath'        => $f['photo_path'] ? $f['photo_path'] : null,
        'extraPhotos'      => $extraPhotos,
        'submittedAt'      => $f['submitted_at'],
        'updatedAt'        => $f['updated_at'],
        'members'          => array_map('formatMember', $members),
    ];
}

function formatMember(array $m): array {
    return [
        'id'               => (int)$m['id'],
        'name'             => $m['name'],
        'relation'         => $m['relation'],
        'gender'           => $m['gender'],
        'dob'              => $m['dob'],
        'aadhar'           => $m['aadhar'],
        'hasAyushman'      => (bool)$m['has_ayushman'],
        'ayushmanId'       => $m['ayushman_id'],
        'married'          => $m['married'],
        'occupation'       => $m['occupation'],
        'education'        => $m['education'],
        'hasIllness'       => (bool)$m['has_illness'],
        'illnessDesc'      => $m['illness_desc'],
        'illnessCert'      => $m['illness_cert'],
        'illnessTreatment' => $m['illness_treatment'],
        'hasOperation'     => (bool)$m['has_operation'],
        'operationDesc'    => $m['operation_desc'],
        'isPregnant'       => (bool)$m['is_pregnant'],
        'pregnancyMonths'  => (int)$m['pregnancy_months'],
        'menstrualRegular' => $m['menstrual_regular'],
        'nextVisit'        => $m['next_visit'],
    ];
}
