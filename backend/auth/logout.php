<?php
// ============================================
// auth/logout.php - User Logout
// ============================================

require_once '../config/db.php';

// Logout is simple - client removes token from localStorage
sendResponse(true, 'Logout Successful', null, 200);
?>
