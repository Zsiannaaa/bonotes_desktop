-- ============================================================
-- BoNotes: A Web-Based Notes Management System
-- Database Schema with Foreign Key Relationship Demos
-- ============================================================
-- This schema demonstrates three MySQL foreign key rules:
--   1. ON DELETE CASCADE   — Child records are auto-deleted
--   2. ON DELETE SET NULL  — Child records remain, FK becomes NULL
--   3. ON DELETE RESTRICT  — Deletion blocked if children exist
-- ============================================================

CREATE DATABASE IF NOT EXISTS `bonotes_desktop`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `bonotes_desktop`;

-- ============================================================
-- TABLE: categories
-- Parent table for notes. Deleting a category sets note's
-- category_id to NULL (SET NULL demo).
-- ============================================================
CREATE TABLE `categories` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`        VARCHAR(100)    NOT NULL,
    `description` TEXT            NULL,
    `color`       VARCHAR(7)      DEFAULT '#C8614A',
    `created_at`  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: notes
-- Child of categories (SET NULL).
-- Parent of note_label_links and activity_logs (CASCADE).
-- ============================================================
CREATE TABLE `notes` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `category_id` INT UNSIGNED    NULL,
    `title`       VARCHAR(255)    NOT NULL,
    `content`     TEXT            NULL,
    `status`      ENUM('active','archived') DEFAULT 'active',
    `is_pinned`   TINYINT(1)     DEFAULT 0,
    `created_at`  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    -- SET NULL demo: When a category is deleted, notes remain but become "Uncategorized"
    CONSTRAINT `fk_notes_category`
        FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: labels
-- Parent table for note_label_links.
-- Deleting a label is BLOCKED if any note still uses it (RESTRICT demo).
-- ============================================================
CREATE TABLE `labels` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`       VARCHAR(100)    NOT NULL,
    `color`      VARCHAR(7)      DEFAULT '#6c63ff',
    `created_at` TIMESTAMP       DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: note_label_links
-- Pivot table linking notes and labels.
-- CASCADE when a note is deleted.
-- RESTRICT when a label is deleted (if the label is still used).
-- ============================================================
CREATE TABLE `note_label_links` (
    `id`       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `note_id`  INT UNSIGNED NOT NULL,
    `label_id` INT UNSIGNED NOT NULL,

    -- CASCADE demo: Deleting a note auto-deletes its label links
    CONSTRAINT `fk_nll_note`
        FOREIGN KEY (`note_id`) REFERENCES `notes`(`id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    -- RESTRICT demo: Cannot delete a label if it is linked to any note
    CONSTRAINT `fk_nll_label`
        FOREIGN KEY (`label_id`) REFERENCES `labels`(`id`)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: activity_logs
-- Tracks actions like create, update, delete on notes.
-- CASCADE demo: Deleting a note auto-deletes its activity logs.
-- ============================================================
CREATE TABLE `activity_logs` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `note_id`     INT UNSIGNED    NULL,
    `action`      VARCHAR(50)     NOT NULL,
    `description` TEXT            NULL,
    `created_at`  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,

    -- CASCADE demo: Deleting a note auto-deletes its activity logs
    CONSTRAINT `fk_activity_note`
        FOREIGN KEY (`note_id`) REFERENCES `notes`(`id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: note_images
-- Stores uploaded images attached to notes.
-- CASCADE: deleted when the parent note is deleted.
-- ============================================================
CREATE TABLE `note_images` (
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

-- ============================================================
-- SEED DATA
-- ============================================================

-- Categories
INSERT INTO `categories` (`name`, `description`) VALUES
('Work',       'Work-related notes and tasks'),
('Personal',   'Personal reminders and thoughts'),
('Study',      'Study materials and learning notes'),
('Ideas',      'Creative ideas and brainstorming');

-- Notes
INSERT INTO `notes` (`category_id`, `title`, `content`, `status`) VALUES
(1, 'Team Meeting Agenda',    'Discuss sprint goals, review blockers, assign tasks.', 'active'),
(1, 'Project Timeline',       'Phase 1: Research, Phase 2: Development, Phase 3: Testing.', 'active'),
(2, 'Grocery List',           'Milk, eggs, bread, butter, fruits, vegetables.', 'active'),
(3, 'PHP PDO Prepared Statements', 'Use prepare() and execute() to prevent SQL injection. Always bind parameters.', 'active'),
(3, 'MySQL Foreign Keys',     'CASCADE auto-deletes children. SET NULL orphans children. RESTRICT blocks deletion.', 'active'),
(4, 'Mobile App Idea',        'A habit tracker with daily streaks and reminders.', 'archived'),
(NULL, 'Random Thought',      'This note has no category — it is Uncategorized.', 'active');

-- Labels
INSERT INTO `labels` (`name`, `color`) VALUES
('Important', '#e74c3c'),
('Urgent',    '#f39c12'),
('Review',    '#3498db'),
('Idea',      '#2ecc71'),
('Personal',  '#9b59b6');

-- Note-Label Links
INSERT INTO `note_label_links` (`note_id`, `label_id`) VALUES
(1, 1),  -- Team Meeting Agenda → Important
(1, 2),  -- Team Meeting Agenda → Urgent
(2, 3),  -- Project Timeline → Review
(3, 5),  -- Grocery List → Personal
(4, 3),  -- PHP PDO → Review
(5, 3),  -- MySQL FK → Review
(6, 4);  -- Mobile App Idea → Idea

-- Activity Logs
INSERT INTO `activity_logs` (`note_id`, `action`, `description`) VALUES
(1, 'created', 'Created note: Team Meeting Agenda'),
(2, 'created', 'Created note: Project Timeline'),
(3, 'created', 'Created note: Grocery List'),
(4, 'created', 'Created note: PHP PDO Prepared Statements'),
(5, 'created', 'Created note: MySQL Foreign Keys'),
(6, 'created', 'Created note: Mobile App Idea'),
(7, 'created', 'Created note: Random Thought');

-- ============================================================
-- RELATIONSHIP RULES SUMMARY (for students)
-- ============================================================
--
-- 1. categories → notes: ON DELETE SET NULL
--    When a category is deleted, its notes become "Uncategorized"
--    (category_id becomes NULL instead of deleting the notes).
--
-- 2. notes → note_label_links: ON DELETE CASCADE
--    When a note is deleted, all its label links are auto-deleted.
--
-- 3. notes → activity_logs: ON DELETE CASCADE
--    When a note is deleted, all its activity logs are auto-deleted.
--
-- 4. labels → note_label_links: ON DELETE RESTRICT
--    A label CANNOT be deleted if any note still uses it.
--    The database will throw an error and block the deletion.
-- ============================================================
