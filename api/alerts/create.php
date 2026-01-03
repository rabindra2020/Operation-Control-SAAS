<?php
/**
 * Manual Alert Creation API
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Database.php';

checkAuth(); // Any authenticated user (Owner, Manager, Staff) can create an alert

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['message']) || empty($data['type'])) {
    sendResponse(['error' => 'Message and type are required'], 400);
}

$db = Database::getInstance()->getConnection();
$restaurantId = $_SESSION['restaurant_id'];
$userName = $_SESSION['user_name'];

try {
    $stmt = $db->prepare("INSERT INTO alerts (restaurant_id, type, message) VALUES (?, ?, ?)");
    $fullMessage = "[" . $userName . "]: " . $data['message'];

    $stmt->execute([
        $restaurantId,
        $data['type'], // info, warning, urgent
        $fullMessage
    ]);

    sendResponse(['success' => true, 'message' => 'Alert broadcasted to all dashboards!']);
} catch (Exception $e) {
    sendResponse(['error' => 'Failed to create alert'], 500);
}
?>