<?php
/**
 * OpControl Dummy Data Generator
 * Populations: 10 Menu Items, 5 Staff, 50 Waste Logs, 30 Shift Logs, 10 Alerts
 * Run via: http://localhost/opcontrol/seed_data.php
 */

require_once 'config.php';
require_once 'lib/Database.php';

$db = Database::getInstance()->getConnection();

echo "<h1>🌱 Seeding 100+ Data Points...</h1>";

try {
    // 1. Menu Items
    $menuItems = [
        ['Truffle Fries', 'House-cut with parmesan', 9.50, 'Starter'],
        ['Ribeye Steak', 'Grass-fed 12oz ribeye', 34.00, 'Main'],
        ['Margherita Pizza', 'San Marzano tomatoes, fresh basil', 14.00, 'Main'],
        ['Chocolate Fondant', 'Molten center with vanilla bean ice cream', 11.00, 'Dessert'],
        ['Grilled Salmon', 'Asparagus and lemon butter', 22.50, 'Main'],
        ['Caesar Salad', 'Classic recipe with anchovies', 12.00, 'Starter'],
        ['Cocktail Prawns', 'Marie Rose sauce', 15.00, 'Starter'],
        ['Apple Crumble', 'Warm with custard', 8.50, 'Dessert'],
        ['Chicken Curry', 'Thai green style with jasmine rice', 18.00, 'Main'],
        ['Bruschetta', 'Tomato, garlic, and balsamic', 7.50, 'Starter']
    ];

    $db->prepare("DELETE FROM menu_items WHERE restaurant_id = 1")->execute();
    $stmt = $db->prepare("INSERT INTO menu_items (restaurant_id, name, description, price, category) VALUES (1, ?, ?, ?, ?)");
    foreach ($menuItems as $m)
        $stmt->execute($m);
    echo "✅ 10 Menu Items added.<br>";

    // Get all item IDs
    $items = $db->query("SELECT id FROM menu_items WHERE restaurant_id = 1")->fetchAll(PDO::FETCH_COLUMN);

    // 2. Extra Staff
    $staff = [
        ['Bob Baker', 'bob', 'staff'],
        ['Charlie Cook', 'charlie', 'staff'],
        ['Diana Drinks', 'diana', 'staff'],
        ['Edward Entry', 'edward', 'manager']
    ];
    $pass = password_hash('password123', PASSWORD_DEFAULT);
    $stmt = $db->prepare("INSERT IGNORE INTO users (restaurant_id, name, username, password, role) VALUES (1, ?, ?, ?, ?)");
    foreach ($staff as $s)
        $stmt->execute([$s[0], $s[1], $pass, $s[2]]);
    echo "✅ Extra staff accounts created.<br>";

    // Get all staff IDs (including system defaults)
    $users = $db->query("SELECT id FROM users WHERE restaurant_id = 1 AND role != 'owner'")->fetchAll(PDO::FETCH_COLUMN);

    // 3. Waste Logs (Last 30 days)
    echo "⏳ Seeding 50 Waste Logs...<br>";
    $reasons = ['Expired', 'Dropped', 'Overcooked', 'Customer Return', 'Spoiled'];
    $stmt = $db->prepare("INSERT INTO waste_logs (restaurant_id, menu_item_id, user_id, quantity, reason, logged_at) VALUES (1, ?, ?, ?, ?, ?)");
    for ($i = 0; $i < 50; $i++) {
        $date = date('Y-m-d H:i:s', strtotime('-' . rand(0, 30) . ' days -' . rand(0, 23) . ' hours'));
        $stmt->execute([
            $items[array_rand($items)],
            $users[array_rand($users)],
            rand(1, 10),
            $reasons[array_rand($reasons)],
            $date
        ]);
    }

    // 4. Shift Logs (Last 14 days)
    echo "⏳ Seeding 30 Shift Logs...<br>";
    $stmt = $db->prepare("INSERT INTO shifts (restaurant_id, user_id, check_in, check_out) VALUES (1, ?, ?, ?)");
    for ($i = 0; $i < 30; $i++) {
        $userId = $users[array_rand($users)];
        $day = rand(1, 14);
        $checkIn = date('Y-m-d H:i:s', strtotime("-$day days " . rand(8, 11) . ":00:00"));
        $checkOut = date('Y-m-d H:i:s', strtotime("-$day days " . rand(16, 22) . ":00:00"));
        $stmt->execute([$userId, $checkIn, $checkOut]);
    }

    // 5. Staff Scores
    $stmt = $db->prepare("INSERT INTO staff_scores (user_id, score) VALUES (?, ?) ON DUPLICATE KEY UPDATE score = score + VALUES(score)");
    foreach ($users as $u) {
        $stmt->execute([$u, rand(50, 500)]);
    }

    // 7. Realistic Sales Data (Last 30 days) - Crucial for Predictive AI
    echo "⏳ Seeding 200 Sales Entries...<br>";
    $stmt = $db->prepare("INSERT INTO item_sales (restaurant_id, menu_item_id, quantity_sold, sale_date) VALUES (1, ?, ?, ?)");
    for ($i = 0; $i < 200; $i++) {
        $date = date('Y-m-d', strtotime('-' . rand(0, 30) . ' days'));
        $stmt->execute([
            $items[array_rand($items)],
            rand(5, 40),
            $date
        ]);
    }

    // 8. Active Table Orders (To show Live Table Board)
    echo "⏳ Seeding 5 Active Orders...<br>";
    $tables = ['1', '2', '3', 'VIP-1', 'BAR-2'];
    foreach ($tables as $t) {
        $db->prepare("INSERT INTO orders (restaurant_id, table_number, total_amount, status) VALUES (1, ?, ?, 'pending')")
            ->execute([$t, rand(50, 150)]);
        $orderId = $db->lastInsertId();

        $itemStmt = $db->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)");
        for ($j = 0; $j < rand(1, 4); $j++) {
            $itemStmt->execute([$orderId, $items[array_rand($items)], rand(1, 2), rand(10, 30)]);
        }
    }

    echo "<h2>🎉 DONE! 100+ data points ready for testing.</h2>";
    echo "<p>Go back to <a href='public/index.php'>Dashboard</a> to see the live orders, graphs and predictions!</p>";

} catch (Exception $e) {
    echo "<h1>❌ Error</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>