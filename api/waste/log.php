<?php
/**
 * Waste Logging API
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Database.php';

checkAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);
$required = ['menu_item_id', 'quantity', 'reason'];
foreach ($required as $field) {
    if (empty($data[$field])) {
        sendResponse(['error' => "Field $field is required"], 400);
    }
}

$db = Database::getInstance()->getConnection();
$restaurantId = $_SESSION['restaurant_id'];
$userId = $_SESSION['user_id'];

$sql = "INSERT INTO waste_logs (restaurant_id, user_id, menu_item_id, quantity, reason) VALUES (?, ?, ?, ?, ?)";
$stmt = $db->prepare($sql);

if (
    $stmt->execute([
        $restaurantId,
        $userId,
        $data['menu_item_id'],
        $data['quantity'],
        $data['reason']
    ])
) {
    // Check if frequent waste (Predictive logic trigger)
    $stmt = $db->prepare("SELECT COUNT(*) as cnt FROM waste_logs WHERE menu_item_id = ? AND logged_at > DATE_SUB(NOW(), INTERVAL 7 DAY)");
    $stmt->execute([$data['menu_item_id']]);
    if ($stmt->fetch()['cnt'] > 5) {
        $db->prepare("UPDATE menu_items SET is_frequently_wasted = TRUE WHERE id = ?")->execute([$data['menu_item_id']]);

        // Create Alert
        $db->prepare("INSERT INTO alerts (restaurant_id, type, message) VALUES (?, 'warning', ?)")
            ->execute([$restaurantId, "High waste detected for menu item ID: " . $data['menu_item_id']]);
    }

    sendResponse(['success' => true]);
} else {
    sendResponse(['error' => 'Failed to log waste'], 500);
}
?>