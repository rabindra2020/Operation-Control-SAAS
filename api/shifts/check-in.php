<?php
/**
 * Shift Check-in API
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Database.php';

checkAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(['error' => 'Method not allowed'], 405);
}

$db = Database::getInstance()->getConnection();
$userId = $_SESSION['user_id'];

// Check if already checked in
$stmt = $db->prepare("SELECT id FROM shifts WHERE user_id = ? AND check_out IS NULL");
$stmt->execute([$userId]);
if ($stmt->fetch()) {
    sendResponse(['error' => 'Already checked in'], 400);
}

$stmt = $db->prepare("INSERT INTO shifts (user_id, check_in) VALUES (?, NOW())");
if ($stmt->execute([$userId])) {
    sendResponse(['success' => true, 'id' => $db->lastInsertId()]);
} else {
    sendResponse(['error' => 'Failed to check in'], 500);
}
?>