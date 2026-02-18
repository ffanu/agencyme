/*
 AgencyCRM - MySQL Schema
 Author: Harmonika Tech
 Version: 1.0.0
 Last updated: 2026-02-19

 Notes:
 - Target: MySQL 8.0+ / MariaDB 10.5+
 - Import into an empty database.
 - WARNING: This file drops existing tables with the same names.
*/

SET NAMES utf8mb4;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;

DROP TABLE IF EXISTS `migrations`;
DROP TABLE IF EXISTS `ticket_messages`;
DROP TABLE IF EXISTS `tickets`;
DROP TABLE IF EXISTS `deliverable_approvals`;
DROP TABLE IF EXISTS `deliverable_files`;
DROP TABLE IF EXISTS `deliverables`;
DROP TABLE IF EXISTS `expenses`;
DROP TABLE IF EXISTS `time_entries`;
DROP TABLE IF EXISTS `recurring_invoice_lines`;
DROP TABLE IF EXISTS `recurring_invoices`;
DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `invoice_lines`;
DROP TABLE IF EXISTS `invoices`;
DROP TABLE IF EXISTS `proposal_lines`;
DROP TABLE IF EXISTS `proposals`;
DROP TABLE IF EXISTS `tasks`;
DROP TABLE IF EXISTS `projects`;
DROP TABLE IF EXISTS `comments`;
DROP TABLE IF EXISTS `activities`;
DROP TABLE IF EXISTS `settings`;
DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `job_batches`;
DROP TABLE IF EXISTS `jobs`;
DROP TABLE IF EXISTS `cache_locks`;
DROP TABLE IF EXISTS `cache`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `clients`;

