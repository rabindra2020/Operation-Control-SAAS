<?php
/**
 * Create Order API
 * Handles new orders from the QR menu.
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['restaurant_id']) || empty($data['table_number']) || empty($data['items'])) {
    sendResponse(['error' => 'Restaurant ID, table number, and items are required'], 400);
}

$db = Database::getInstance()->getConnection();

try {
    $db->beginTransaction();

    // 1. Calculate total and verify items
    $totalAmount = 0;
    $orderItems = [];

    foreach ($data['items'] as $item) {
        $stmt = $db->prepare("SELECT price, name FROM menu_items WHERE id = ? AND restaurant_id = ?");
        $stmt->execute([$item['id'], $data['restaurant_id']]);
        $menuItem = $stmt->fetch();

        if (!$menuItem) {
            throw new Exception("Invalid menu item: " . $item['id']);
        }

        $price = $menuItem['price'];
        $qty = (int) $item['quantity'];
        $totalAmount += ($price * $qty);

        $orderItems[] = [
            'id' => $item['id'],
            'name' => $menuItem['name'],
            'qty' => $qty,
            'price' => $price
        ];
    }

    // 2. Insert Order Header
    $stmt = $db->prepare("INSERT INTO orders (restaurant_id, table_number, total_amount) VALUES (?, ?, ?)");
    $stmt->execute([$data['restaurant_id'], $data['table_number'], $totalAmount]);
    $orderId = $db->lastInsertId();

    // 3. Insert Order Items
    $stmt = $db->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($orderItems as $oi) {
        $stmt->execute([$orderId, $oi['id'], $oi['qty'], $oi['price']]);
    }

    // 4. Create Live Alert for Staff
    $alertMsg = "🔔 NEW ORDER: Table #{$data['table_number']} placed an order for {$totalAmount}!";
    $stmt = $db->prepare("INSERT INTO alerts (restaurant_id, type, message) VALUES (?, 'info', ?)");
    $stmt->execute([$data['restaurant_id'], $alertMsg]);

    $db->commit();
    sendResponse(['success' => true, 'order_id' => $orderId, 'message' => 'Order placed successfully!']);

} catch (Exception $e) {
    $db->rollBack();
    sendResponse(['error' => $e->getMessage()], 500);
}
?>