-- ============================================================
-- BoNotes Migration v2
-- Run this if you already have the database and don't want to
-- drop and recreate it from bonotes.sql
-- ============================================================

USE `bonotes`;

-- Add color column to categories (if not exists)
ALTER TABLE `categories`
    ADD COLUMN IF NOT EXISTS `color` VARCHAR(7) DEFAULT '#C8614A' AFTER `description`;

-- Create note_images table (if not exists)
CREATE TABLE IF NOT EXISTS `note_images` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `note_id`    INT UNSIGNED    NULL,
    `filename`   VARCHAR(255)    NOT NULL,
    `url`        VARCHAR(500)    NOT NULL,
    `size_bytes` INT UNSIGNED    DEFAULT 0,
    `created_at` TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT `fk_images_note`
        FOREIGN KEY (`note_id`) REFERENCES `notes`(`id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
