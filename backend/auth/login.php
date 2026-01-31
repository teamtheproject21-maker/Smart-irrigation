<?php
// ============================================
// auth/login.php - User Login
// ============================================

require_once '../config/db.php';

// Handle only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Invalid Request Method', null, 405);
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['username']) || !isset($input['password'])) {
    sendResponse(false, 'Username and Password are required', null, 400);
}

$username = trim($input['username']);
$password = trim($input['password']);

if (empty($username) || empty($password)) {
    sendResponse(false, 'Username and Password cannot be empty', null, 400);
}

try {
    // Enforce single allowed user: admin / 123456789
    if ($username !== 'admin') {
        sendResponse(false, 'Username or Password is incorrect', null, 401);
    }

    // Fetch admin user record to get id (if exists)
    $stmt = $pdo->prepare('SELECT id, username FROM users WHERE username = ?');
    $stmt->execute(['admin']);
    $user = $stmt->fetch();

    if (!$user) {
        // If admin record missing in DB, fail safely
        sendResponse(false, 'Username or Password is incorrect', null, 401);
    }

    // Check plain password (must be exactly '123456789')
    if ($password !== '123456789') {
        sendResponse(false, 'Username or Password is incorrect', null, 401);
    }

    // Generate token for session
    $token = hash('sha256', $user['id'] . $user['username'] . time());

    // Save token and update last_login in database
    $stmt = $pdo->prepare('UPDATE users SET token = ?, last_login = NOW() WHERE id = ?');
    $stmt->execute([$token, $user['id']]);

    sendResponse(true, 'Login Successful', [
        'userId' => $user['id'],
        'username' => $user['username'],
        'token' => $token
    ], 200);

} catch (Exception $e) {
    sendResponse(false, 'Login Error: ' . $e->getMessage(), null, 500);
}
?>
