-- ============================================
-- School Management System — Database Schema
-- Database: finals
-- ============================================

CREATE DATABASE IF NOT EXISTS `finals`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `finals`;

-- -------------------------------------------
-- Table: subject
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `subject` (
  `subject_id` INT(11) NOT NULL AUTO_INCREMENT,
  `code`       VARCHAR(50) NOT NULL,
  `title`      VARCHAR(255) NOT NULL,
  `unit`       INT(11) NOT NULL,
  PRIMARY KEY (`subject_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------------------------
-- Table: program
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `program` (
  `program_id` INT(11) NOT NULL AUTO_INCREMENT,
  `code`       VARCHAR(50) NOT NULL,
  `title`      VARCHAR(255) NOT NULL,
  `years`      INT(11) NOT NULL,
  PRIMARY KEY (`program_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------------------------
-- Table: users
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id`           INT(11) NOT NULL AUTO_INCREMENT,
  `username`     VARCHAR(100) NOT NULL,
  `password`     VARCHAR(255) NOT NULL,
  `account_type` VARCHAR(20) NOT NULL DEFAULT 'student',
  `created_on`   DATETIME DEFAULT CURRENT_TIMESTAMP,
  `created_by`   VARCHAR(100) DEFAULT NULL,
  `updated_on`   DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_by`   VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username_unique` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------------------------
-- Seed: Default admin user
-- Password: admin123 (bcrypt hashed)
-- -------------------------------------------
INSERT INTO `users` (`username`, `password`, `account_type`, `created_on`, `created_by`)
VALUES ('admin', '$2y$12$OYv3SRuqEUOyu1fi0vuzAO3OpGQ.6pghe5jKcC/y/iH5xCWaM7ZyC', 'admin', NOW(), 'system');
-- Default admin password: admin123
