<?php
/**
 * Alerts Fetch API
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Database.php';

checkAuth();

$db = Database::getInstance()->getConnection();
$restaurantId = $_SESSION['restaurant_id'];

$stmt = $db->prepare("SELECT * FROM alerts WHERE restaurant_id = ? AND is_read = FALSE ORDER BY created_at DESC");
$stmt->execute([$restaurantId]);
$alerts = $stmt->fetchAll();

sendResponse($alerts);
?>