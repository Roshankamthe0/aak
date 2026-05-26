<?php
// ============================================================
// config.php – Database connection
// ============================================================
define('DB_HOST', '127.0.0.1:3307');
define('DB_USER', 'root');       // Change to your MySQL username
define('DB_PASS', '');           // Change to your MySQL password
define('DB_NAME', 'aak_db');

// CORS – allow all origins (adjust for production)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4",
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'DB connection failed: ' . $e->getMessage()]);
            exit;
        }
    }
    return $pdo;
}

// Village code map
function villageCode(string $village): string {
    $map = [
        'खडकी'     => 'KD',
        'थोरादळे'  => 'TD',
        'पुणे'     => 'PN',
        'नाशिक'    => 'NK',
        'कोल्हापूर'=> 'KP',
    ];
    return $map[$village] ?? 'XX';
}

// Safe date conversion
function safeDate(?string $d): ?string {
    if (!$d || trim($d) === '') return null;
    try {
        $dt = new DateTime($d);
        return $dt->format('Y-m-d');
    } catch (Exception $e) {
        return null;
    }
}
