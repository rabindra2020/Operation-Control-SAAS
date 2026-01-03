<?php
/**
 * Dashboard Summary API
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Database.php';

checkAuth();

$db = Database::getInstance()->getConnection();
$restaurantId = $_SESSION['restaurant_id'];

// 1. Waste Summary (Total Volume & Cost)
$stmt = $db->prepare("SELECT SUM(w.quantity) as total_waste, SUM(w.quantity * m.price) as total_cost 
                      FROM waste_logs w 
                      JOIN menu_items m ON w.menu_item_id = m.id 
                      WHERE w.restaurant_id = ? AND w.logged_at > DATE_SUB(NOW(), INTERVAL 30 DAY)");
$stmt->execute([$restaurantId]);
$waste = $stmt->fetch();

// 2. SOP Compliance
$stmt = $db->prepare("SELECT COUNT(*) as completed_sops FROM daily_tasks dt 
                      JOIN sops s ON dt.sop_id = s.id 
                      WHERE s.restaurant_id = ? AND dt.completed_at > CURDATE()");
$stmt->execute([$restaurantId]);
$sops = $stmt->fetch();

// 3. Leaderboard
$stmt = $db->prepare("SELECT name, score FROM users u 
                      JOIN staff_scores ss ON u.id = ss.user_id 
                      WHERE u.restaurant_id = ? ORDER BY score DESC LIMIT 5");
$stmt->execute([$restaurantId]);
$leaderboard = $stmt->fetchAll();

// 4. Recent Waste Logs
$stmt = $db->prepare("SELECT w.*, m.name as item_name 
                      FROM waste_logs w 
                      JOIN menu_items m ON w.menu_item_id = m.id 
                      WHERE w.restaurant_id = ? 
                      ORDER BY w.logged_at DESC");
$stmt->execute([$restaurantId]);
$recentWaste = $stmt->fetchAll();

// 5. Punctual Staff (Top attendance last 7 days)
$stmt = $db->prepare("SELECT u.name, COUNT(s.id) as shift_count 
                      FROM users u 
                      JOIN shifts s ON u.id = s.user_id 
                      WHERE u.restaurant_id = ? AND s.check_in > DATE_SUB(NOW(), INTERVAL 7 DAY)
                      GROUP BY u.id ORDER BY shift_count DESC LIMIT 3");
$stmt->execute([$restaurantId]);
$punctualStaff = $stmt->fetchAll();

// 6. Recent Menu Items
$stmt = $db->prepare("SELECT * FROM menu_items WHERE restaurant_id = ? ORDER BY id DESC");
$stmt->execute([$restaurantId]);
$recentMenu = $stmt->fetchAll();

// 7. Recent Shifts (For Admin Dashboard)
$stmt = $db->prepare("SELECT s.*, u.name as user_name, u.role as user_role, u.hourly_rate,
                      TIMESTAMPDIFF(MINUTE, s.check_in, IFNULL(s.check_out, NOW())) / 60 as duration_hours
                      FROM shifts s
                      JOIN users u ON s.user_id = u.id
                      WHERE u.restaurant_id = ?
                      ORDER BY s.check_in DESC LIMIT 5");
$stmt->execute([$restaurantId]);
$recentShifts = $stmt->fetchAll();

// 8. Current User Score
$userId = $_SESSION['user_id'];
$stmt = $db->prepare("SELECT score FROM staff_scores WHERE user_id = ?");
$stmt->execute([$userId]);
$userScore = $stmt->fetch();

sendResponse([
    'user_score' => $userScore['score'] ?? 0,
    'stats' => [
        'monthly_waste' => $waste['total_waste'] ?? 0,
        'monthly_waste_cost' => $waste['total_cost'] ?? 0,
        'today_sops' => $sops['completed_sops'] ?? 0,
    ],
    'leaderboard' => $leaderboard,
    'recent_waste' => $recentWaste,
    'punctual_staff' => $punctualStaff,
    'recent_menu' => $recentMenu,
    'recent_shifts' => $recentShifts
]);
?>