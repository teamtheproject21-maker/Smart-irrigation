<?php
// ============================================
// config/db.php - Database Connection
// ============================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Database Configuration (override via backend/.env or environment variables)
function loadEnv($path) {
    if (!file_exists($path)) return [];
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $env = [];
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (!strpos($line, '=')) continue;
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        $value = trim($value, "\"'");
        $env[$name] = $value;
    }
    return $env;
}

$env = loadEnv(__DIR__ . '/../.env');

define('DB_HOST', getenv('DB_HOST') ?: ($env['DB_HOST'] ?? 'localhost'));
define('DB_USER', getenv('DB_USER') ?: ($env['DB_USER'] ?? 'root'));
define('DB_PASS', getenv('DB_PASS') ?: ($env['DB_PASS'] ?? ''));
define('DB_NAME', getenv('DB_NAME') ?: ($env['DB_NAME'] ?? 'smart_irrigation'));
define('DB_PORT', intval(getenv('DB_PORT') ?: ($env['DB_PORT'] ?? 3306)));

// Create Connection using PDO
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
        )
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database Connection Error: ' . $e->getMessage()
    ]);
    exit();
}

// Helper function to response
function sendResponse($success, $message, $data = null, $code = 200) {
    http_response_code($code);
    $response = [
        'success' => $success,
        'message' => $message
    ];
    if ($data !== null) {
        $response['data'] = $data;
    }
    echo json_encode($response);
    exit();
}
?>
