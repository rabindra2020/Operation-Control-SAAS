<?php
/**
 * Update Order Status API
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Database.php';

checkAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['id']) || empty($data['status'])) {
    sendResponse(['error' => 'Order ID and status are required'], 400);
}

$db = Database::getInstance()->getConnection();
$restaurantId = $_SESSION['restaurant_id'];

try {
    $stmt = $db->prepare("UPDATE orders SET status = ? WHERE id = ? AND restaurant_id = ?");
    $stmt->execute([$data['status'], $data['id'], $restaurantId]);

    sendResponse(['success' => true, 'message' => 'Status updated!']);
} catch (Exception $e) {
    sendResponse(['error' => 'Update failed'], 500);
}
?>