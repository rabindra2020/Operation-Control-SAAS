<?php
/**
 * Cron Job: Daily Report Generation
 * Should be scheduled via crontab (e.g. 0 0 * * *)
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../lib/Database.php';

$db = Database::getInstance()->getConnection();

// Fetch all restaurants
$restaurants = $db->query("SELECT * FROM restaurants")->fetchAll();

foreach ($restaurants as $rest) {
    echo "Processing report for: " . $rest['name'] . "\n";

    // 1. Get high waste items
    $wasteStmt = $db->prepare("SELECT m.name, SUM(w.quantity) as total 
                               FROM waste_logs w 
                               JOIN menu_items m ON w.menu_item_id = m.id 
                               WHERE w.restaurant_id = ? AND w.logged_at > DATE_SUB(NOW(), INTERVAL 1 DAY)
                               GROUP BY m.id ORDER BY total DESC LIMIT 5");
    $wasteStmt->execute([$rest['id']]);
    $topWaste = $wasteStmt->fetchAll();

    // 2. SOP Completion rate
    $sopStmt = $db->prepare("SELECT COUNT(*) as completed FROM daily_tasks dt 
                              JOIN sops s ON dt.sop_id = s.id 
                              WHERE s.restaurant_id = ? AND dt.completed_at > DATE_SUB(NOW(), INTERVAL 1 DAY)");
    $sopStmt->execute([$rest['id']]);
    $completedCount = $sopStmt->fetch()['completed'];

    // 3. Format Report (Placeholder for Email/WhatsApp API)
    $report = "--- DAILY OPS REPORT [{$rest['name']}] ---\n";
    $report .= "Date: " . date('Y-m-d') . "\n";
    $report .= "SOPs Completed: $completedCount\n";
    $report .= "Top Wasted Items:\n";
    foreach ($topWaste as $w) {
        $report .= "- {$w['name']}: {$w['total']} units\n";
    }

    // Log report to file or send via Mail
    file_put_contents(__DIR__ . "/reports/daily_{$rest['id']}_" . date('Ymd') . ".txt", $report);

    echo "Report generated.\n";
}
?>