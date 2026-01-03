<?php
/**
 * Menu Update API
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

// Multi-tenant check: ensuring item belongs to this restaurant
$check = $db->prepare("SELECT id FROM menu_items WHERE id = ? AND restaurant_id = ?");
$check->execute([$data['id'], $restaurantId]);
if (!$check->fetch()) {
    sendResponse(['error' => 'Item not found or access denied'], 404);
}

$sql = "UPDATE menu_items SET name = ?, description = ?, price = ?, category = ?, is_available = ? WHERE id = ?";
$stmt = $db->prepare($sql);

$isAvailable = isset($data['is_available']) ? ($data['is_available'] ? 1 : 0) : 1;

if (
    $stmt->execute([
        $data['name'],
        $data['description'] ?? '',
        $data['price'],
        $data['category'],
        $isAvailable,
        $data['id']
    ])
) {
    sendResponse(['success' => true]);
} else {
    sendResponse(['error' => 'Failed to update menu item'], 500);
}
?>