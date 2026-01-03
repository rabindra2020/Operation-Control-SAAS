<?php
/**
 * Update Staff Hourly Rate API
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Database.php';

checkAuth(ROLE_OWNER); // Only Owners can change pay rates

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['user_id']) || !isset($data['hourly_rate'])) {
    sendResponse(['error' => 'User ID and hourly rate are required'], 400);
}

$db = Database::getInstance()->getConnection();
$restaurantId = $_SESSION['restaurant_id'];

// Verify user belongs to same restaurant
$stmt = $db->prepare("SELECT id FROM users WHERE id = ? AND restaurant_id = ?");
$stmt->execute([$data['user_id'], $restaurantId]);
if (!$stmt->fetch()) {
    sendResponse(['error' => 'User not found or access denied'], 404);
}

$stmt = $db->prepare("UPDATE users SET hourly_rate = ? WHERE id = ?");
if ($stmt->execute([$data['hourly_rate'], $data['user_id']])) {
    sendResponse(['success' => true, 'message' => 'Pay rate updated successfully']);
} else {
    sendResponse(['error' => 'Failed to update pay rate'], 500);
}
?>