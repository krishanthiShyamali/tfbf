-- Database Setup Script for TFBF (The Farmer's Best Friend)
-- Run this in phpMyAdmin to create the database and core tables

-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS `tfbf` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE `tfbf`;

-- User table
CREATE TABLE IF NOT EXISTS `user` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `contact` VARCHAR(20) NOT NULL,
  `city` VARCHAR(100) NOT NULL,
  `address` TEXT NOT NULL,
  `profile_image` VARCHAR(255) NULL,
  `bio` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Admin table
CREATE TABLE IF NOT EXISTS `admin` (
  `AdminID` INT AUTO_INCREMENT PRIMARY KEY,
  `Name` VARCHAR(100) NOT NULL,
  `Email` VARCHAR(100) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_email` (`Email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Market/Products table
CREATE TABLE IF NOT EXISTS `market` (
  `item_code` INT AUTO_INCREMENT PRIMARY KEY,
  `item_name` VARCHAR(255) NOT NULL,
  `quantity` INT NOT NULL DEFAULT 0,
  `price` DECIMAL(10,2) NOT NULL,
  `image` VARCHAR(255) NULL,
  `user_id` INT NOT NULL,
  `category` VARCHAR(100) NULL,
  `rating` DECIMAL(3,2) DEFAULT 0.00,
  `review_count` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE,
  INDEX `idx_user` (`user_id`),
  INDEX `idx_category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Cart/Users Items table
CREATE TABLE IF NOT EXISTS `users_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `item_id` INT NOT NULL,
  `status` VARCHAR(50) DEFAULT 'Added to cart',
  `quantity` INT NOT NULL DEFAULT 1,
  `order_id` VARCHAR(50) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`item_id`) REFERENCES `market`(`item_code`) ON DELETE CASCADE,
  INDEX `idx_user` (`user_id`),
  INDEX `idx_item` (`item_id`),
  INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Chat/Messages table (for expert consultation)
CREATE TABLE IF NOT EXISTS `chat` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `subject` VARCHAR(255) NOT NULL,
  `date` DATETIME NOT NULL,
  `message` TEXT NOT NULL,
  `username` VARCHAR(100) NOT NULL,
  `recipient` VARCHAR(100) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_username` (`username`),
  INDEX `idx_recipient` (`recipient`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- User Analytics table (optional, for tracking)
CREATE TABLE IF NOT EXISTS `user_analytics` (
  `analytics_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NULL,
  `event_type` VARCHAR(50) NOT NULL,
  `event_data` TEXT NULL,
  `ip_address` VARCHAR(45) NULL,
  `user_agent` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE SET NULL,
  INDEX `idx_user` (`user_id`),
  INDEX `idx_event` (`event_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Success message
SELECT 'Database and core tables created successfully!' AS message;

