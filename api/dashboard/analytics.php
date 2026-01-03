<?php
/**
 * Premium Analytics API
 * Provides deep insights into waste, sales, and efficiency.
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Database.php';

checkAuth(ROLE_OWNER); // Premium tier feature

$db = Database::getInstance()->getConnection();
$restaurantId = $_SESSION['restaurant_id'];

// 1. Waste Trends (Last 7 days)
$wasteTrend = $db->prepare("SELECT DATE(logged_at) as date, SUM(quantity) as volume 
                            FROM waste_logs 
                            WHERE restaurant_id = ? AND logged_at > DATE_SUB(NOW(), INTERVAL 7 DAY)
                            GROUP BY DATE(logged_at) ORDER BY date ASC");
$wasteTrend->execute([$restaurantId]);

// 2. Best vs Most Wasted Items
$topWasted = $db->prepare("SELECT m.name, SUM(w.quantity) as total 
                            FROM waste_logs w 
                            JOIN menu_items m ON w.menu_item_id = m.id 
                            WHERE w.restaurant_id = ? 
                            GROUP BY m.id ORDER BY total DESC LIMIT 5");
$topWasted->execute([$restaurantId]);

// 3. Efficiency Score (SOP Completion vs Waste)
$efficiency = $db->prepare("SELECT 
    (SELECT COUNT(*) FROM daily_tasks dt JOIN sops s ON dt.sop_id = s.id WHERE s.restaurant_id = ?) as completed_sops,
    (SELECT SUM(quantity) FROM waste_logs WHERE restaurant_id = ?) as total_waste");
$efficiency->execute([$restaurantId, $restaurantId]);

sendResponse([
    'waste_trend' => $wasteTrend->fetchAll(),
    'top_wasted' => $topWasted->fetchAll(),
    'efficiency' => $efficiency->fetch()
]);
?>