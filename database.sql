-- Database name: fatwa_guide
CREATE DATABASE IF NOT EXISTS fatwa_guide CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fatwa_guide;

-- --------------------------------------------------------
-- Table structure for table `users` (Admins/Muftis)
-- --------------------------------------------------------
CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','mufti','ai_agent') NOT NULL DEFAULT 'mufti',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `categories`
-- --------------------------------------------------------
CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default categories
INSERT INTO `categories` (`name`, `slug`, `description`) VALUES
('عقائد', 'aqaaid', 'ایمان، عقیدہ اہل سنت اور بنیادی اعتقادی مسائل'),
('عبادات', 'ibaadaat', 'نماز، روزہ، زکوٰۃ، اور حج و عمرہ سے متعلق مسائل'),
('معاملات', 'maamlaat', 'خرید و فروخت، تجارت، مالی مسائل'),
('جدید مسائل', 'jadeed-masail', 'بینکاری، ڈیجیٹل کرنسی اور معاصر فقہی مسائل'),
('اخلاق و آداب', 'akhlaq', 'معاشرت، حقوق العباد، آداب'),
('تصوف', 'tasawwuf', 'ذکر و اذکار، روحانی اصلاح');

-- --------------------------------------------------------
-- Table structure for table `fatwas`
-- --------------------------------------------------------
CREATE TABLE `fatwas` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `tracking_id` varchar(50) NOT NULL,
  
  -- Question Info
  `question_title` varchar(255) NOT NULL,
  `question_detail` text NOT NULL,
  `asker_name` varchar(255) DEFAULT NULL,
  `asker_contact` varchar(255) DEFAULT NULL,
  
  -- Answer Info
  `answer_text` text DEFAULT NULL,
  `citations_text` text DEFAULT NULL,
  
  -- Relations
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `mufti_id` bigint(20) UNSIGNED DEFAULT NULL, -- Who approved it
  
  -- Status (Draft = Just submitted, AI Draft = AI generated answer, Approved = Ready to publish)
  `status` enum('pending','ai_draft','approved','rejected') NOT NULL DEFAULT 'pending',
  `views` int(11) NOT NULL DEFAULT 0,
  
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `published_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `fatwas_tracking_id_unique` (`tracking_id`),
  KEY `fatwas_category_id_foreign` (`category_id`),
  KEY `fatwas_mufti_id_foreign` (`mufti_id`),
  CONSTRAINT `fatwas_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fatwas_mufti_id_foreign` FOREIGN KEY (`mufti_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `audit_logs` (For Security Digest)
-- --------------------------------------------------------
CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `event` varchar(255) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `status` varchar(50) NOT NULL,
  `details` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