CREATE TABLE `clients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `contact_name` varchar(255) NULL,
  `contact_email` varchar(255) NULL,
  `contact_phone` varchar(255) NULL,
  `address` text NULL,
  `notes` text NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'client',
  `client_id` bigint unsigned NULL DEFAULT NULL,
  `portal_permissions` json NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`),
  KEY `users_client_id_index` (`client_id`),
  CONSTRAINT `users_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint unsigned NULL DEFAULT NULL,
  `ip_address` varchar(45) NULL DEFAULT NULL,
  `user_agent` text NULL,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned NULL DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext NULL,
  `cancelled_at` int NULL DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `group` varchar(255) NOT NULL DEFAULT 'general',
  `key` varchar(255) NOT NULL,
  `value` text NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`),
  KEY `settings_group_index` (`group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `projects` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `start_date` date NULL DEFAULT NULL,
  `due_date` date NULL DEFAULT NULL,
  `completed_date` date NULL DEFAULT NULL,
  `budget_cents` bigint unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `projects_client_id_index` (`client_id`),
  CONSTRAINT `projects_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tasks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `project_id` bigint unsigned NOT NULL,
  `created_by_user_id` bigint unsigned NULL DEFAULT NULL,
  `assigned_to_user_id` bigint unsigned NULL DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NULL,
  `status` varchar(255) NOT NULL DEFAULT 'todo',
  `priority` tinyint unsigned NOT NULL DEFAULT 2,
  `due_date` date NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tasks_project_id_index` (`project_id`),
  KEY `tasks_created_by_user_id_index` (`created_by_user_id`),
  KEY `tasks_assigned_to_user_id_index` (`assigned_to_user_id`),
  CONSTRAINT `tasks_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tasks_created_by_user_id_foreign` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tasks_assigned_to_user_id_foreign` FOREIGN KEY (`assigned_to_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `proposals` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `project_id` bigint unsigned NULL DEFAULT NULL,
  `created_by_user_id` bigint unsigned NULL DEFAULT NULL,
  `number` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `issued_date` date NULL DEFAULT NULL,
  `valid_until` date NULL DEFAULT NULL,
  `currency_code` varchar(3) NOT NULL DEFAULT 'USD',
  `subtotal_cents` bigint unsigned NOT NULL DEFAULT 0,
  `tax_cents` bigint unsigned NOT NULL DEFAULT 0,
  `total_cents` bigint unsigned NOT NULL DEFAULT 0,
  `notes` text NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `accepted_at` timestamp NULL DEFAULT NULL,
  `declined_at` timestamp NULL DEFAULT NULL,
  `decided_ip` varchar(45) NULL DEFAULT NULL,
  `decided_user_agent` text NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `proposals_number_unique` (`number`),
  KEY `proposals_client_id_status_index` (`client_id`, `status`),
  KEY `proposals_project_id_index` (`project_id`),
  KEY `proposals_created_by_user_id_index` (`created_by_user_id`),
  CONSTRAINT `proposals_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `proposals_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE SET NULL,
  CONSTRAINT `proposals_created_by_user_id_foreign` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `proposal_lines` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `proposal_id` bigint unsigned NOT NULL,
  `position` int unsigned NOT NULL DEFAULT 0,
  `description` varchar(255) NOT NULL,
  `quantity` int unsigned NOT NULL DEFAULT 1,
  `unit_price_cents` bigint unsigned NOT NULL DEFAULT 0,
  `line_total_cents` bigint unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `proposal_lines_proposal_id_position_index` (`proposal_id`, `position`),
  CONSTRAINT `proposal_lines_proposal_id_foreign` FOREIGN KEY (`proposal_id`) REFERENCES `proposals` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `invoices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `project_id` bigint unsigned NULL DEFAULT NULL,
  `proposal_id` bigint unsigned NULL DEFAULT NULL,
  `number` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `issued_date` date NULL DEFAULT NULL,
  `due_date` date NULL DEFAULT NULL,
  `currency_code` varchar(3) NOT NULL DEFAULT 'USD',
  `subtotal_cents` bigint unsigned NOT NULL DEFAULT 0,
  `tax_cents` bigint unsigned NOT NULL DEFAULT 0,
  `total_cents` bigint unsigned NOT NULL DEFAULT 0,
  `notes` text NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoices_number_unique` (`number`),
  KEY `invoices_client_id_index` (`client_id`),
  KEY `invoices_project_id_index` (`project_id`),
  KEY `invoices_proposal_id_index` (`proposal_id`),
  CONSTRAINT `invoices_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `invoices_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE SET NULL,
  CONSTRAINT `invoices_proposal_id_foreign` FOREIGN KEY (`proposal_id`) REFERENCES `proposals` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `invoice_lines` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint unsigned NOT NULL,
  `position` int unsigned NOT NULL DEFAULT 0,
  `description` varchar(255) NOT NULL,
  `quantity` int unsigned NOT NULL DEFAULT 1,
  `unit_price_cents` bigint unsigned NOT NULL DEFAULT 0,
  `line_total_cents` bigint unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `invoice_lines_invoice_id_index` (`invoice_id`),
  CONSTRAINT `invoice_lines_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint unsigned NOT NULL,
  `created_by_user_id` bigint unsigned NULL DEFAULT NULL,
  `amount_cents` bigint unsigned NOT NULL,
  `currency_code` varchar(3) NOT NULL DEFAULT 'USD',
  `method` varchar(255) NOT NULL DEFAULT 'manual',
  `reference` varchar(255) NULL DEFAULT NULL,
  `paid_date` date NOT NULL,
  `notes` text NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payments_invoice_id_paid_date_index` (`invoice_id`, `paid_date`),
  KEY `payments_created_by_user_id_index` (`created_by_user_id`),
  CONSTRAINT `payments_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payments_created_by_user_id_foreign` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `recurring_invoices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `project_id` bigint unsigned NULL DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `interval_unit` varchar(255) NOT NULL DEFAULT 'month',
  `interval_count` int unsigned NOT NULL DEFAULT 1,
  `next_run_date` date NOT NULL,
  `last_run_date` date NULL DEFAULT NULL,
  `due_days` int unsigned NOT NULL DEFAULT 14,
  `currency_code` varchar(3) NOT NULL DEFAULT 'USD',
  `tax_cents` bigint unsigned NOT NULL DEFAULT 0,
  `notes` text NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `recurring_invoices_client_id_index` (`client_id`),
  KEY `recurring_invoices_project_id_index` (`project_id`),
  KEY `recurring_invoices_status_next_run_date_index` (`status`, `next_run_date`),
  CONSTRAINT `recurring_invoices_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `recurring_invoices_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `recurring_invoice_lines` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `recurring_invoice_id` bigint unsigned NOT NULL,
  `position` int unsigned NOT NULL DEFAULT 0,
  `description` varchar(255) NOT NULL,
  `quantity` int unsigned NOT NULL DEFAULT 1,
  `unit_price_cents` bigint unsigned NOT NULL DEFAULT 0,
  `line_total_cents` bigint unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ril_recurring_position_index` (`recurring_invoice_id`, `position`),
  CONSTRAINT `recurring_invoice_lines_recurring_invoice_id_foreign` FOREIGN KEY (`recurring_invoice_id`) REFERENCES `recurring_invoices` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `time_entries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `project_id` bigint unsigned NOT NULL,
  `task_id` bigint unsigned NULL DEFAULT NULL,
  `user_id` bigint unsigned NOT NULL,
  `work_date` date NOT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `ended_at` timestamp NULL DEFAULT NULL,
  `duration_minutes` int unsigned NOT NULL DEFAULT 0,
  `billable` tinyint(1) NOT NULL DEFAULT 1,
  `hourly_rate_cents` bigint unsigned NOT NULL DEFAULT 0,
  `description` text NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `time_entries_project_id_index` (`project_id`),
  KEY `time_entries_task_id_index` (`task_id`),
  KEY `time_entries_user_id_work_date_index` (`user_id`, `work_date`),
  CONSTRAINT `time_entries_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `time_entries_task_id_foreign` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE SET NULL,
  CONSTRAINT `time_entries_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `expenses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `project_id` bigint unsigned NOT NULL,
  `created_by_user_id` bigint unsigned NULL DEFAULT NULL,
  `expense_date` date NOT NULL,
  `description` varchar(255) NOT NULL,
  `amount_cents` bigint unsigned NOT NULL DEFAULT 0,
  `currency_code` varchar(3) NOT NULL DEFAULT 'USD',
  `billable` tinyint(1) NOT NULL DEFAULT 0,
  `receipt_path` varchar(255) NULL DEFAULT NULL,
  `receipt_name` varchar(255) NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `expenses_project_id_expense_date_index` (`project_id`, `expense_date`),
  KEY `expenses_created_by_user_id_index` (`created_by_user_id`),
  CONSTRAINT `expenses_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `expenses_created_by_user_id_foreign` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `deliverables` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `project_id` bigint unsigned NOT NULL,
  `created_by_user_id` bigint unsigned NULL DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `due_date` date NULL DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `deliverables_project_id_status_index` (`project_id`, `status`),
  KEY `deliverables_created_by_user_id_index` (`created_by_user_id`),
  CONSTRAINT `deliverables_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `deliverables_created_by_user_id_foreign` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `deliverable_files` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `deliverable_id` bigint unsigned NOT NULL,
  `version` int unsigned NOT NULL DEFAULT 1,
  `uploaded_by_user_id` bigint unsigned NULL DEFAULT NULL,
  `path` varchar(255) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `mime_type` varchar(255) NULL DEFAULT NULL,
  `size_bytes` bigint unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `deliverable_files_deliverable_id_version_index` (`deliverable_id`, `version`),
  KEY `deliverable_files_uploaded_by_user_id_index` (`uploaded_by_user_id`),
  CONSTRAINT `deliverable_files_deliverable_id_foreign` FOREIGN KEY (`deliverable_id`) REFERENCES `deliverables` (`id`) ON DELETE CASCADE,
  CONSTRAINT `deliverable_files_uploaded_by_user_id_foreign` FOREIGN KEY (`uploaded_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `deliverable_approvals` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `deliverable_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NULL DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `notes` text NULL,
  `decided_at` timestamp NOT NULL,
  `ip_address` varchar(45) NULL DEFAULT NULL,
  `user_agent` text NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `deliverable_approvals_deliverable_id_user_id_unique` (`deliverable_id`, `user_id`),
  KEY `deliverable_approvals_user_id_index` (`user_id`),
  CONSTRAINT `deliverable_approvals_deliverable_id_foreign` FOREIGN KEY (`deliverable_id`) REFERENCES `deliverables` (`id`) ON DELETE CASCADE,
  CONSTRAINT `deliverable_approvals_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tickets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `project_id` bigint unsigned NULL DEFAULT NULL,
  `created_by_user_id` bigint unsigned NULL DEFAULT NULL,
  `assigned_to_user_id` bigint unsigned NULL DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'open',
  `priority` tinyint unsigned NOT NULL DEFAULT 2,
  `last_reply_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tickets_client_id_status_index` (`client_id`, `status`),
  KEY `tickets_project_id_index` (`project_id`),
  KEY `tickets_created_by_user_id_index` (`created_by_user_id`),
  KEY `tickets_assigned_to_user_id_index` (`assigned_to_user_id`),
  CONSTRAINT `tickets_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tickets_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tickets_created_by_user_id_foreign` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tickets_assigned_to_user_id_foreign` FOREIGN KEY (`assigned_to_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ticket_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ticket_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NULL DEFAULT NULL,
  `message` text NOT NULL,
  `attachment_path` varchar(255) NULL DEFAULT NULL,
  `attachment_name` varchar(255) NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ticket_messages_ticket_id_index` (`ticket_id`),
  KEY `ticket_messages_user_id_index` (`user_id`),
  CONSTRAINT `ticket_messages_ticket_id_foreign` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ticket_messages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `activities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NULL DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `subject_type` varchar(255) NULL DEFAULT NULL,
  `subject_id` bigint unsigned NULL DEFAULT NULL,
  `meta` json NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activities_user_id_index` (`user_id`),
  KEY `activities_action_index` (`action`),
  KEY `activities_subject_type_subject_id_index` (`subject_type`, `subject_id`),
  CONSTRAINT `activities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `comments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `commentable_type` varchar(255) NOT NULL,
  `commentable_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NULL DEFAULT NULL,
  `is_internal` tinyint(1) NOT NULL DEFAULT 1,
  `body` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `comments_commentable_type_commentable_id_index` (`commentable_type`, `commentable_id`),
  KEY `comments_user_id_index` (`user_id`),
  CONSTRAINT `comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`migration`, `batch`) VALUES
('0001_01_01_000000_create_users_table', 1),
('0001_01_01_000001_create_cache_table', 1),
('0001_01_01_000002_create_jobs_table', 1),
('2026_02_18_032144_create_clients_table', 1),
('2026_02_18_032149_create_invoice_lines_table', 1),
('2026_02_18_032149_create_invoices_table', 1),
('2026_02_18_032149_create_projects_table', 1),
('2026_02_18_032149_create_tasks_table', 1),
('2026_02_18_032156_add_role_and_client_id_to_users_table', 1),
('2026_02_18_042823_create_proposals_table', 1),
('2026_02_18_042824_create_deliverable_approvals_table', 1),
('2026_02_18_042824_create_deliverable_files_table', 1),
('2026_02_18_042824_create_deliverables_table', 1),
('2026_02_18_042824_create_expenses_table', 1),
('2026_02_18_042824_create_payments_table', 1),
('2026_02_18_042824_create_proposal_lines_table', 1),
('2026_02_18_042824_create_recurring_invoice_lines_table', 1),
('2026_02_18_042824_create_recurring_invoices_table', 1),
('2026_02_18_042824_create_time_entries_table', 1),
('2026_02_18_042825_create_activities_table', 1),
('2026_02_18_042825_create_comments_table', 1),
('2026_02_18_042825_create_settings_table', 1),
('2026_02_18_042825_create_ticket_messages_table', 1),
('2026_02_18_042825_create_tickets_table', 1),
('2026_02_18_054915_add_portal_permissions_to_users_table', 1),
('2026_02_18_054915_add_proposal_id_to_invoices_table', 1),
('2026_02_18_054915_add_version_to_deliverable_files_table', 1);

SET foreign_key_checks = 1;

