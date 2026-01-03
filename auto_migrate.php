<?php
/**
 * Auto Migration Helper
 * Run this to fix "Table not found" errors.
 */

require_once 'config.php';
require_once 'lib/Database.php';

echo "<h1>🛠️ OpControl Migration Helper</h1>";

try {
    $db = Database::getInstance()->getConnection();

    $sql = "
    CREATE TABLE IF NOT EXISTS `orders` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `restaurant_id` INT,
      `table_number` VARCHAR(10) NOT NULL,
      `status` ENUM('pending', 'preparing', 'served', 'cancelled') DEFAULT 'pending',
      `total_amount` DECIMAL(10,2) DEFAULT 0.00,
      `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS `order_items` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `order_id` INT,
      `menu_item_id` INT,
      `quantity` INT NOT NULL,
      `price` DECIMAL(10,2) NOT NULL,
      FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";

    $db->exec($sql);

    echo "✅ <strong style='color:green'>Success!</strong> Missing tables created.<br>";
    echo "<p>You can now go back to your <a href='public/index.php'>Dashboard</a> or <a href='public/order_history.php'>Order History</a>.</p>";

} catch (Exception $e) {
    echo "❌ <strong style='color:red'>Migration Failed:</strong> " . $e->getMessage();
}
?>