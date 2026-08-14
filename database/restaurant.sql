-- ============================================
-- Restaurant Management System Database
-- MySQL 8+ / InnoDB / utf8mb4
-- ============================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- Drop database if exists and recreate
DROP DATABASE IF EXISTS `restaurant_management`;
CREATE DATABASE `restaurant_management`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `restaurant_management`;

-- ============================================
-- 1. ROLES TABLE
-- ============================================
CREATE TABLE `roles` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(50) NOT NULL,
    `description` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_roles_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 2. USERS TABLE
-- ============================================
CREATE TABLE `users` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `role_id` INT UNSIGNED NOT NULL,
    `username` VARCHAR(50) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `avatar` VARCHAR(255) DEFAULT NULL,
    `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    `last_login` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_users_username` (`username`),
    UNIQUE KEY `uk_users_email` (`email`),
    KEY `idx_users_role_id` (`role_id`),
    KEY `idx_users_status` (`status`),
    CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 3. USER TOKENS TABLE (for auth)
-- ============================================
CREATE TABLE `user_tokens` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `token` VARCHAR(128) NOT NULL,
    `expires_at` TIMESTAMP NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_user_tokens_token` (`token`),
    KEY `idx_user_tokens_user_id` (`user_id`),
    KEY `idx_user_tokens_expires` (`expires_at`),
    CONSTRAINT `fk_user_tokens_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 4. EMPLOYEES TABLE
-- ============================================
CREATE TABLE `employees` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED DEFAULT NULL,
    `first_name` VARCHAR(50) NOT NULL,
    `last_name` VARCHAR(50) NOT NULL,
    `email` VARCHAR(100) DEFAULT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `address` TEXT DEFAULT NULL,
    `salary` DECIMAL(10,2) DEFAULT 0.00,
    `hire_date` DATE NOT NULL,
    `image` VARCHAR(255) DEFAULT NULL,
    `position` VARCHAR(50) DEFAULT NULL,
    `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_employees_user_id` (`user_id`),
    KEY `idx_employees_status` (`status`),
    CONSTRAINT `fk_employees_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 5. CUSTOMERS TABLE
-- ============================================
CREATE TABLE `customers` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `first_name` VARCHAR(50) NOT NULL,
    `last_name` VARCHAR(50) NOT NULL,
    `email` VARCHAR(100) DEFAULT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `address` TEXT DEFAULT NULL,
    `notes` TEXT DEFAULT NULL,
    `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_customers_email` (`email`),
    KEY `idx_customers_phone` (`phone`),
    KEY `idx_customers_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 6. RESTAURANT TABLES
-- ============================================
CREATE TABLE `restaurant_tables` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `table_number` VARCHAR(10) NOT NULL,
    `capacity` INT UNSIGNED NOT NULL DEFAULT 4,
    `status` ENUM('Available', 'Occupied', 'Reserved', 'Cleaning') NOT NULL DEFAULT 'Available',
    `location` VARCHAR(50) DEFAULT 'Main Hall',
    `notes` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_tables_number` (`table_number`),
    KEY `idx_tables_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 7. CATEGORIES TABLE
-- ============================================
CREATE TABLE `categories` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `image` VARCHAR(255) DEFAULT NULL,
    `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
    `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_categories_name` (`name`),
    KEY `idx_categories_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 8. MENU ITEMS TABLE
