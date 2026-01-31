<?php
// ============================================
// api/updateSensors.php - Receive Sensor Data from ESP32
// ============================================

require_once '../config/db.php';

// Accept both authenticated users and ESP32 devices
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['soil_moisture']) || !isset($input['rain_sensor'])) {
    sendResponse(false, 'soil_moisture and rain_sensor are required', null, 400);
}

$soil_moisture = floatval($input['soil_moisture']);
$rain_sensor = intval($input['rain_sensor']);

// Validate ranges
if ($soil_moisture < 0 || $soil_moisture > 100) {
    sendResponse(false, 'soil_moisture must be between 0 and 100', null, 400);
}

if ($rain_sensor !== 0 && $rain_sensor !== 1) {
    sendResponse(false, 'rain_sensor must be 0 or 1', null, 400);
}

try {
    // Insert sensor data
    $stmt = $pdo->prepare('
        INSERT INTO sensors (soil_moisture, rain_sensor, created_at)
        VALUES (?, ?, NOW())
    ');
    $stmt->execute([$soil_moisture, $rain_sensor]);

    // Log to esp_logs
    $message = "Sensor Update: Soil=" . $soil_moisture . "%, Rain=" . ($rain_sensor ? "Detected" : "None");
    $stmt = $pdo->prepare('INSERT INTO esp_logs (message, created_at) VALUES (?, NOW())');
    $stmt->execute([$message]);

    sendResponse(true, 'Sensor data updated successfully', [
        'soil_moisture' => $soil_moisture,
        'rain_sensor' => $rain_sensor
    ]);

} catch (Exception $e) {
    sendResponse(false, 'Error: ' . $e->getMessage(), null, 500);
}
?>
