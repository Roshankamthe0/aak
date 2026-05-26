<?php
// ============================================================
// migrate.php – Run once to add extra_photos table
// Open this file in browser: http://your-server/aak/migrate.php
// ============================================================
require_once 'config.php';
$pdo = getDB();
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS extra_photos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        m_number VARCHAR(20) NOT NULL,
        photo_path VARCHAR(300) NOT NULL,
        uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (m_number) REFERENCES families(m_number) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    echo "<h2 style='color:green;font-family:sans-serif'>✅ Migration यशस्वी! extra_photos table तयार झाली.</h2>";
    echo "<p style='font-family:sans-serif'>आता <a href='mayur.html'>mayur.html</a> वर जा.</p>";
} catch (Exception $e) {
    echo "<h2 style='color:red;font-family:sans-serif'>❌ Error: " . htmlspecialchars($e->getMessage()) . "</h2>";
}
