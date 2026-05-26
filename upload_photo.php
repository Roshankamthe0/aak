<?php
// ============================================================
// upload_photo.php
//   POST multipart/form-data:
//     photo   (file)   – the image
//     mNumber (string) – family M number
//     extra   (string) – if "1", save as extra photo (not profile)
// ============================================================
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'POST only']);
    exit;
}

$mNumber = trim($_POST['mNumber'] ?? '');
if (!$mNumber) {
    echo json_encode(['success' => false, 'error' => 'M नंबर आवश्यक आहे']);
    exit;
}

if (empty($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'error' => 'फोटो अपलोड अयशस्वी']);
    exit;
}

$allowed = ['image/jpeg', 'image/png', 'image/webp'];
$mime    = mime_content_type($_FILES['photo']['tmp_name']);
if (!in_array($mime, $allowed)) {
    echo json_encode(['success' => false, 'error' => 'फक्त JPG, PNG, WebP परवानगी आहे']);
    exit;
}

if ($_FILES['photo']['size'] > 5 * 1024 * 1024) {
    echo json_encode(['success' => false, 'error' => 'फोटो 5MB पेक्षा लहान असावा']);
    exit;
}

$ext      = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime];
$photoDir = __DIR__ . '/photos/';
if (!is_dir($photoDir)) mkdir($photoDir, 0755, true);

$pdo     = getDB();
$isExtra = (isset($_POST['extra']) && $_POST['extra'] === '1');

if ($isExtra) {
    // ── Extra photo: save with unique timestamp name ──────────
    $filename = 'extra_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $mNumber)
              . '_' . time() . '_' . rand(100, 999) . '.' . $ext;
    $destPath = $photoDir . $filename;
    $webPath  = 'photos/' . $filename;

    if (!move_uploaded_file($_FILES['photo']['tmp_name'], $destPath)) {
        echo json_encode(['success' => false, 'error' => 'फाईल सेव्ह अयशस्वी']);
        exit;
    }

    // Create table if not exists (safe fallback)
    $pdo->exec("CREATE TABLE IF NOT EXISTS extra_photos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        m_number VARCHAR(20) NOT NULL,
        photo_path VARCHAR(300) NOT NULL,
        uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $ins = $pdo->prepare("INSERT INTO extra_photos (m_number, photo_path) VALUES (?, ?)");
    $ins->execute([$mNumber, $webPath]);

    echo json_encode(['success' => true, 'photoPath' => $webPath]);

} else {
    // ── Profile photo: replace existing ──────────────────────
    $old = $pdo->prepare("SELECT photo_path FROM families WHERE m_number = ?");
    $old->execute([$mNumber]);
    $oldRow = $old->fetch();
    if ($oldRow && $oldRow['photo_path']) {
        $oldFile = __DIR__ . '/' . ltrim($oldRow['photo_path'], '/');
        if (file_exists($oldFile)) unlink($oldFile);
    }

    $filename = 'photo_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $mNumber) . '.' . $ext;
    $destPath = $photoDir . $filename;
    $webPath  = 'photos/' . $filename;

    if (!move_uploaded_file($_FILES['photo']['tmp_name'], $destPath)) {
        echo json_encode(['success' => false, 'error' => 'फाईल सेव्ह अयशस्वी']);
        exit;
    }

    $upd = $pdo->prepare("UPDATE families SET photo_path = ? WHERE m_number = ?");
    $upd->execute([$webPath, $mNumber]);

    echo json_encode(['success' => true, 'photoPath' => $webPath]);
}
