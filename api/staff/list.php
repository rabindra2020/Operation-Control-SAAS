<?php
/**
 * Staff List API
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Database.php';

checkAuth(ROLE_MANAGER);

$db = Database::getInstance()->getConnection();
$restaurantId = $_SESSION['restaurant_id'];

$stmt = $db->prepare("SELECT id, name, username, role, hourly_rate FROM users WHERE restaurant_id = ? ORDER BY role, name");
$stmt->execute([$restaurantId]);
$staff = $stmt->fetchAll();

sendResponse($staff);
?>