<?php
// ============================================
// api/getStatus.php - Get Pump and Motor Status
// ============================================

require_once '../config/db.php';
require_once '../middleware/auth.php';

checkAuth();

try {
    // Get pump status
    $stmt = $pdo->query('
        SELECT status, updated_at FROM pump_status
        ORDER BY updated_at DESC
        LIMIT 1
    ');
    $pump = $stmt->fetch();

    // Get motor status
    $stmt = $pdo->query('
        SELECT status, updated_at FROM motor_status
        ORDER BY updated_at DESC
        LIMIT 1
    ');
    $motor = $stmt->fetch();

    $data = [
        'pump' => $pump ? $pump['status'] : 'OFF',
        'motor' => $motor ? $motor['status'] : 'OFF',
        'pump_updated' => $pump ? $pump['updated_at'] : null,
        'motor_updated' => $motor ? $motor['updated_at'] : null
    ];

    sendResponse(true, 'Status retrieved successfully', $data);

} catch (Exception $e) {
    sendResponse(false, 'Error: ' . $e->getMessage(), null, 500);
}
?>
