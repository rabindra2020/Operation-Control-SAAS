<?php
/**
 * Emergency Password Reset
 * Run this file once via http://localhost/opcontrol/emergency_reset.php
 */

require_once 'config.php';
require_once 'lib/Database.php';

$db = Database::getInstance()->getConnection();

$newHash = password_hash('password123', PASSWORD_DEFAULT);

try {
    // 1. Ensure the restaurant exists
    $db->prepare("INSERT IGNORE INTO restaurants (id, name, address, contact_email) VALUES (1, 'Elite Bistro', '123 Gourmet St', 'owner@elitebistro.com')")->execute();

    // 2. Update or Insert users with the exact password 'password123'
    $users = [
        ['admin', 'Admin Owner', 'owner'],
        ['manager', 'John Manager', 'manager'],
        ['alice', 'Alice Staff', 'staff']
    ];

    foreach ($users as $u) {
        $stmt = $db->prepare("INSERT INTO users (restaurant_id, username, name, password, role) 
                             VALUES (1, ?, ?, ?, ?) 
                             ON DUPLICATE KEY UPDATE password = ?");
        $stmt->execute([$u[0], $u[1], $newHash, $u[2], $newHash]);
    }

    echo "<h1>✅ Success!</h1>";
    echo "<p>All passwords have been reset to: <strong>password123</strong></p>";
    echo "<p>Try logging in now at <a href='public/login.php'>public/login.php</a></p>";
    echo "<p><em>Please delete this file (emergency_reset.php) for security after you login.</em></p>";

} catch (Exception $e) {
    echo "<h1>❌ Error</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>