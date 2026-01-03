<?php
/**
 * Logout API Endpoint
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Auth.php';

Auth::logout();
sendResponse(['success' => true]);
?>