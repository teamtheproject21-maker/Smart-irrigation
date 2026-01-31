<?php
// ============================================
// api/getSensors.php - Get Latest Sensor Readings
// ============================================

require_once '../config/db.php';
require_once '../middleware/auth.php';

// Check authentication
checkAuth();

try {
    // Get latest sensor readings
    $stmt = $pdo->query('
        SELECT 
            id,
            soil_moisture,
            rain_sensor,
            created_at
        FROM sensors
        ORDER BY created_at DESC
        LIMIT 1
    ');
    $sensor = $stmt->fetch();

    if (!$sensor) {
        sendResponse(true, 'No sensor data available', [
            'soil_moisture' => 0,
            'rain_sensor' => 0,
            'created_at' => null
        ]);
    }

    sendResponse(true, 'Sensor data retrieved successfully', $sensor);

} catch (Exception $e) {
    sendResponse(false, 'Error: ' . $e->getMessage(), null, 500);
}
?>
