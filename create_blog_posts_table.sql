-- Create blog_posts table for user blog functionality
-- Run this SQL in phpMyAdmin if the table doesn't exist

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
  `status` VARCHAR(20) DEFAULT 'draft',
  `views` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_status` (`status`),
  INDEX `idx_author` (`author_id`),
  INDEX `idx_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- Run this SQL in phpMyAdmin if the table doesn't exist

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
  `status` VARCHAR(20) DEFAULT 'draft',
  `views` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_status` (`status`),
  INDEX `idx_author` (`author_id`),
  INDEX `idx_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


