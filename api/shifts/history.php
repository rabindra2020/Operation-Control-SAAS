<?php
/**
 * Shift History API
 * Fetches all shifts for a restaurant, calculating duration in hours.
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Database.php';

checkAuth(ROLE_MANAGER); // Allow Managers and Owners

$db = Database::getInstance()->getConnection();
$restaurantId = $_SESSION['restaurant_id'];

// Query shifts with user names, calculated duration, and pay
$sql = "SELECT s.*, u.name as user_name, u.role as user_role, u.hourly_rate,
        TIMESTAMPDIFF(MINUTE, s.check_in, IFNULL(s.check_out, NOW())) / 60 as duration_hours
        FROM shifts s
        JOIN users u ON s.user_id = u.id
        WHERE u.restaurant_id = ?
        ORDER BY s.check_in DESC";

$stmt = $db->prepare($sql);
$stmt->execute([$restaurantId]);
$shifts = $stmt->fetchAll();

sendResponse($shifts);
?>