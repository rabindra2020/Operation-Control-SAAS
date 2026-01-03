<?php
/**
 * Full Order History API
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Database.php';

// Ensure no output before headers
if (ob_get_level())
    ob_clean();

try {
    // Only Managers, Owners, and Staff
    checkAuth();

    $db = Database::getInstance()->getConnection();
    if (!isset($_SESSION['restaurant_id'])) {
        throw new Exception("Session expired or invalid restaurant ID");
    }
    // Staff now have access, so no redirection for them
    $restaurantId = $_SESSION['restaurant_id'];

    // Fetch all orders
    $stmt = $db->prepare("SELECT * FROM orders WHERE restaurant_id = ? ORDER BY created_at DESC");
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

} catch (Exception $e) {
    sendResponse(['error' => $e->getMessage()], 200); // Send as 200 to ensure JSON is parsed even if error
}
?>