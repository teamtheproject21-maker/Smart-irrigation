<?php
// ============================================
// api/motorControl.php - Control Motors
// ============================================

require_once '../config/db.php';
require_once '../middleware/auth.php';

checkAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Only POST method allowed', null, 405);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['status'])) {
    sendResponse(false, 'Status parameter is required', null, 400);
}

$status = strtoupper($input['status']);

if ($status !== 'ON' && $status !== 'OFF') {
    sendResponse(false, 'Status must be ON or OFF', null, 400);
}

try {
    // Update motor status
    $stmt = $pdo->prepare('
        INSERT INTO motor_status (status, updated_at)
        VALUES (?, NOW())
        ON DUPLICATE KEY UPDATE
        status = ?, updated_at = NOW()
    ');
    $stmt->execute([$status, $status]);

    // Log action
    $message = "Motor control: " . $status;
    $stmt = $pdo->prepare('INSERT INTO esp_logs (message, created_at) VALUES (?, NOW())');
    $stmt->execute([$message]);

    sendResponse(true, 'Motor status updated to ' . $status, [
        'status' => $status,
        'updated_at' => date('Y-m-d H:i:s')
    ]);

} catch (Exception $e) {
    sendResponse(false, 'Error: ' . $e->getMessage(), null, 500);
}
?>
