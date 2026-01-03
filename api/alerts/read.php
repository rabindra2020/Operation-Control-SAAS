<?php
/**
 * Mark Alerts as Read API
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Database.php';

checkAuth();

$db = Database::getInstance()->getConnection();
$restaurantId = $_SESSION['restaurant_id'];

$stmt = $db->prepare("UPDATE alerts SET is_read = TRUE WHERE restaurant_id = ?");
$stmt->execute([$restaurantId]);

sendResponse(['success' => true]);
?>