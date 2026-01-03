-- Hospitality Operations Control System Database Migration
-- Database: opcontrol

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- 1. Restaurants Table (Multi-location)
CREATE TABLE IF NOT EXISTS `restaurants` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `address` TEXT,
  `contact_email` VARCHAR(100),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Users Table
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `restaurant_id` INT,
  `name` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('owner', 'manager', 'staff') NOT NULL,
  `last_login` DATETIME,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Menu Items Table
CREATE TABLE IF NOT EXISTS `menu_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `restaurant_id` INT,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT,
  `price` DECIMAL(10, 2) NOT NULL,
  `category` VARCHAR(50),
  `image_url` VARCHAR(255),
  `is_available` BOOLEAN DEFAULT TRUE,
  `is_frequently_wasted` BOOLEAN DEFAULT FALSE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Item Sales Table (Historical data for predictive waste)
CREATE TABLE IF NOT EXISTS `item_sales` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `menu_item_id` INT,
  `quantity_sold` INT NOT NULL,
  `sale_date` DATE NOT NULL,
  FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items`(`id`) ON DELETE CASCADE,
  INDEX (`sale_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Waste Logs Table
CREATE TABLE IF NOT EXISTS `waste_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `restaurant_id` INT,
  `user_id` INT,
  `menu_item_id` INT,
  `quantity` DECIMAL(10, 2) NOT NULL,
  `unit` VARCHAR(20) DEFAULT 'units',
  `reason` VARCHAR(255),
  `logged_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants`(`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
  FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. SOPs Definition Table
CREATE TABLE IF NOT EXISTS `sops` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `restaurant_id` INT,
  `role` ENUM('manager', 'staff') NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `frequency` ENUM('daily', 'weekly', 'shift_start', 'shift_end') DEFAULT 'daily',
  FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. Daily Tasks (SOP Completion)
CREATE TABLE IF NOT EXISTS `daily_tasks` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `sop_id` INT,
  `user_id` INT,
  `completed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `is_migrated_offline` BOOLEAN DEFAULT FALSE,
  FOREIGN KEY (`sop_id`) REFERENCES `sops`(`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 8. Shifts Table
CREATE TABLE IF NOT EXISTS `shifts` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT,
  `check_in` DATETIME NOT NULL,
  `check_out` DATETIME,
  `notes` TEXT,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 9. Staff Scores (Gamification)
CREATE TABLE IF NOT EXISTS `staff_scores` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT,
  `score` INT DEFAULT 0,
  `streak_count` INT DEFAULT 0,
  `badges` JSON,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 10. Menu Feedback Table
CREATE TABLE IF NOT EXISTS `menu_feedback` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `menu_item_id` INT,
  `rating` TINYINT CHECK (`rating` >= 1 AND `rating` <= 5),
  `comment` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 11. Alerts Table
CREATE TABLE IF NOT EXISTS `alerts` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `restaurant_id` INT,
  `type` ENUM('urgent', 'warning', 'info') NOT NULL,
  `message` TEXT NOT NULL,
  `is_read` BOOLEAN DEFAULT FALSE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 12. Orders Table
CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `restaurant_id` INT,
  `table_number` VARCHAR(10) NOT NULL,
  `status` ENUM('pending', 'preparing', 'served', 'cancelled') DEFAULT 'pending',
  `total_amount` DECIMAL(10,2) DEFAULT 0.00,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 13. Order Items Table
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT,
  `menu_item_id` INT,
  `quantity` INT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Example Data
INSERT INTO `restaurants` (`name`, `address`, `contact_email`) VALUES ('Elite Bistro', '123 Gourmet St, City', 'owner@elitebistro.com');

-- Password for 'admin' is 'password123' (hashed)
INSERT INTO `users` (`restaurant_id`, `name`, `username`, `password`, `role`) VALUES (1, 'Admin Owner', 'admin', '$2y$10$hvGNM/TWcW09lIhGDwWtZOYNI0F/SaOEZxGFTyPbu8w6bD/3/LIOy', 'owner');
INSERT INTO `users` (`restaurant_id`, `name`, `username`, `password`, `role`) VALUES (1, 'John Manager', 'manager', '$2y$10$hvGNM/TWcW09lIhGDwWtZOYNI0F/SaOEZxGFTyPbu8w6bD/3/LIOy', 'manager');
INSERT INTO `users` (`restaurant_id`, `name`, `username`, `password`, `role`) VALUES (1, 'Alice Staff', 'alice', '$2y$10$hvGNM/TWcW09lIhGDwWtZOYNI0F/SaOEZxGFTyPbu8w6bD/3/LIOy', 'staff');

INSERT INTO `menu_items` (`restaurant_id`, `name`, `description`, `price`, `category`, `image_url`) VALUES (1, 'Gourmet Burger', 'Wagyu beef with truffle mayo', 18.50, 'Main', 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd');
INSERT INTO `menu_items` (`restaurant_id`, `name`, `description`, `price`, `category`, `image_url`) VALUES (1, 'Caesar Salad', 'Fresh romaine with parmesan', 12.00, 'Starter', 'https://images.unsplash.com/photo-1550304943-4f24f54ddde9');
INSERT INTO `menu_items` (`restaurant_id`, `name`, `description`, `price`, `category`, `image_url`) VALUES (1, 'Pasta Carbonara', 'Creamy pasta with pancetta', 15.00, 'Main', 'https://images.unsplash.com/photo-1612874742237-6526221588e3');

INSERT INTO `sops` (`restaurant_id`, `role`, `title`, `description`, `frequency`) VALUES (1, 'staff', 'Morning Clean', 'Wipe all tables and sanitize surfaces', 'shift_start');
INSERT INTO `sops` (`restaurant_id`, `role`, `title`, `description`, `frequency`) VALUES (1, 'manager', 'Inventory Check', 'Count high-value stock items', 'daily');

COMMIT;
