<?php
/**
 * Active Orders List API
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Database.php';

checkAuth();

$db = Database::getInstance()->getConnection();
$restaurantId = $_SESSION['restaurant_id'];

// Fetch orders from last 12 hours that are not served/cancelled
$stmt = $db->prepare("SELECT * FROM orders 
                      WHERE restaurant_id = ? AND status IN ('pending', 'preparing') 
                      AND created_at > DATE_SUB(NOW(), INTERVAL 12 HOUR)
                      ORDER BY created_at DESC");
$stmt->execute([$restaurantId]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($orders as &$order) {
    // Fetch items for each order
    $itemStmt = $db->prepare("SELECT oi.*, mi.name as item_name 
                             FROM order_items oi 
                             JOIN menu_items mi ON oi.menu_item_id = mi.id 
                             WHERE oi.order_id = ?");
    $itemStmt->execute([$order['id']]);
    $order['items'] = $itemStmt->fetchAll(PDO::FETCH_ASSOC);
}

sendResponse($orders);
?>