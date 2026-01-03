<?php
/**
 * Registration API Endpoint (Owner only or first setup)
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Auth.php';

// Check if first user or owner
// For MVP, we allow open registration for owners to create their restaurants
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);

// Validation
$required = ['name', 'username', 'password', 'restaurant_name'];
foreach ($required as $field) {
    if (empty($data[$field])) {
        sendResponse(['error' => "Field $field is required"], 400);
    }
}

$db = Database::getInstance()->getConnection();

try {
    $db->beginTransaction();

    // 1. Create Restaurant
    $stmt = $db->prepare("INSERT INTO restaurants (name) VALUES (?)");
    $stmt->execute([$data['restaurant_name']]);
    $restaurantId = $db->lastInsertId();

    // 2. Create User (Owner)
    $userData = [
        'restaurant_id' => $restaurantId,
        'name' => $data['name'],
        'username' => $data['username'],
        'password' => $data['password'],
        'role' => 'owner'
    ];

    if (Auth::register($userData)) {
        $db->commit();
        sendResponse(['success' => true, 'message' => 'Restaurant and Owner account created']);
    } else {
        $db->rollBack();
        sendResponse(['error' => 'Failed to create user'], 500);
    }

} catch (Exception $e) {
    if ($db->inTransaction())
        $db->rollBack();
    sendResponse(['error' => $e->getMessage()], 500);
}
?>