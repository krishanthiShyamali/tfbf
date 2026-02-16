-- Database Migration Script
-- Run this to add new tables and columns for enhanced features

-- Add new columns to existing tables
ALTER TABLE `user` ADD COLUMN IF NOT EXISTS `profile_image` VARCHAR(255) NULL;
ALTER TABLE `user` ADD COLUMN IF NOT EXISTS `bio` TEXT NULL;
ALTER TABLE `user` ADD COLUMN IF NOT EXISTS `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP;
ALTER TABLE `user` ADD COLUMN IF NOT EXISTS `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

ALTER TABLE `market` ADD COLUMN IF NOT EXISTS `category` VARCHAR(100) NULL;
ALTER TABLE `market` ADD COLUMN IF NOT EXISTS `rating` DECIMAL(3,2) DEFAULT 0.00;
ALTER TABLE `market` ADD COLUMN IF NOT EXISTS `review_count` INT DEFAULT 0;
ALTER TABLE `market` ADD COLUMN IF NOT EXISTS `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP;

ALTER TABLE `users_items` ADD COLUMN IF NOT EXISTS `order_id` VARCHAR(50) NULL;
ALTER TABLE `users_items` ADD COLUMN IF NOT EXISTS `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP;

-- Orders table
CREATE TABLE IF NOT EXISTS `orders` (
  `order_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `order_number` VARCHAR(50) UNIQUE NOT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `shipping_address` TEXT NOT NULL,
  `payment_method` VARCHAR(50) NULL,
  `payment_status` VARCHAR(20) DEFAULT 'pending',
  `order_status` VARCHAR(20) DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Shipping addresses table
CREATE TABLE IF NOT EXISTS `shipping_addresses` (
  `address_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `address_line1` VARCHAR(255) NOT NULL,
  `address_line2` VARCHAR(255) NULL,
  `city` VARCHAR(100) NOT NULL,
  `postal_code` VARCHAR(20) NULL,
  `country` VARCHAR(100) DEFAULT 'Sri Lanka',
  `is_default` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Product reviews and ratings
CREATE TABLE IF NOT EXISTS `product_reviews` (
  `review_id` INT AUTO_INCREMENT PRIMARY KEY,
  `item_code` INT NOT NULL,
  `user_id` INT NOT NULL,
  `rating` INT NOT NULL CHECK (`rating` BETWEEN 1 AND 5),
  `review_text` TEXT NULL,
  `review_images` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`item_code`) REFERENCES `market`(`item_code`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE,
  UNIQUE KEY `unique_review` (`item_code`, `user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Wishlist table
CREATE TABLE IF NOT EXISTS `wishlist` (
  `wishlist_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `item_code` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`item_code`) REFERENCES `market`(`item_code`) ON DELETE CASCADE,
  UNIQUE KEY `unique_wishlist` (`user_id`, `item_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Plant care calendar
CREATE TABLE IF NOT EXISTS `plant_care_calendar` (
  `calendar_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `plant_id` INT NOT NULL,
  `care_type` VARCHAR(50) NOT NULL, -- watering, fertilizing, pruning, etc.
  `scheduled_date` DATE NOT NULL,
  `completed` TINYINT(1) DEFAULT 0,
  `completed_at` TIMESTAMP NULL,
  `notes` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`plant_id`) REFERENCES `plant`(`PlantID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Plant health monitoring
CREATE TABLE IF NOT EXISTS `plant_health` (
  `health_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `plant_id` INT NOT NULL,
  `photo_path` VARCHAR(255) NULL,
  `health_status` VARCHAR(50) NULL, -- healthy, diseased, pest_infested, etc.
  `notes` TEXT NULL,
  `recorded_date` DATE NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`plant_id`) REFERENCES `plant`(`PlantID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Notifications table
CREATE TABLE IF NOT EXISTS `notifications` (
  `notification_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `type` VARCHAR(50) NOT NULL, -- order, message, reminder, etc.
  `title` VARCHAR(255) NOT NULL,
  `message` TEXT NOT NULL,
  `link` VARCHAR(255) NULL,
  `read` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Coupons/Discounts table
CREATE TABLE IF NOT EXISTS `coupons` (
  `coupon_id` INT AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(50) UNIQUE NOT NULL,
  `discount_type` VARCHAR(20) NOT NULL, -- percentage, fixed
  `discount_value` DECIMAL(10,2) NOT NULL,
  `min_purchase` DECIMAL(10,2) DEFAULT 0,
  `max_discount` DECIMAL(10,2) NULL,
  `usage_limit` INT NULL,
  `used_count` INT DEFAULT 0,
  `valid_from` DATE NOT NULL,
  `valid_until` DATE NOT NULL,
  `active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Blog/Content Management
CREATE TABLE IF NOT EXISTS `blog_posts` (
  `post_id` INT AUTO_INCREMENT PRIMARY KEY,
  `author_id` INT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) UNIQUE NOT NULL,
  `content` TEXT NOT NULL,
  `excerpt` TEXT NULL,
  `featured_image` VARCHAR(255) NULL,
  `category` VARCHAR(100) NULL,
  `tags` VARCHAR(255) NULL,
  `status` VARCHAR(20) DEFAULT 'draft', -- draft, published, archived
  `views` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`author_id`) REFERENCES `user`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Analytics/Statistics
CREATE TABLE IF NOT EXISTS `user_analytics` (
  `analytics_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `event_type` VARCHAR(50) NOT NULL, -- page_view, product_view, purchase, etc.
  `event_data` TEXT NULL,
  `ip_address` VARCHAR(45) NULL,
  `user_agent` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS `idx_user_email` ON `user`(`email`);
CREATE INDEX IF NOT EXISTS `idx_market_user` ON `market`(`user_id`);
CREATE INDEX IF NOT EXISTS `idx_orders_user` ON `orders`(`user_id`);
CREATE INDEX IF NOT EXISTS `idx_reviews_item` ON `product_reviews`(`item_code`);
CREATE INDEX IF NOT EXISTS `idx_notifications_user` ON `notifications`(`user_id`, `read`);
CREATE INDEX IF NOT EXISTS `idx_calendar_user` ON `plant_care_calendar`(`user_id`, `scheduled_date`);



-- Run this to add new tables and columns for enhanced features

-- Add new columns to existing tables
ALTER TABLE `user` ADD COLUMN IF NOT EXISTS `profile_image` VARCHAR(255) NULL;
ALTER TABLE `user` ADD COLUMN IF NOT EXISTS `bio` TEXT NULL;
ALTER TABLE `user` ADD COLUMN IF NOT EXISTS `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP;
ALTER TABLE `user` ADD COLUMN IF NOT EXISTS `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

ALTER TABLE `market` ADD COLUMN IF NOT EXISTS `category` VARCHAR(100) NULL;
ALTER TABLE `market` ADD COLUMN IF NOT EXISTS `rating` DECIMAL(3,2) DEFAULT 0.00;
ALTER TABLE `market` ADD COLUMN IF NOT EXISTS `review_count` INT DEFAULT 0;
ALTER TABLE `market` ADD COLUMN IF NOT EXISTS `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP;

ALTER TABLE `users_items` ADD COLUMN IF NOT EXISTS `order_id` VARCHAR(50) NULL;
ALTER TABLE `users_items` ADD COLUMN IF NOT EXISTS `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP;

-- Orders table
CREATE TABLE IF NOT EXISTS `orders` (
  `order_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `order_number` VARCHAR(50) UNIQUE NOT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `shipping_address` TEXT NOT NULL,
  `payment_method` VARCHAR(50) NULL,
  `payment_status` VARCHAR(20) DEFAULT 'pending',
  `order_status` VARCHAR(20) DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Shipping addresses table
CREATE TABLE IF NOT EXISTS `shipping_addresses` (
  `address_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `address_line1` VARCHAR(255) NOT NULL,
  `address_line2` VARCHAR(255) NULL,
  `city` VARCHAR(100) NOT NULL,
  `postal_code` VARCHAR(20) NULL,
  `country` VARCHAR(100) DEFAULT 'Sri Lanka',
  `is_default` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Product reviews and ratings
CREATE TABLE IF NOT EXISTS `product_reviews` (
  `review_id` INT AUTO_INCREMENT PRIMARY KEY,
  `item_code` INT NOT NULL,
  `user_id` INT NOT NULL,
  `rating` INT NOT NULL CHECK (`rating` BETWEEN 1 AND 5),
  `review_text` TEXT NULL,
  `review_images` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`item_code`) REFERENCES `market`(`item_code`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE,
  UNIQUE KEY `unique_review` (`item_code`, `user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Wishlist table
CREATE TABLE IF NOT EXISTS `wishlist` (
  `wishlist_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `item_code` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`item_code`) REFERENCES `market`(`item_code`) ON DELETE CASCADE,
  UNIQUE KEY `unique_wishlist` (`user_id`, `item_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Plant care calendar
CREATE TABLE IF NOT EXISTS `plant_care_calendar` (
  `calendar_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `plant_id` INT NOT NULL,
  `care_type` VARCHAR(50) NOT NULL, -- watering, fertilizing, pruning, etc.
  `scheduled_date` DATE NOT NULL,
  `completed` TINYINT(1) DEFAULT 0,
  `completed_at` TIMESTAMP NULL,
  `notes` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`plant_id`) REFERENCES `plant`(`PlantID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Plant health monitoring
CREATE TABLE IF NOT EXISTS `plant_health` (
  `health_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `plant_id` INT NOT NULL,
  `photo_path` VARCHAR(255) NULL,
  `health_status` VARCHAR(50) NULL, -- healthy, diseased, pest_infested, etc.
  `notes` TEXT NULL,
  `recorded_date` DATE NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`plant_id`) REFERENCES `plant`(`PlantID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Notifications table
CREATE TABLE IF NOT EXISTS `notifications` (
  `notification_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `type` VARCHAR(50) NOT NULL, -- order, message, reminder, etc.
  `title` VARCHAR(255) NOT NULL,
  `message` TEXT NOT NULL,
  `link` VARCHAR(255) NULL,
  `read` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Coupons/Discounts table
CREATE TABLE IF NOT EXISTS `coupons` (
  `coupon_id` INT AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(50) UNIQUE NOT NULL,
  `discount_type` VARCHAR(20) NOT NULL, -- percentage, fixed
  `discount_value` DECIMAL(10,2) NOT NULL,
  `min_purchase` DECIMAL(10,2) DEFAULT 0,
  `max_discount` DECIMAL(10,2) NULL,
  `usage_limit` INT NULL,
  `used_count` INT DEFAULT 0,
  `valid_from` DATE NOT NULL,
  `valid_until` DATE NOT NULL,
  `active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Blog/Content Management
CREATE TABLE IF NOT EXISTS `blog_posts` (
  `post_id` INT AUTO_INCREMENT PRIMARY KEY,
  `author_id` INT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) UNIQUE NOT NULL,
  `content` TEXT NOT NULL,
  `excerpt` TEXT NULL,
  `featured_image` VARCHAR(255) NULL,
  `category` VARCHAR(100) NULL,
  `tags` VARCHAR(255) NULL,
  `status` VARCHAR(20) DEFAULT 'draft', -- draft, published, archived
  `views` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`author_id`) REFERENCES `user`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Analytics/Statistics
CREATE TABLE IF NOT EXISTS `user_analytics` (
  `analytics_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `event_type` VARCHAR(50) NOT NULL, -- page_view, product_view, purchase, etc.
  `event_data` TEXT NULL,
  `ip_address` VARCHAR(45) NULL,
  `user_agent` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS `idx_user_email` ON `user`(`email`);
CREATE INDEX IF NOT EXISTS `idx_market_user` ON `market`(`user_id`);
CREATE INDEX IF NOT EXISTS `idx_orders_user` ON `orders`(`user_id`);
CREATE INDEX IF NOT EXISTS `idx_reviews_item` ON `product_reviews`(`item_code`);
CREATE INDEX IF NOT EXISTS `idx_notifications_user` ON `notifications`(`user_id`, `read`);
CREATE INDEX IF NOT EXISTS `idx_calendar_user` ON `plant_care_calendar`(`user_id`, `scheduled_date`);



