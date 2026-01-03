<?php
/**
 * Menu List API
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Database.php';

// Public access allowed for QR menu
$db = Database::getInstance()->getConnection();

$restaurantId = $_GET['restaurant_id'] ?? ($_SESSION['restaurant_id'] ?? null);

if (!$restaurantId) {
    sendResponse(['error' => 'Restaurant ID missing'], 400);
}

$stmt = $db->prepare("SELECT * FROM menu_items WHERE restaurant_id = ? AND is_available = TRUE");
$stmt->execute([$restaurantId]);
$items = $stmt->fetchAll();

sendResponse($items);
?>