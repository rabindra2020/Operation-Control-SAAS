<?php
/**
 * Menu Delete API
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Database.php';

checkAuth(ROLE_OWNER);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);
if (empty($data['id'])) {
    sendResponse(['error' => 'ID required'], 400);
}

$db = Database::getInstance()->getConnection();
$restaurantId = $_SESSION['restaurant_id'];

$stmt = $db->prepare("DELETE FROM menu_items WHERE id = ? AND restaurant_id = ?");
if ($stmt->execute([$data['id'], $restaurantId])) {
    sendResponse(['success' => true]);
} else {
    sendResponse(['error' => 'Failed to delete menu item'], 500);
}
?>