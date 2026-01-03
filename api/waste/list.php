<?php
/**
 * Waste List API (Full History)
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Database.php';

checkAuth();

$db = Database::getInstance()->getConnection();
$restaurantId = $_SESSION['restaurant_id'];

$stmt = $db->prepare("SELECT w.*, m.name as item_name, u.name as user_name 
                      FROM waste_logs w 
                      JOIN menu_items m ON w.menu_item_id = m.id 
                      JOIN users u ON w.user_id = u.id
                      WHERE w.restaurant_id = ? 
                      ORDER BY w.logged_at DESC");
$stmt->execute([$restaurantId]);
$logs = $stmt->fetchAll();

sendResponse($logs);
?>