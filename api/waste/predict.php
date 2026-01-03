<?php
/**
 * Predictive Waste & Inventory API
 * Uses historical sales and waste patterns to suggest optimizations.
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Database.php';

checkAuth(ROLE_MANAGER);

$db = Database::getInstance()->getConnection();
$restaurantId = $_SESSION['restaurant_id'];

// Prediction Logic: 
// Simple Move: (Avg Daily Sales * 1.2 Forecast) - (Avg daily Waste) = Suggested Prep
$sql = "SELECT m.id, m.name, 
        AVG(s.quantity_sold) as avg_sales,
        AVG(w.quantity) as avg_waste,
        (AVG(s.quantity_sold) * 1.2) as predicted_need
        FROM menu_items m
        LEFT JOIN item_sales s ON m.id = s.menu_item_id
        LEFT JOIN waste_logs w ON m.id = w.menu_item_id
        WHERE m.restaurant_id = ?
        GROUP BY m.id
        HAVING avg_waste > 0 OR avg_sales > 0";

$stmt = $db->prepare($sql);
$stmt->execute([$restaurantId]);
$predictions = $stmt->fetchAll();

$suggestions = [];
foreach ($predictions as $p) {
    if ($p['avg_waste'] > ($p['avg_sales'] * 0.2)) {
        $suggestions[] = [
            'item' => $p['name'],
            'alert' => 'CRITICAL WASTE',
            'action' => 'Reduce prep by ' . round(($p['avg_waste'] * 0.5), 1) . ' units daily.',
            'level' => 'danger'
        ];
    } elseif ($p['predicted_need'] > 0) {
        $suggestions[] = [
            'item' => $p['name'],
            'alert' => 'INVENTORY ADVICE',
            'action' => 'Suggested prep for tomorrow: ' . ceil($p['predicted_need']) . ' units',
            'level' => 'info'
        ];
    }
}

sendResponse($suggestions);
?>