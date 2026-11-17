-- ============================================================
-- HR Management System — Database Schema
-- Database: ik_hrm
-- Charset:  utf8mb4
-- Engine:   InnoDB
-- Run this file once via phpMyAdmin or MySQL CLI:
--   mysql -u root -p ik_hrm < schema.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS `ik_hrm`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `ik_hrm`;

SET FOREIGN_KEY_CHECKS = 0;

-- ─── Companies (Multi-tenancy root) ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `companies` (
  `id`               INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `name`             VARCHAR(255)    NOT NULL,
  `slogan`           VARCHAR(255)    DEFAULT NULL,
  `slug`             VARCHAR(255)    NOT NULL,
  `logo`             VARCHAR(500)    DEFAULT NULL,
  `default_language` VARCHAR(10)     NOT NULL DEFAULT 'en',
  `date_format`      VARCHAR(20)     NOT NULL DEFAULT 'd.m.Y',
  `timezone`         VARCHAR(100)    NOT NULL DEFAULT 'UTC',
  `currency`         VARCHAR(10)     NOT NULL DEFAULT 'USD',
  `plan`             ENUM('trial','basic','professional','enterprise') NOT NULL DEFAULT 'trial',
  `trial_ends_at`    DATE            DEFAULT NULL,
  `status`           ENUM('active','inactive','suspended') NOT NULL DEFAULT 'active',
  `address`          TEXT            DEFAULT NULL,
  `phone`            VARCHAR(50)     DEFAULT NULL,
  `email`            VARCHAR(255)    DEFAULT NULL,
  `website`          VARCHAR(255)    DEFAULT NULL,
  `tax_number`       VARCHAR(100)    DEFAULT NULL,
  `tax_office`       VARCHAR(100)    DEFAULT NULL,
  `trade_registry_no` VARCHAR(100)   DEFAULT NULL,
  `created_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_companies_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Users ────────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `users` (
  `id`              INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `company_id`      INT UNSIGNED  NOT NULL,
  `employee_id`     INT UNSIGNED  DEFAULT NULL,
  `email`           VARCHAR(255)  NOT NULL,
  `password_hash`   VARCHAR(255)  NOT NULL,
  `role`            ENUM('super_admin','company_admin','hr_manager','department_manager','employee')
                                  NOT NULL DEFAULT 'employee',
  `language`        VARCHAR(10)   NOT NULL DEFAULT 'en',
  `has_custom_language` TINYINT(1) NOT NULL DEFAULT 0,
  `avatar`          VARCHAR(500)  DEFAULT NULL,
  `last_login_at`   DATETIME      NULL DEFAULT NULL,
  `is_active`       TINYINT(1)    NOT NULL DEFAULT 1,
  `remember_token`  VARCHAR(100)  DEFAULT NULL,
  `created_at`      TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`      TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_users_email_company` (`email`, `company_id`),
  KEY `idx_users_company` (`company_id`),
  CONSTRAINT `fk_users_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Password Resets ──────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `password_resets` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `email`       VARCHAR(255)  NOT NULL,
  `token`       VARCHAR(128)  NOT NULL,
  `created_at`  DATETIME      NOT NULL,
  `expires_at`  DATETIME      NOT NULL,
  `used_at`     DATETIME      DEFAULT NULL,
  INDEX `idx_password_resets_email` (`email`),
  INDEX `idx_password_resets_token` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Departments ─────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `departments` (
  `id`          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `company_id`  INT UNSIGNED  NOT NULL,
  `name`        VARCHAR(255)  NOT NULL,
  `parent_id`   INT UNSIGNED  DEFAULT NULL,
  `manager_id`  INT UNSIGNED  DEFAULT NULL,
  `created_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_departments_company` (`company_id`),
  CONSTRAINT `fk_departments_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Positions ────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `positions` (
  `id`            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `company_id`    INT UNSIGNED  NOT NULL,
  `title`         VARCHAR(255)  NOT NULL,
  `department_id` INT UNSIGNED  DEFAULT NULL,
  `created_at`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_positions_company` (`company_id`),
  CONSTRAINT `fk_positions_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Employees ────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `employees` (
  `id`                INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `company_id`        INT UNSIGNED    NOT NULL,
  `user_id`           INT UNSIGNED    DEFAULT NULL,
  `employee_code`     VARCHAR(50)     DEFAULT NULL,
  `first_name`        VARCHAR(100)    NOT NULL,
  `last_name`         VARCHAR(100)    NOT NULL,
  `email`             VARCHAR(255)    DEFAULT NULL,
  `phone`             VARCHAR(50)     DEFAULT NULL,
  `gender`            ENUM('male','female','other') DEFAULT NULL,
  `date_of_birth`     DATE            DEFAULT NULL,
  `national_id`       VARCHAR(50)     DEFAULT NULL,
  `department_id`     INT UNSIGNED    DEFAULT NULL,
  `position_id`       INT UNSIGNED    DEFAULT NULL,
  `manager_id`        INT UNSIGNED    DEFAULT NULL,
  `hire_date`         DATE            DEFAULT NULL,
  `termination_date`  DATE            DEFAULT NULL,
  `employment_type`   ENUM('full_time','part_time','contract','intern') NOT NULL DEFAULT 'full_time',
  `base_salary`       DECIMAL(15,2)   DEFAULT NULL,
  `iban`              VARCHAR(50)     DEFAULT NULL,
  `bank_name`         VARCHAR(100)    DEFAULT NULL,
  `currency`          VARCHAR(10)     NOT NULL DEFAULT 'USD',
  `address`           TEXT            DEFAULT NULL,
  `city`              VARCHAR(100)    DEFAULT NULL,
  `country`           VARCHAR(100)    DEFAULT NULL,
  `photo`             VARCHAR(500)    DEFAULT NULL,
  `status`            ENUM('active','inactive','terminated') NOT NULL DEFAULT 'active',
  `notes`             TEXT            DEFAULT NULL,
  `created_at`        TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`        TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_employees_company`    (`company_id`),
  KEY `idx_employees_department` (`department_id`),
  KEY `idx_employees_status`     (`status`),
  CONSTRAINT `fk_employees_company`    FOREIGN KEY (`company_id`)    REFERENCES `companies`    (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_employees_department` FOREIGN KEY (`department_id`) REFERENCES `departments`  (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_employees_position`   FOREIGN KEY (`position_id`)   REFERENCES `positions`    (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Leave Types ──────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `leave_types` (
  `id`                INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `company_id`        INT UNSIGNED  NOT NULL,
  `name`              VARCHAR(100)  NOT NULL,
  `days_per_year`     INT           NOT NULL DEFAULT 0,
  `carry_over_days`   INT           NOT NULL DEFAULT 0,
  `is_paid`           TINYINT(1)    NOT NULL DEFAULT 1,
  `requires_approval` TINYINT(1)    NOT NULL DEFAULT 1,
  `color`             VARCHAR(20)   NOT NULL DEFAULT '#3B82F6',
  `created_at`        TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`        TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_leave_types_company` (`company_id`),
  CONSTRAINT `fk_leave_types_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Leave Requests ───────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `leave_requests` (
  `id`               INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `company_id`       INT UNSIGNED    NOT NULL,
  `employee_id`      INT UNSIGNED    NOT NULL,
  `leave_type_id`    INT UNSIGNED    NOT NULL,
  `start_date`       DATE            NOT NULL,
  `end_date`         DATE            NOT NULL,
  `days_count`       DECIMAL(5,1)    NOT NULL DEFAULT 1.0,
  `reason`           TEXT            DEFAULT NULL,
  `status`           ENUM('pending','approved','rejected','cancelled') NOT NULL DEFAULT 'pending',
  `approved_by`      INT UNSIGNED    DEFAULT NULL,
  `approved_at`      DATETIME        NULL DEFAULT NULL,
  `rejection_reason` TEXT            DEFAULT NULL,
  `created_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_leave_requests_employee` (`employee_id`),
  KEY `idx_leave_requests_status`   (`status`),
  CONSTRAINT `fk_leave_requests_company`    FOREIGN KEY (`company_id`)    REFERENCES `companies`    (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_leave_requests_employee`   FOREIGN KEY (`employee_id`)   REFERENCES `employees`   (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_leave_requests_leave_type` FOREIGN KEY (`leave_type_id`) REFERENCES `leave_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Attendance Logs ──────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `attendance_logs` (
  `id`           INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `company_id`   INT UNSIGNED    NOT NULL,
  `employee_id`  INT UNSIGNED    NOT NULL,
  `date`         DATE            NOT NULL,
  `clock_in`     TIME            DEFAULT NULL,
  `clock_out`    TIME            DEFAULT NULL,
  `hours_worked` DECIMAL(5,2)    DEFAULT NULL,
  `status`       ENUM('present','absent','late','half_day','on_leave') NOT NULL DEFAULT 'present',
  `notes`        TEXT            DEFAULT NULL,
  `created_at`   TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_attendance_employee_date` (`employee_id`, `date`),
  KEY `idx_attendance_company` (`company_id`),
  CONSTRAINT `fk_attendance_company`  FOREIGN KEY (`company_id`)  REFERENCES `companies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_attendance_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Shifts ──────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `shifts` (
  `id`             INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `company_id`     INT UNSIGNED  NOT NULL,
  `name`           VARCHAR(100)  NOT NULL,
  `start_time`     TIME          NOT NULL,
  `end_time`       TIME          NOT NULL,
  `break_minutes`  INT           NOT NULL DEFAULT 0,
  `color`          VARCHAR(20)   NOT NULL DEFAULT '#3B82F6',
  `created_at`     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_shifts_company` (`company_id`),
  CONSTRAINT `fk_shifts_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Shift Assignments ────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `shift_assignments` (
  `id`          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `company_id`  INT UNSIGNED  NOT NULL,
  `employee_id` INT UNSIGNED  NOT NULL,
  `shift_id`    INT UNSIGNED  NOT NULL,
  `date`        DATE          NOT NULL,
  `created_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_shift_assignment` (`employee_id`, `date`),
  KEY `idx_shift_assignments_company` (`company_id`),
  CONSTRAINT `fk_shift_assignments_company`  FOREIGN KEY (`company_id`)  REFERENCES `companies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_shift_assignments_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_shift_assignments_shift`    FOREIGN KEY (`shift_id`)    REFERENCES `shifts`    (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Payroll Periods ──────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `payroll_periods` (
  `id`           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `company_id`   INT UNSIGNED  NOT NULL,
  `year`         INT           NOT NULL,
  `month`        INT           NOT NULL,
  `name`         VARCHAR(100)  DEFAULT NULL,
  `status`       ENUM('draft','processing','completed','paid') NOT NULL DEFAULT 'draft',
  `processed_at` DATETIME      NULL DEFAULT NULL,
  `paid_at`      DATETIME      NULL DEFAULT NULL,
  `notes`        TEXT          DEFAULT NULL,
  `created_at`   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_payroll_period` (`company_id`, `year`, `month`),
  CONSTRAINT `fk_payroll_periods_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Payroll Items ────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `payroll_items` (
  `id`                    INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `company_id`            INT UNSIGNED    NOT NULL,
  `period_id`             INT UNSIGNED    NOT NULL,
  `employee_id`           INT UNSIGNED    NOT NULL,
  `base_salary`           DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
  `work_days`             INT             NOT NULL DEFAULT 30,
  `missing_days`          INT             NOT NULL DEFAULT 0,
  `overtime_hours`        DECIMAL(5,2)    NOT NULL DEFAULT 0.00,
  `overtime_amount`       DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
  `bonus`                 DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
  `allowances`            DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
  `gross_salary`          DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
  `sgk_employee`          DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
  `unemployment_employee` DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
  `tax_base`              DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
  `cumulative_tax_base`   DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
  `income_tax`            DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
  `tax_exemption`         DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
  `stamp_tax`             DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
  `stamp_tax_exemption`   DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
  `advance_deduction`     DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
  `garnishment_deduction` DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
  `bes_deduction`         DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
  `total_deductions`      DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
  `net_salary`            DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
  `sgk_employer`          DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
  `unemployment_employer` DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
  `total_employer_cost`   DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
  `components`            JSON            DEFAULT NULL,
  `notes`                 TEXT            DEFAULT NULL,
  `created_at`        TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`        TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_payroll_item` (`period_id`, `employee_id`),
  KEY `idx_payroll_items_company` (`company_id`),
  CONSTRAINT `fk_payroll_items_company`  FOREIGN KEY (`company_id`)  REFERENCES `companies`       (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_payroll_items_period`   FOREIGN KEY (`period_id`)   REFERENCES `payroll_periods` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_payroll_items_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees`       (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Performance Reviews ──────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `performance_reviews` (
  `id`              INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `company_id`      INT UNSIGNED    NOT NULL,
  `employee_id`     INT UNSIGNED    NOT NULL,
  `reviewer_id`     INT UNSIGNED    NOT NULL,
  `period_name`     VARCHAR(100)    DEFAULT NULL,
  `review_date`     DATE            DEFAULT NULL,
  `score`           DECIMAL(5,2)    DEFAULT NULL,
  `overall_rating`  ENUM('poor','below_average','average','good','excellent') DEFAULT NULL,
  `strengths`       TEXT            DEFAULT NULL,
  `improvements`    TEXT            DEFAULT NULL,
  `comments`        TEXT            DEFAULT NULL,
  `status`          ENUM('draft','submitted','acknowledged') NOT NULL DEFAULT 'draft',
  `created_at`      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_perf_reviews_company`  (`company_id`),
  KEY `idx_perf_reviews_employee` (`employee_id`),
  CONSTRAINT `fk_perf_reviews_company`  FOREIGN KEY (`company_id`)  REFERENCES `companies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_perf_reviews_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Performance Goals ────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `performance_goals` (
  `id`                  INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `company_id`          INT UNSIGNED  NOT NULL,
  `employee_id`         INT UNSIGNED  NOT NULL,
  `title`               VARCHAR(255)  NOT NULL,
  `description`         TEXT          DEFAULT NULL,
  `target_value`        VARCHAR(100)  DEFAULT NULL,
  `current_progress`    VARCHAR(100)  DEFAULT NULL,
  `progress_percentage` INT           NOT NULL DEFAULT 0,
  `due_date`            DATE          DEFAULT NULL,
  `status`              ENUM('not_started','in_progress','completed','cancelled') NOT NULL DEFAULT 'not_started',
  `priority`            ENUM('low','medium','high') NOT NULL DEFAULT 'medium',
  `created_at`          TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`          TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_perf_goals_company`  (`company_id`),
  KEY `idx_perf_goals_employee` (`employee_id`),
  CONSTRAINT `fk_perf_goals_company`  FOREIGN KEY (`company_id`)  REFERENCES `companies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_perf_goals_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Job Postings ────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `job_postings` (
  `id`            INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `company_id`    INT UNSIGNED    NOT NULL,
  `title`         VARCHAR(255)    NOT NULL,
  `department_id` INT UNSIGNED    DEFAULT NULL,
  `position_id`   INT UNSIGNED    DEFAULT NULL,
  `description`   TEXT            DEFAULT NULL,
  `requirements`  TEXT            DEFAULT NULL,
  `type`          ENUM('full_time','part_time','contract','intern') NOT NULL DEFAULT 'full_time',
  `location`      VARCHAR(255)    DEFAULT NULL,
  `salary_min`    DECIMAL(15,2)   DEFAULT NULL,
  `salary_max`    DECIMAL(15,2)   DEFAULT NULL,
  `currency`      VARCHAR(10)     NOT NULL DEFAULT 'USD',
  `status`        ENUM('draft','open','closed','on_hold') NOT NULL DEFAULT 'draft',
  `deadline`      DATE            DEFAULT NULL,
  `created_by`    INT UNSIGNED    DEFAULT NULL,
  `created_at`    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_job_postings_company` (`company_id`),
  CONSTRAINT `fk_job_postings_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Applicants ───────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `applicants` (
  `id`              INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `company_id`      INT UNSIGNED  NOT NULL,
  `job_posting_id`  INT UNSIGNED  NOT NULL,
  `first_name`      VARCHAR(100)  NOT NULL,
  `last_name`       VARCHAR(100)  NOT NULL,
  `email`           VARCHAR(255)  NOT NULL,
  `phone`           VARCHAR(50)   DEFAULT NULL,
  `resume_path`     VARCHAR(500)  DEFAULT NULL,
  `cover_letter`    TEXT          DEFAULT NULL,
  `stage`           ENUM('applied','screening','interview','offer','hired','rejected') NOT NULL DEFAULT 'applied',
  `rating`          TINYINT       NOT NULL DEFAULT 0,
  `notes`           TEXT          DEFAULT NULL,
  `created_at`      TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`      TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_applicants_company` (`company_id`),
  KEY `idx_applicants_posting` (`job_posting_id`),
  CONSTRAINT `fk_applicants_company` FOREIGN KEY (`company_id`)     REFERENCES `companies`    (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_applicants_posting` FOREIGN KEY (`job_posting_id`) REFERENCES `job_postings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Audit Logs ───────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id`          BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `company_id`  INT UNSIGNED     DEFAULT NULL,
  `user_id`     INT UNSIGNED     DEFAULT NULL,
  `action`      VARCHAR(100)     NOT NULL,
  `model_type`  VARCHAR(100)     DEFAULT NULL,
  `model_id`    INT UNSIGNED     DEFAULT NULL,
  `old_values`  JSON             DEFAULT NULL,
  `new_values`  JSON             DEFAULT NULL,
  `ip_address`  VARCHAR(45)      DEFAULT NULL,
  `user_agent`  TEXT             DEFAULT NULL,
  `created_at`  TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_audit_company` (`company_id`),
  KEY `idx_audit_user`    (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Notifications ────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `notifications` (
  `id`          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `company_id`  INT UNSIGNED  NOT NULL,
  `user_id`     INT UNSIGNED  NOT NULL,
  `title`       VARCHAR(255)  NOT NULL,
  `body`        TEXT          DEFAULT NULL,
  `type`        VARCHAR(50)   NOT NULL DEFAULT 'info',
  `link`        VARCHAR(500)  DEFAULT NULL,
  `read_at`     DATETIME      NULL DEFAULT NULL,
  `created_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_notifications_user`    (`user_id`),
  KEY `idx_notifications_company` (`company_id`),
  CONSTRAINT `fk_notifications_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_notifications_user`    FOREIGN KEY (`user_id`)    REFERENCES `users`     (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Settings ─────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `settings` (
  `id`          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `company_id`  INT UNSIGNED  DEFAULT NULL,
  `key`         VARCHAR(100)  NOT NULL,
  `value`       TEXT          DEFAULT NULL,
  `created_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_settings_company_key` (`company_id`, `key`),
  CONSTRAINT `fk_settings_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Announcement Categories ───────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `announcement_categories` (
  `id`           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `company_id`   INT UNSIGNED  NOT NULL,
  `name`         VARCHAR(100)  NOT NULL,
  `slug`         VARCHAR(50)   NOT NULL,
  `color`        VARCHAR(50)   NOT NULL DEFAULT 'blue',
  `created_at`   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_announcement_categories_company` (`company_id`),
  UNIQUE KEY `idx_company_slug` (`company_id`, `slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Announcements ────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `announcements` (
  `id`           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `company_id`   INT UNSIGNED  NOT NULL,
  `user_id`      INT UNSIGNED  NOT NULL,
  `title`        VARCHAR(255)  NOT NULL,
  `content`      TEXT          NOT NULL,
  `category`     VARCHAR(50)   NOT NULL DEFAULT 'general',
  `is_pinned`    TINYINT(1)    NOT NULL DEFAULT 0,
  `published_at` DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at`   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_announcements_company` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Emergency Checkins ───────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `emergency_checkins` (
  `id`          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `company_id`  INT UNSIGNED  NOT NULL,
  `employee_id` INT UNSIGNED  NOT NULL,
  `status`      ENUM('safe', 'need_help') NOT NULL DEFAULT 'safe',
  `location`    VARCHAR(255)  DEFAULT NULL,
  `notes`       TEXT          DEFAULT NULL,
  `reported_at` DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_emergency_company` (`company_id`),
  KEY `idx_emergency_emp`     (`employee_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Salary History ───────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `salary_history` (
  `id`             INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `company_id`     INT UNSIGNED  NOT NULL,
  `employee_id`    INT UNSIGNED  NOT NULL,
  `old_salary`     DECIMAL(15,2) DEFAULT NULL,
  `new_salary`     DECIMAL(15,2) NOT NULL,
  `change_type`    ENUM('increase', 'promotion', 'adjustment', 'bonus') NOT NULL DEFAULT 'increase',
  `effective_date` DATE          NOT NULL,
  `notes`          VARCHAR(255)  DEFAULT NULL,
  `created_at`     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_salary_history_company` (`company_id`),
  KEY `idx_salary_history_emp`     (`employee_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ─── Done ─────────────────────────────────────────────────────────────────────
-- Next step: run database/seeds/seed.php to populate demo data.
