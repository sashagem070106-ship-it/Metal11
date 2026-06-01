-- ======================================================
-- Полная переустановка базы данных для "СтальСтандарт"
-- ======================================================

SET FOREIGN_KEY_CHECKS = 0;

-- Создаём/выбираем базу данных
CREATE DATABASE IF NOT EXISTS `stalstd`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `stalstd`;

-- Удаляем все таблицы, которые могут существовать (чтобы избежать конфликтов)
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `activity_logs`;
DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `promocodes`;
DROP TABLE IF EXISTS `news`;
DROP TABLE IF EXISTS `product_images`;
DROP TABLE IF EXISTS `product_attributes`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `cart`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `settings`;

-- ======================================================
-- Создание таблиц заново
-- ======================================================

-- 1. Пользователи
CREATE TABLE `users` (
    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(150) DEFAULT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `address` TEXT DEFAULT NULL,
    `avatar` VARCHAR(255) DEFAULT NULL,
    `role` ENUM('user','admin','manager') DEFAULT 'user',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Категории
CREATE TABLE `categories` (
    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `parent_id` INT(11) UNSIGNED DEFAULT NULL,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `description` TEXT DEFAULT NULL,
    `sort_order` INT(11) DEFAULT 0,
    `is_active` TINYINT(1) DEFAULT 1,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`parent_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Товары
CREATE TABLE `products` (
    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `category_id` INT(11) UNSIGNED NOT NULL,
    `sku` VARCHAR(50) NOT NULL UNIQUE,
    `name` VARCHAR(200) NOT NULL,
    `slug` VARCHAR(200) NOT NULL UNIQUE,
    `description` TEXT DEFAULT NULL,
    `short_description` TEXT DEFAULT NULL,
    `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `old_price` DECIMAL(10,2) DEFAULT NULL,
    `quantity` INT(11) DEFAULT 0,
    `thickness` DECIMAL(10,2) DEFAULT NULL,
    `color` VARCHAR(50) DEFAULT NULL,
    `coating` VARCHAR(50) DEFAULT NULL,
    `type` ENUM('wall','roof','load-bearing','universal') DEFAULT 'wall',
    `is_active` TINYINT(1) DEFAULT 1,
    `is_new` TINYINT(1) DEFAULT 0,
    `is_hit` TINYINT(1) DEFAULT 0,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Корзина
CREATE TABLE `cart` (
    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT(11) UNSIGNED NOT NULL,
    `product_id` INT(11) UNSIGNED NOT NULL,
    `product_name` VARCHAR(200) NOT NULL,
    `product_price` DECIMAL(10,2) NOT NULL,
    `quantity` INT(11) NOT NULL DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Заказы
CREATE TABLE `orders` (
    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT(11) UNSIGNED NOT NULL,
    `order_number` VARCHAR(50) NOT NULL UNIQUE,
    `total_amount` DECIMAL(10,2) NOT NULL,
    `status` ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    `payment_method` VARCHAR(50) DEFAULT NULL,
    `delivery_address` TEXT DEFAULT NULL,
    `delivery_date` VARCHAR(50) DEFAULT NULL,
    `notes` TEXT DEFAULT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Состав заказа
CREATE TABLE `order_items` (
    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `order_id` INT(11) UNSIGNED NOT NULL,
    `product_id` INT(11) UNSIGNED NOT NULL,
    `product_name` VARCHAR(200) NOT NULL,
    `product_price` DECIMAL(10,2) NOT NULL,
    `quantity` INT(11) NOT NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Настройки сайта
CREATE TABLE `settings` (
    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `key` VARCHAR(100) NOT NULL UNIQUE,
    `value` TEXT DEFAULT NULL,
    `group` VARCHAR(50) DEFAULT 'general',
    `description` TEXT DEFAULT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Индексы
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_products_category ON products(category_id);
CREATE INDEX idx_products_active ON products(is_active);
CREATE INDEX idx_cart_user ON cart(user_id);
CREATE INDEX idx_orders_user ON orders(user_id);
CREATE INDEX idx_orders_status ON orders(status);
CREATE INDEX idx_order_items_order ON order_items(order_id);
CREATE INDEX idx_settings_key ON settings(`key`);

-- Начальные данные
INSERT INTO `categories` (`name`, `slug`, `description`, `sort_order`) VALUES
('Стеновой профнастил', 'stenovoy-profnastil', 'Профнастил для стен и фасадов', 1),
('Кровельный профнастил', 'krovelnyy-profnastil', 'Профнастил для кровли', 2),
('Несущий профнастил', 'nesushchiy-profnastil', 'Профнастил для перекрытий', 3);

INSERT INTO `products` (`category_id`, `sku`, `name`, `slug`, `price`, `old_price`, `quantity`, `thickness`, `color`, `coating`, `type`, `is_hit`) VALUES
(1, 'C8-045-3005', 'С-8 (0.45 мм) RAL 3005', 's-8-045-ral-3005', 520.00, NULL, 1500, 0.45, 'RAL 3005', 'полиэстер', 'wall', 1),
(2, 'MP20-05-3005', 'МП-20 (0.5 мм) RAL 3005', 'mp-20-05-ral-3005', 660.00, 720.00, 800, 0.50, 'RAL 3005', 'полиэстер', 'roof', 1),
(3, 'N60-07', 'Н-60 (0.7 мм) оцинкованный', 'n-60-07-otsinkovannyy', 890.00, NULL, 500, 0.70, NULL, 'оцинковка', 'load-bearing', 1),
(1, 'S21-05-8017', 'С-21 (0.5 мм) RAL 8017', 's-21-05-ral-8017', 610.00, 650.00, 1200, 0.50, 'RAL 8017', 'полиэстер', 'wall', 0),
(2, 'NS35-055', 'НС-35 (0.55 мм) оцинкованный', 'ns-35-055-otsinkovannyy', 710.00, NULL, 900, 0.55, NULL, 'оцинковка', 'universal', 1);

-- Пароли: admin123 и user123 (хэшированные)
INSERT INTO `users` (`username`, `email`, `password`, `full_name`, `role`) VALUES
('admin', 'admin@stalstd.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Администратор', 'admin');

INSERT INTO `users` (`username`, `email`, `password`, `full_name`, `phone`, `role`) VALUES
('user', 'user@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Тестовый пользователь', '+7 (999) 123-45-67', 'user');

INSERT INTO `settings` (`key`, `value`, `group`, `description`) VALUES
('site_name', 'СтальСтандарт', 'general', 'Название сайта'),
('site_phone', '+7 (3812) 22-33-44', 'contacts', 'Телефон'),
('site_email', 'info@stalstd.ru', 'contacts', 'Email'),
('site_address', 'г. Омск, ул. 2-я Солнечная, д. 23', 'contacts', 'Адрес'),
('site_city', 'Омск', 'general', 'Город'),
('work_hours_weekdays', '9:00–20:00', 'contacts', 'Часы работы будни'),
('work_hours_weekend', '10:00–18:00', 'contacts', 'Часы работы выходные');

SET FOREIGN_KEY_CHECKS = 1;