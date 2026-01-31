<?php
// ============================================
// middleware/auth.php - Authentication Check
// ============================================

function checkAuth() {
    $headers = getallheaders();
    $token = null;

    if (isset($headers['Authorization'])) {
        $parts = explode(' ', $headers['Authorization']);
        $token = isset($parts[1]) ? $parts[1] : null;
    }

    if (!$token || !validateToken($token)) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Unauthorized Access'
        ]);
        exit();
    }

    return $token;
}

function validateToken($token) {
    // Validate token against users table
    try {
        require_once __DIR__ . '/../config/db.php';
        $stmt = $pdo->prepare('SELECT id FROM users WHERE token = ? LIMIT 1');
        $stmt->execute([$token]);
        $row = $stmt->fetch();
        return $row ? true : false;
    } catch (Exception $e) {
        return false;
    }
}

function generateToken($userId, $username) {
    // Generate simple token (can be enhanced with JWT)
    return hash('sha256', $userId . $username . time());
}
?>
