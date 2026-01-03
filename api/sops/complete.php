<?php
/**
 * SOP Completion API
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Database.php';

checkAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);
if (empty($data['sop_id'])) {
    sendResponse(['error' => 'SOP ID required'], 400);
}

$db = Database::getInstance()->getConnection();
$userId = $_SESSION['user_id'];

$stmt = $db->prepare("INSERT INTO daily_tasks (sop_id, user_id) VALUES (?, ?)");
if ($stmt->execute([$data['sop_id'], $userId])) {
    // Reward points
    $db->prepare("UPDATE staff_scores SET score = score + 5 WHERE user_id = ?")
        ->execute([$userId]);

    sendResponse(['success' => true]);
} else {
    sendResponse(['error' => 'Failed to log SOP'], 500);
}
?>