-- ============================================
CREATE TABLE `menu_items` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `category_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `price` DECIMAL(10,2) NOT NULL,
    `image` VARCHAR(255) DEFAULT NULL,
    `preparation_time` INT UNSIGNED DEFAULT 15 COMMENT 'Minutes',
    `availability` ENUM('Available', 'Unavailable') NOT NULL DEFAULT 'Available',
    `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
    `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_menu_items_category` (`category_id`),
    KEY `idx_menu_items_availability` (`availability`),
    KEY `idx_menu_items_price` (`price`),
    CONSTRAINT `fk_menu_items_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 9. ORDERS TABLE
-- ============================================
CREATE TABLE `orders` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `order_number` VARCHAR(20) NOT NULL,
    `customer_id` INT UNSIGNED DEFAULT NULL,
    `table_id` INT UNSIGNED DEFAULT NULL,
    `employee_id` INT UNSIGNED DEFAULT NULL,
    `status` ENUM('Pending', 'Preparing', 'Ready', 'Served', 'Paid', 'Cancelled') NOT NULL DEFAULT 'Pending',
    `order_type` ENUM('Dine-in', 'Takeaway', 'Delivery') NOT NULL DEFAULT 'Dine-in',
    `subtotal` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `tax_rate` DECIMAL(5,2) NOT NULL DEFAULT 10.00,
    `tax_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `discount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `total` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `notes` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_orders_number` (`order_number`),
    KEY `idx_orders_customer` (`customer_id`),
    KEY `idx_orders_table` (`table_id`),
    KEY `idx_orders_employee` (`employee_id`),
    KEY `idx_orders_status` (`status`),
    KEY `idx_orders_created` (`created_at`),
    CONSTRAINT `fk_orders_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_orders_table` FOREIGN KEY (`table_id`) REFERENCES `restaurant_tables` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_orders_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 10. ORDER ITEMS TABLE
-- ============================================
CREATE TABLE `order_items` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `order_id` INT UNSIGNED NOT NULL,
    `menu_item_id` INT UNSIGNED NOT NULL,
    `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
    `unit_price` DECIMAL(10,2) NOT NULL,
    `total_price` DECIMAL(10,2) NOT NULL,
    `notes` TEXT DEFAULT NULL,
    `status` ENUM('Pending', 'Preparing', 'Ready', 'Served', 'Cancelled') NOT NULL DEFAULT 'Pending',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_order_items_order` (`order_id`),
    KEY `idx_order_items_menu_item` (`menu_item_id`),
    KEY `idx_order_items_status` (`status`),
    CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_order_items_menu_item` FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 11. PAYMENTS TABLE
-- ============================================
CREATE TABLE `payments` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `order_id` INT UNSIGNED NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `payment_method` ENUM('Cash', 'Card', 'Mobile') NOT NULL DEFAULT 'Cash',
    `status` ENUM('Pending', 'Completed', 'Failed', 'Refunded') NOT NULL DEFAULT 'Pending',
    `transaction_ref` VARCHAR(100) DEFAULT NULL,
    `paid_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `change_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `notes` TEXT DEFAULT NULL,
    `paid_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_payments_order` (`order_id`),
    KEY `idx_payments_status` (`status`),
    KEY `idx_payments_method` (`payment_method`),
    KEY `idx_payments_paid_at` (`paid_at`),
    CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 12. RESERVATIONS TABLE
-- ============================================
CREATE TABLE `reservations` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `customer_id` INT UNSIGNED DEFAULT NULL,
    `table_id` INT UNSIGNED NOT NULL,
    `reservation_date` DATE NOT NULL,
    `reservation_time` TIME NOT NULL,
    `duration` INT UNSIGNED NOT NULL DEFAULT 120 COMMENT 'Minutes',
    `guests` INT UNSIGNED NOT NULL DEFAULT 2,
    `status` ENUM('Pending', 'Confirmed', 'Completed', 'Cancelled') NOT NULL DEFAULT 'Pending',
    `notes` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_reservations_customer` (`customer_id`),
    KEY `idx_reservations_table` (`table_id`),
    KEY `idx_reservations_date` (`reservation_date`),
    KEY `idx_reservations_status` (`status`),
    CONSTRAINT `fk_reservations_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_reservations_table` FOREIGN KEY (`table_id`) REFERENCES `restaurant_tables` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 13. NOTIFICATIONS TABLE
