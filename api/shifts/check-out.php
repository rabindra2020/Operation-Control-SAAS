<?php
/**
 * Shift Check-out API
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Database.php';

checkAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(['error' => 'Method not allowed'], 405);
}

$db = Database::getInstance()->getConnection();
$userId = $_SESSION['user_id'];

$stmt = $db->prepare("UPDATE shifts SET check_out = NOW() WHERE user_id = ? AND check_out IS NULL");
if ($stmt->execute([$userId])) {
    if ($stmt->rowCount() > 0) {
        // Increment gamification score
        $db->prepare("UPDATE staff_scores SET score = score + 10, streak_count = streak_count + 1 WHERE user_id = ?")
            ->execute([$userId]);

        sendResponse(['success' => true]);
    } else {
        sendResponse(['error' => 'No active shift found'], 404);
    }
} else {
    sendResponse(['error' => 'Failed to check out'], 500);
}
?>