<?php
/**
 * Login API Endpoint
 */

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../lib/Auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['username']) || !isset($data['password'])) {
    sendResponse(['error' => 'Username and password required'], 400);
}

$user = Auth::login($data['username'], $data['password']);

if ($user) {
    sendResponse([
        'success' => true,
        'user' => [
            'id' => $user['id'],
            'name' => $user['name'],
            'role' => $user['role'],
            'restaurant_name' => $user['restaurant_name']
        ]
    ]);
} else {
    sendResponse(['error' => 'Invalid credentials'], 401);
}
?>