-- ============================================
CREATE TABLE `notifications` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED DEFAULT NULL,
    `title` VARCHAR(150) NOT NULL,
    `message` TEXT NOT NULL,
    `type` ENUM('info', 'success', 'warning', 'error', 'order', 'reservation', 'payment') NOT NULL DEFAULT 'info',
    `is_read` TINYINT(1) NOT NULL DEFAULT 0,
    `link` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_notifications_user` (`user_id`),
    KEY `idx_notifications_read` (`is_read`),
    KEY `idx_notifications_type` (`type`),
    CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 14. ACTIVITY LOGS TABLE
-- ============================================
CREATE TABLE `activity_logs` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED DEFAULT NULL,
    `action` VARCHAR(50) NOT NULL,
    `module` VARCHAR(50) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `user_agent` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_activity_logs_user` (`user_id`),
    KEY `idx_activity_logs_action` (`action`),
    KEY `idx_activity_logs_module` (`module`),
    KEY `idx_activity_logs_created` (`created_at`),
    CONSTRAINT `fk_activity_logs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 15. SETTINGS TABLE
-- ============================================
CREATE TABLE `settings` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `setting_key` VARCHAR(100) NOT NULL,
    `setting_value` TEXT DEFAULT NULL,
    `setting_group` VARCHAR(50) NOT NULL DEFAULT 'general',
    `setting_type` ENUM('text', 'number', 'boolean', 'json', 'email', 'url') NOT NULL DEFAULT 'text',
    `description` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_settings_key` (`setting_key`),
    KEY `idx_settings_group` (`setting_group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- SEED DATA
-- ============================================

-- Roles
INSERT INTO `roles` (`id`, `name`, `description`) VALUES
(1, 'Admin', 'Full system access'),
(2, 'Cashier', 'Manages orders, payments, customers, and reservations'),
(3, 'Waiter', 'Manages tables, customers, orders, and reservations'),
(4, 'Chef', 'Kitchen display, orders view, and menu viewing');

-- Users (password: password123 for all)
-- password_hash('password123', PASSWORD_BCRYPT)
INSERT INTO `users` (`id`, `role_id`, `username`, `email`, `password`, `full_name`, `phone`, `status`) VALUES
(1, 1, 'admin', 'admin@restaurant.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Mohamed Admin', '+1234567890', 'active'),
(2, 2, 'cashier', 'cashier@restaurant.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Sara Cashier', '+1234567891', 'active'),
(3, 3, 'waiter1', 'waiter1@restaurant.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ahmed Waiter', '+1234567892', 'active'),
(4, 3, 'waiter2', 'waiter2@restaurant.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Fatima Waiter', '+1234567893', 'active'),
(5, 4, 'chef1', 'chef1@restaurant.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Omar Chef', '+1234567894', 'active'),
(6, 4, 'chef2', 'chef2@restaurant.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Youssef Chef', '+1234567895', 'active');

-- Employees
INSERT INTO `employees` (`id`, `user_id`, `first_name`, `last_name`, `email`, `phone`, `address`, `salary`, `hire_date`, `position`, `status`) VALUES
(1, 1, 'Mohamed', 'Admin', 'admin@restaurant.com', '+1234567890', '123 Main Street, City', 5000.00, '2024-01-15', 'Manager', 'active'),
(2, 2, 'Sara', 'Benali', 'cashier@restaurant.com', '+1234567891', '456 Oak Avenue, City', 3000.00, '2024-02-01', 'Cashier', 'active'),
(3, 3, 'Ahmed', 'Khalil', 'waiter1@restaurant.com', '+1234567892', '789 Pine Road, City', 2500.00, '2024-03-10', 'Waiter', 'active'),
(4, 4, 'Fatima', 'Zahra', 'waiter2@restaurant.com', '+1234567893', '321 Elm Street, City', 2500.00, '2024-04-05', 'Waiter', 'active'),
(5, 5, 'Omar', 'Hassan', 'chef1@restaurant.com', '+1234567894', '654 Maple Drive, City', 4000.00, '2024-01-20', 'Head Chef', 'active'),
(6, 6, 'Youssef', 'Amrani', 'chef2@restaurant.com', '+1234567895', '987 Cedar Lane, City', 3500.00, '2024-05-15', 'Sous Chef', 'active');

-- Customers
INSERT INTO `customers` (`id`, `first_name`, `last_name`, `email`, `phone`, `address`, `status`) VALUES
(1, 'Ali', 'Rahman', 'ali.rahman@email.com', '+1111111111', '100 Customer St, City', 'active'),
(2, 'Nadia', 'Boucher', 'nadia.boucher@email.com', '+2222222222', '200 Customer Ave, City', 'active'),
(3, 'Karim', 'Mansour', 'karim.mansour@email.com', '+3333333333', '300 Customer Blvd, City', 'active'),
(4, 'Leila', 'Fassi', 'leila.fassi@email.com', '+4444444444', '400 Customer Dr, City', 'active'),
(5, 'Hamza', 'Idrissi', 'hamza.idrissi@email.com', '+5555555555', '500 Customer Ln, City', 'active'),
(6, 'Samira', 'Tazi', 'samira.tazi@email.com', '+6666666666', '600 Customer Rd, City', 'active'),
(7, 'Rachid', 'Alaoui', 'rachid.alaoui@email.com', '+7777777777', '700 Customer Ct, City', 'active'),
(8, 'Zineb', 'Chraibi', 'zineb.chraibi@email.com', '+8888888888', '800 Customer Pl, City', 'active'),
(9, 'Mehdi', 'Berrada', 'mehdi.berrada@email.com', '+9999999999', '900 Customer Way, City', 'active'),
(10, 'Amina', 'Sqalli', 'amina.sqalli@email.com', '+1010101010', '1000 Customer Cir, City', 'active');

-- Restaurant Tables
INSERT INTO `restaurant_tables` (`id`, `table_number`, `capacity`, `status`, `location`) VALUES
(1, 'T1', 2, 'Available', 'Main Hall'),
(2, 'T2', 2, 'Available', 'Main Hall'),
(3, 'T3', 4, 'Occupied', 'Main Hall'),
(4, 'T4', 4, 'Available', 'Main Hall'),
(5, 'T5', 6, 'Reserved', 'Main Hall'),
(6, 'T6', 6, 'Available', 'Terrace'),
(7, 'T7', 8, 'Available', 'Terrace'),
(8, 'T8', 4, 'Cleaning', 'Terrace'),
(9, 'T9', 10, 'Available', 'VIP Room'),
(10, 'T10', 12, 'Available', 'VIP Room');

-- Categories
INSERT INTO `categories` (`id`, `name`, `description`, `sort_order`, `status`) VALUES
(1, 'Appetizers', 'Start your meal with our delicious appetizers', 1, 'active'),
(2, 'Main Courses', 'Hearty and flavorful main dishes', 2, 'active'),
(3, 'Desserts', 'Sweet endings to a perfect meal', 3, 'active'),
(4, 'Beverages', 'Refreshing drinks and cocktails', 4, 'active'),
(5, 'Salads', 'Fresh and healthy salad options', 5, 'active');

-- Menu Items
INSERT INTO `menu_items` (`id`, `category_id`, `name`, `description`, `price`, `preparation_time`, `availability`, `is_featured`) VALUES
-- Appetizers
(1, 1, 'Bruschetta Classica', 'Toasted bread topped with fresh tomatoes, basil, and olive oil', 8.50, 10, 'Available', 1),
(2, 1, 'Calamari Fritti', 'Crispy fried calamari served with marinara sauce', 11.00, 12, 'Available', 0),
(3, 1, 'Soup of the Day', 'Chef''s daily selection of fresh soup', 7.00, 8, 'Available', 0),
(4, 1, 'Garlic Bread', 'Toasted bread with garlic butter and herbs', 5.50, 7, 'Available', 0),
-- Main Courses
(5, 2, 'Grilled Salmon', 'Atlantic salmon with lemon herb butter, seasonal vegetables', 24.00, 20, 'Available', 1),
(6, 2, 'Beef Tenderloin', 'Premium beef tenderloin with red wine reduction', 32.00, 25, 'Available', 1),
(7, 2, 'Chicken Marsala', 'Pan-seared chicken with Marsala wine mushroom sauce', 19.50, 18, 'Available', 0),
(8, 2, 'Lamb Tagine', 'Slow-cooked lamb with apricots, almonds, and spices', 26.00, 30, 'Available', 1),
(9, 2, 'Seafood Risotto', 'Creamy Arborio rice with shrimp, mussels, and calamari', 22.00, 22, 'Available', 0),
(10, 2, 'Vegetable Pasta', 'Penne with roasted vegetables in tomato basil sauce', 16.00, 15, 'Available', 0),
(11, 2, 'Fish and Chips', 'Beer-battered cod with crispy fries and tartar sauce', 18.00, 15, 'Available', 0),
(12, 2, 'Moroccan Couscous', 'Traditional couscous with seven vegetables and meat', 20.00, 25, 'Available', 1),
-- Desserts
(13, 3, 'Tiramisu', 'Classic Italian tiramisu with mascarpone and espresso', 9.00, 5, 'Available', 1),
(14, 3, 'Crème Brûlée', 'Vanilla custard with caramelized sugar crust', 8.50, 5, 'Available', 0),
(15, 3, 'Chocolate Fondant', 'Warm chocolate cake with a molten center', 10.00, 12, 'Available', 1),
(16, 3, 'Fruit Tart', 'Fresh seasonal fruit on pastry cream', 8.00, 5, 'Available', 0),
-- Beverages
(17, 4, 'Fresh Orange Juice', 'Freshly squeezed orange juice', 5.00, 3, 'Available', 0),
(18, 4, 'Mint Lemonade', 'Fresh lemon juice with mint leaves and sugar', 4.50, 3, 'Available', 0),
(19, 4, 'Espresso', 'Single shot of premium espresso', 3.00, 2, 'Available', 0),
(20, 4, 'Cappuccino', 'Espresso with steamed milk and foam', 4.00, 3, 'Available', 0),
-- Salads
(21, 5, 'Caesar Salad', 'Romaine lettuce, croutons, parmesan, Caesar dressing', 12.00, 8, 'Available', 0),
(22, 5, 'Greek Salad', 'Tomatoes, cucumber, olives, feta cheese, olive oil', 11.00, 8, 'Available', 0),
(23, 5, 'Nicoise Salad', 'Tuna, eggs, green beans, olives, anchovies', 14.00, 10, 'Available', 0),
(24, 5, 'Quinoa Bowl', 'Quinoa with avocado, cherry tomatoes, and citrus dressing', 13.00, 10, 'Available', 0);

-- Orders
INSERT INTO `orders` (`id`, `order_number`, `customer_id`, `table_id`, `employee_id`, `status`, `order_type`, `subtotal`, `tax_rate`, `tax_amount`, `discount`, `total`, `notes`, `created_at`) VALUES
(1, 'ORD-20240801001', 1, 3, 3, 'Served', 'Dine-in', 56.50, 10.00, 5.65, 0.00, 62.15, NULL, '2024-08-01 12:30:00'),
(2, 'ORD-20240801002', 2, 5, 3, 'Paid', 'Dine-in', 43.00, 10.00, 4.30, 5.00, 42.30, 'No onions please', '2024-08-01 13:15:00'),
(3, 'ORD-20240802001', 3, 1, 4, 'Paid', 'Dine-in', 35.50, 10.00, 3.55, 0.00, 39.05, NULL, '2024-08-02 19:00:00'),
(4, 'ORD-20240802002', 4, 7, 3, 'Paid', 'Dine-in', 72.00, 10.00, 7.20, 10.00, 69.20, 'Birthday celebration', '2024-08-02 20:00:00'),
(5, 'ORD-20240803001', 5, 2, 4, 'Cancelled', 'Dine-in', 24.00, 10.00, 2.40, 0.00, 26.40, 'Customer left', '2024-08-03 12:00:00'),
(6, 'ORD-20240803002', 6, 4, 3, 'Paid', 'Dine-in', 48.50, 10.00, 4.85, 0.00, 53.35, NULL, '2024-08-03 19:30:00'),
(7, 'ORD-20240804001', 7, 6, 4, 'Pending', 'Dine-in', 33.00, 10.00, 3.30, 0.00, 36.30, NULL, NOW()),
(8, 'ORD-20240804002', 8, 9, 3, 'Preparing', 'Dine-in', 66.00, 10.00, 6.60, 0.00, 72.60, 'VIP guests', NOW()),
(9, 'ORD-20240804003', NULL, 3, 3, 'Ready', 'Dine-in', 29.00, 10.00, 2.90, 0.00, 31.90, NULL, NOW()),
(10, 'ORD-20240804004', 9, NULL, 4, 'Pending', 'Takeaway', 40.00, 10.00, 4.00, 0.00, 44.00, 'Takeaway order', NOW());

-- Order Items
INSERT INTO `order_items` (`order_id`, `menu_item_id`, `quantity`, `unit_price`, `total_price`, `notes`, `status`) VALUES
-- Order 1
(1, 1, 1, 8.50, 8.50, NULL, 'Served'),
(1, 5, 1, 24.00, 24.00, 'Medium rare', 'Served'),
(1, 5, 1, 24.00, 24.00, NULL, 'Served'),
-- Order 2
(2, 7, 1, 19.50, 19.50, 'No onions', 'Served'),
(2, 21, 1, 12.00, 12.00, NULL, 'Served'),
(2, 17, 2, 5.00, 10.00, NULL, 'Served'),
(2, 13, 1, 9.00, 9.00, NULL, 'Served'),
-- Order 3
(3, 3, 1, 7.00, 7.00, NULL, 'Served'),
(3, 10, 1, 16.00, 16.00, NULL, 'Served'),
(3, 22, 1, 11.00, 11.00, NULL, 'Served'),
-- Order 4
(4, 6, 2, 32.00, 64.00, 'Well done', 'Served'),
(4, 14, 1, 8.50, 8.50, NULL, 'Served'),
-- Order 5
(5, 5, 1, 24.00, 24.00, NULL, 'Cancelled'),
-- Order 6
(6, 8, 1, 26.00, 26.00, NULL, 'Served'),
(6, 9, 1, 22.00, 22.00, NULL, 'Served'),
(6, 18, 1, 4.50, 4.50, NULL, 'Served'),
-- Order 7 (pending)
(7, 12, 1, 20.00, 20.00, NULL, 'Pending'),
(7, 24, 1, 13.00, 13.00, NULL, 'Pending'),
-- Order 8 (preparing)
(8, 6, 1, 32.00, 32.00, 'Medium', 'Preparing'),
(8, 8, 1, 26.00, 26.00, NULL, 'Preparing'),
(8, 15, 1, 10.00, 10.00, NULL, 'Pending'),
-- Order 9 (ready)
(9, 7, 1, 19.50, 19.50, NULL, 'Ready'),
(9, 20, 2, 4.00, 8.00, NULL, 'Ready'),
-- Order 10 (pending takeaway)
(10, 12, 2, 20.00, 40.00, 'Extra spicy', 'Pending');

-- Payments
INSERT INTO `payments` (`order_id`, `amount`, `payment_method`, `status`, `transaction_ref`, `paid_amount`, `change_amount`, `paid_at`) VALUES
(2, 42.30, 'Cash', 'Completed', 'PAY-20240801001', 50.00, 7.70, '2024-08-01 14:30:00'),
(3, 39.05, 'Card', 'Completed', 'PAY-20240802001', 39.05, 0.00, '2024-08-02 20:15:00'),
(4, 69.20, 'Card', 'Completed', 'PAY-20240802002', 69.20, 0.00, '2024-08-02 21:30:00'),
(6, 53.35, 'Mobile', 'Completed', 'PAY-20240803001', 53.35, 0.00, '2024-08-03 21:00:00');

-- Reservations
INSERT INTO `reservations` (`customer_id`, `table_id`, `reservation_date`, `reservation_time`, `duration`, `guests`, `status`, `notes`) VALUES
(1, 5, CURDATE(), '19:00:00', 120, 4, 'Confirmed', 'Window seat preferred'),
(2, 9, CURDATE(), '20:00:00', 90, 8, 'Pending', 'Anniversary dinner'),
(3, 6, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '18:30:00', 120, 4, 'Confirmed', NULL),
(4, 7, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '19:30:00', 120, 6, 'Pending', 'Need high chair'),
(5, 10, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '20:00:00', 150, 10, 'Confirmed', 'Business dinner'),
(6, 1, DATE_ADD(CURDATE(), INTERVAL 3 DAY), '12:00:00', 90, 2, 'Pending', NULL),
(7, 3, DATE_SUB(CURDATE(), INTERVAL 1 DAY), '19:00:00', 120, 4, 'Completed', NULL),
(8, 4, DATE_SUB(CURDATE(), INTERVAL 2 DAY), '20:30:00', 90, 3, 'Completed', NULL);

-- Notifications
INSERT INTO `notifications` (`user_id`, `title`, `message`, `type`, `is_read`, `link`) VALUES
(1, 'New Order Received', 'Order #ORD-20240804001 has been placed for Table T6', 'order', 0, '/orders/7'),
(1, 'Reservation Request', 'New reservation for Nadia Boucher on today at 20:00', 'reservation', 0, '/reservations'),
(5, 'New Kitchen Order', 'Order #ORD-20240804002 is ready for preparation', 'order', 0, '/kitchen'),
(3, 'Order Ready', 'Order #ORD-20240804003 is ready to be served at Table T3', 'order', 1, '/orders/9'),
(1, 'Payment Completed', 'Payment of $42.30 received for Order #ORD-20240801002', 'payment', 1, '/payments'),
(2, 'Payment Completed', 'Payment of $39.05 received for Order #ORD-20240802001', 'payment', 1, '/payments'),
(1, 'Welcome!', 'Welcome to the Restaurant Management System', 'info', 1, '/dashboard'),
(3, 'Table Status Update', 'Table T8 is now being cleaned', 'info', 1, '/tables');

-- Activity Logs
INSERT INTO `activity_logs` (`user_id`, `action`, `module`, `description`, `ip_address`) VALUES
(1, 'login', 'auth', 'Admin logged in', '127.0.0.1'),
(1, 'create', 'menu', 'Created menu item: Bruschetta Classica', '127.0.0.1'),
(1, 'create', 'menu', 'Created menu item: Grilled Salmon', '127.0.0.1'),
(3, 'create', 'order', 'Created order #ORD-20240801001 for Table T3', '127.0.0.1'),
(3, 'create', 'order', 'Created order #ORD-20240801002 for Table T5', '127.0.0.1'),
(2, 'create', 'payment', 'Processed payment $42.30 for order #ORD-20240801002', '127.0.0.1'),
(4, 'create', 'order', 'Created order #ORD-20240802001 for Table T1', '127.0.0.1'),
(5, 'update', 'order', 'Updated order #ORD-20240804002 status to Preparing', '127.0.0.1'),
(1, 'create', 'reservation', 'Created reservation for Ali Rahman', '127.0.0.1'),
(1, 'create', 'customer', 'Added new customer: Ali Rahman', '127.0.0.1');

-- Settings
INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_group`, `setting_type`, `description`) VALUES
('restaurant_name', 'La Maison Restaurant', 'general', 'text', 'Restaurant name'),
('restaurant_address', '123 Gourmet Avenue, Food City, FC 12345', 'general', 'text', 'Restaurant address'),
('restaurant_phone', '+1 (555) 123-4567', 'general', 'text', 'Restaurant phone number'),
('restaurant_email', 'info@lamaisonrestaurant.com', 'general', 'email', 'Restaurant email'),
('currency', 'USD', 'general', 'text', 'Currency code'),
('currency_symbol', '$', 'general', 'text', 'Currency symbol'),
('tax_rate', '10', 'general', 'number', 'Default tax rate (%)'),
('timezone', 'America/New_York', 'general', 'text', 'Timezone'),
('opening_time', '10:00', 'hours', 'text', 'Opening time'),
('closing_time', '23:00', 'hours', 'text', 'Closing time'),
('max_reservation_guests', '20', 'reservation', 'number', 'Maximum guests per reservation'),
('reservation_duration', '120', 'reservation', 'number', 'Default reservation duration (minutes)'),
('order_prefix', 'ORD', 'order', 'text', 'Order number prefix'),
('payment_prefix', 'PAY', 'order', 'text', 'Payment reference prefix'),
('allow_registration', 'true', 'auth', 'boolean', 'Allow public registration');

COMMIT;
