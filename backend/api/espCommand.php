<?php
// ============================================
// api/espCommand.php - ESP32 Commands Handler
// ============================================

require_once '../config/db.php';

// Accept ESP32 requests (can add ESP32 token validation)
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['action'])) {
    sendResponse(false, 'Action parameter is required', null, 400);
}

$action = $input['action'];

try {
    switch ($action) {
        case 'getCommands':
            // Get pending commands for ESP32
            $stmt = $pdo->query('
                SELECT id, command_type, command_data, created_at
                FROM esp_commands
                WHERE executed = 0
                ORDER BY created_at ASC
                LIMIT 10
            ');
            $commands = $stmt->fetchAll();

            if (!empty($commands)) {
                // Mark commands as executed
                $ids = array_column($commands, 'id');
                $placeholders = implode(',', array_fill(0, count($ids), '?'));
                $stmt = $pdo->prepare("UPDATE esp_commands SET executed = 1 WHERE id IN ($placeholders)");
                $stmt->execute($ids);
            }

            sendResponse(true, 'Commands retrieved', $commands);
            break;

        case 'getMode':
            // Get current mode (AUTO/MANUAL)
            $stmt = $pdo->query('
                SELECT mode_type, updated_at
                FROM mode_settings
                ORDER BY updated_at DESC
                LIMIT 1
            ');
            $mode = $stmt->fetch();

            sendResponse(true, 'Mode retrieved', $mode ? $mode : ['mode_type' => 'MANUAL']);
            break;

        case 'logMessage':
            // Log message from ESP32
            if (!isset($input['message'])) {
                sendResponse(false, 'Message parameter is required', null, 400);
            }

            $stmt = $pdo->prepare('
                INSERT INTO esp_logs (message, created_at)
                VALUES (?, NOW())
            ');
            $stmt->execute([$input['message']]);

            sendResponse(true, 'Message logged');
            break;

        default:
            sendResponse(false, 'Unknown action', null, 400);
    }

} catch (Exception $e) {
    sendResponse(false, 'Error: ' . $e->getMessage(), null, 500);
}
?>
