<?php
/**
 * Menu Create API
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Database.php';

checkAuth(ROLE_OWNER); // Only owner/manager can create

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);
$required = ['name', 'price', 'category'];
foreach ($required as $field) {
    if (empty($data[$field])) {
        sendResponse(['error' => "Field $field is required"], 400);
    }
}

$db = Database::getInstance()->getConnection();
$restaurantId = $_SESSION['restaurant_id'];

$sql = "INSERT INTO menu_items (restaurant_id, name, description, price, category, image_url) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $db->prepare($sql);

if (
    $stmt->execute([
        $restaurantId,
        $data['name'],
        $data['description'] ?? '',
        $data['price'],
        $data['category'],
        $data['image_url'] ?? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c' // Default
    ])
) {
    sendResponse(['success' => true, 'id' => $db->lastInsertId()]);
} else {
    sendResponse(['error' => 'Failed to create menu item'], 500);
}
?>