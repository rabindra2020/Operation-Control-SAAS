<?php
/**
 * Customer Rating API
 * Allows customers to rate dishes via QR Menu.
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['menu_item_id']) || empty($data['rating'])) {
    sendResponse(['error' => 'Item and rating required'], 400);
}

$db = Database::getInstance()->getConnection();

try {
    $stmt = $db->prepare("INSERT INTO menu_feedback (menu_item_id, rating, comment) VALUES (?, ?, ?)");
    $stmt->execute([
        $data['menu_item_id'],
        $data['rating'],
        $data['comment'] ?? ''
    ]);

    // If rating is low, create an alert for the manager automatically
    if ($data['rating'] <= 2) {
        $itemStmt = $db->prepare("SELECT name, restaurant_id FROM menu_items WHERE id = ?");
        $itemStmt->execute([$data['menu_item_id']]);
        $item = $itemStmt->fetch();

        if ($item) {
            $msg = "🚨 LOW RATING ALERT: '{$item['name']}' just received {$data['rating']}/5 stars!";
            $db->prepare("INSERT INTO alerts (restaurant_id, type, message) VALUES (?, 'urgent', ?)")
                ->execute([$item['restaurant_id'], $msg]);
        }
    }

    sendResponse(['success' => true, 'message' => 'Thank you for your feedback!']);
} catch (Exception $e) {
    sendResponse(['error' => 'Failed to save feedback'], 500);
}
?>