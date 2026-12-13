-- Mise à niveau de la base en ligne CREDS (généré le 2026-12-13 12:31)
-- Ajoute les tables, colonnes et contenus présents en local. Ne modifie ni ne supprime aucune donnée existante.
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';
START TRANSACTION;

-- 1. Tables manquantes
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `user_name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_id` bigint unsigned DEFAULT NULL,
  `subject_label` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `changes` json DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  KEY `activity_logs_subject_type_subject_id_index` (`subject_type`,`subject_id`),
  KEY `activity_logs_created_at_index` (`created_at`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `article_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `article_categories_slug_unique` (`slug`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `article_comments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `article_id` bigint unsigned NOT NULL,
  `author_name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `author_email` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT '0',
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `article_comments_article_id_is_approved_index` (`article_id`,`is_approved`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `articles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `article_category_id` bigint unsigned DEFAULT NULL,
  `excerpt` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `excerpt_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `content_en` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `image` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_url` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `author` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT '0',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `articles_slug_unique` (`slug`),
  KEY `articles_published_at_index` (`published_at`),
  KEY `articles_article_category_id_foreign` (`article_category_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `collaboration_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kind` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `organisation` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attachment_path` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attachment_name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `page` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `admin_note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `document_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ri-file-line',
  `section` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `document_types_slug_unique` (`slug`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `entries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `entry_type_id` bigint unsigned DEFAULT NULL,
  `title` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `summary` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `summary_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `body` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `body_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `location` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `beneficiaries` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `beneficiaries_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `happened_at` date DEFAULT NULL,
  `person` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `person_role` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `person_role_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_published` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `entries_slug_unique` (`slug`),
  KEY `entries_entry_type_id_foreign` (`entry_type_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `entry_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ri-lightbulb-line',
  `page` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `entry_types_slug_unique` (`slug`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `event_registrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `event_id` bigint unsigned NOT NULL,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `organisation` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `event_registrations_event_id_email_unique` (`event_id`,`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `event_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `icon` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ri-calendar-event-line',
  `in_conferences` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `event_types_slug_unique` (`slug`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_type` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `summary` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `summary_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description_en` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `image` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime DEFAULT NULL,
  `location` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_online` tinyint(1) NOT NULL DEFAULT '0',
  `online_url` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `speakers` json DEFAULT NULL,
  `program` json DEFAULT NULL,
  `program_en` json DEFAULT NULL,
  `registration_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `registration_deadline` datetime DEFAULT NULL,
  `capacity` int unsigned DEFAULT NULL,
  `registration_url` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_published` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `events_slug_unique` (`slug`),
  KEY `events_is_published_starts_at_index` (`is_published`,`starts_at`),
  KEY `events_event_type_index` (`event_type`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `faq_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `faqs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `faq_category_id` bigint unsigned DEFAULT NULL,
  `question` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `question_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `faqs_faq_category_id_foreign` (`faq_category_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `gallery_albums` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cover` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `album_date` date DEFAULT NULL,
  `photos` json DEFAULT NULL,
  `videos` json DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_published` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `gallery_albums_slug_unique` (`slug`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `media_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `summary` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `summary_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `source` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `published_at` date DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_published` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `media_items_is_published_published_at_index` (`is_published`,`published_at`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `media_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ri-file-line',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `media_types_slug_unique` (`slug`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `newsletter_campaigns` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `subject` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `recipients_count` int unsigned NOT NULL DEFAULT '0',
  `failed_count` int unsigned NOT NULL DEFAULT '0',
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `newsletter_subscribers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'subscribed',
  `unsubscribe_token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `unsubscribed_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `newsletter_subscribers_email_unique` (`email`),
  UNIQUE KEY `newsletter_subscribers_unsubscribe_token_unique` (`unsubscribe_token`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `opportunities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `opportunity_type_id` bigint unsigned DEFAULT NULL,
  `title` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `organisation` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `summary` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `summary_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description_en` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `eligibility` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `eligibility_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `how_to_apply` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `how_to_apply_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `deadline` date DEFAULT NULL,
  `apply_url` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `apply_email` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `accepts_applications` tinyint(1) NOT NULL DEFAULT '1',
  `file` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_published` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `opportunities_slug_unique` (`slug`),
  KEY `opportunities_opportunity_type_id_foreign` (`opportunity_type_id`),
  KEY `opportunities_is_published_deadline_index` (`is_published`,`deadline`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `opportunity_applications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `opportunity_id` bigint unsigned NOT NULL,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `organisation` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cv_path` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cv_name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `document_path` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `document_name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `admin_note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `opportunity_applications_opportunity_id_email_unique` (`opportunity_id`,`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `opportunity_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ri-briefcase-line',
  `page` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `opportunity_types_slug_unique` (`slug`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `page_views` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `path` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `views` int unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `page_views_date_path_unique` (`date`,`path`),
  KEY `page_views_date_index` (`date`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `partner_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `partner_categories_slug_unique` (`slug`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `partners` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `acronym` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `partnership_type` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `website` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo_authorized` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `partners_category_index` (`category`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `partnership_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `partnership_types_slug_unique` (`slug`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `program_team_member` (
  `program_id` bigint unsigned NOT NULL,
  `team_member_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`program_id`,`team_member_id`),
  KEY `program_team_member_team_member_id_foreign` (`team_member_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `programs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `number` tinyint unsigned DEFAULT NULL,
  `slug` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `summary` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `summary_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `problematic` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `problematic_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `leader` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `results` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `results_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `image` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `programs_slug_unique` (`slug`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `project_team_member` (
  `project_id` bigint unsigned NOT NULL,
  `team_member_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`project_id`,`team_member_id`),
  KEY `project_team_member_team_member_id_foreign` (`team_member_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `projects` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `program_id` bigint unsigned DEFAULT NULL,
  `title` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ongoing',
  `summary` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `summary_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `context` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `context_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `objectives` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `objectives_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `methodology` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `methodology_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `location` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `team` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `partners` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `funding` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `funding_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `results` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `results_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `impact` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `impact_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `image` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_published` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `projects_slug_unique` (`slug`),
  KEY `projects_program_id_foreign` (`program_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `publication_team_member` (
  `publication_id` bigint unsigned NOT NULL,
  `team_member_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`publication_id`,`team_member_id`),
  KEY `publication_team_member_team_member_id_foreign` (`team_member_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `publication_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ri-article-line',
  `page` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `publication_types_slug_unique` (`slug`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `publications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `publication_type_id` bigint unsigned DEFAULT NULL,
  `program_id` bigint unsigned DEFAULT NULL,
  `title` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `authors` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `year` smallint unsigned DEFAULT NULL,
  `published_at` date DEFAULT NULL,
  `abstract` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `abstract_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `keywords` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keywords_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `source` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `programme` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `doi` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `identifier` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cover` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_published` tinyint(1) NOT NULL DEFAULT '0',
  `downloads` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `publications_slug_unique` (`slug`),
  KEY `publications_publication_type_id_foreign` (`publication_type_id`),
  KEY `publications_is_published_year_index` (`is_published`,`year`),
  KEY `publications_program_id_foreign` (`program_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `resource_documents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `author` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `year` smallint unsigned DEFAULT NULL,
  `file` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cover` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_published` tinyint(1) NOT NULL DEFAULT '0',
  `downloads` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `resource_documents_is_published_type_index` (`is_published`,`type`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `social_links` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `platform` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `social_links_is_active_sort_order_index` (`is_active`,`sort_order`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `static_pages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `static_pages_slug_unique` (`slug`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `team_groups` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `team_groups_slug_unique` (`slug`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `team_members` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `group` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'direction',
  `role` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `grade` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `grade_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `institution` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expertise` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expertise_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qualification` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `qualification_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `bio` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `bio_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `photo` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkedin` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `orcid` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `google_scholar` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `researchgate` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `team_members_slug_unique` (`slug`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `training_registrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `training_id` bigint unsigned NOT NULL,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `organisation` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profession` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `admin_note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `training_registrations_training_id_email_unique` (`training_id`,`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `training_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ri-graduation-cap-line',
  `page` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `training_types_slug_unique` (`slug`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `trainings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `training_type_id` bigint unsigned DEFAULT NULL,
  `title` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `summary` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `summary_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `objectives` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `objectives_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `audience` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `audience_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `prerequisites` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `prerequisites_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `format` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `duration` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `duration_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trainer` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `registration_deadline` date DEFAULT NULL,
  `fee` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fee_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seats` int unsigned DEFAULT NULL,
  `registration_url` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `accepts_registrations` tinyint(1) NOT NULL DEFAULT '1',
  `file` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_published` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `trainings_slug_unique` (`slug`),
  KEY `trainings_training_type_id_foreign` (`training_type_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Colonnes manquantes
ALTER TABLE `entreprises` ADD COLUMN `name_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `name`;
ALTER TABLE `entreprises` ADD COLUMN `presentation_file` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `is_maintenance`;
ALTER TABLE `slides` ADD COLUMN `name_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `name`;
ALTER TABLE `slides` ADD COLUMN `description_en` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci AFTER `description`;
ALTER TABLE `stats` ADD COLUMN `title_en` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `title`;
ALTER TABLE `users` ADD COLUMN `role` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'contributor' AFTER `email`;
ALTER TABLE `users` ADD COLUMN `is_active` tinyint(1) NOT NULL DEFAULT '1' AFTER `role`;
ALTER TABLE `users` ADD COLUMN `last_login_at` timestamp NULL DEFAULT NULL AFTER `remember_token`;
UPDATE `users` SET `role` = 'admin', `is_active` = 1;

-- 3. Contenus
INSERT IGNORE INTO `article_categories` (`id`, `name`, `name_en`, `slug`, `description`, `description_en`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('1', 'Actualités de recherche', NULL, 'recherche', NULL, NULL, '1', '1', '2026-12-12 23:29:08', '2026-12-12 23:29:08'),
('2', 'Nouvelles publications', NULL, 'publication', NULL, NULL, '2', '1', '2026-12-12 23:29:08', '2026-12-12 23:29:08'),
('3', 'Formations', NULL, 'formation', NULL, NULL, '3', '1', '2026-12-12 23:29:08', '2026-12-12 23:29:08'),
('4', 'Partenariats', NULL, 'partenariat', NULL, NULL, '4', '1', '2026-12-12 23:29:08', '2026-12-12 23:29:08'),
('5', 'Distinctions', NULL, 'distinction', NULL, NULL, '5', '1', '2026-12-12 23:29:08', '2026-12-12 23:29:08'),
('6', 'Conférences', NULL, 'conference', NULL, NULL, '6', '1', '2026-12-12 23:29:08', '2026-12-12 23:29:08'),
('7', 'Interviews', NULL, 'interview', NULL, NULL, '7', '1', '2026-12-12 23:29:09', '2026-12-12 23:29:09'),
('8', 'Communiqués', NULL, 'communique', NULL, NULL, '8', '1', '2026-12-12 23:29:09', '2026-12-12 23:29:09'),
('9', 'Vidéos', NULL, 'video', NULL, NULL, '9', '1', '2026-12-12 23:29:09', '2026-12-12 23:29:09'),
('10', 'Podcasts', NULL, 'podcast', NULL, NULL, '10', '1', '2026-12-12 23:29:09', '2026-12-12 23:29:09'),
('11', 'Photothèque', NULL, 'photo', NULL, NULL, '11', '1', '2026-12-12 23:29:09', '2026-12-12 23:29:09'),
('12', 'Interne', NULL, 'interne', NULL, NULL, '0', '0', '2026-12-12 23:29:09', '2026-12-12 23:29:09');

INSERT IGNORE INTO `document_types` (`id`, `slug`, `name`, `name_en`, `icon`, `section`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('1', 'rapport_annuel', 'Rapport annuel', NULL, 'ri-file-chart-line', 'rapports-annuels', '0', '1', '2026-12-13 01:34:18', '2026-12-13 01:34:18'),
('2', 'rapport_scientifique', 'Rapport scientifique', NULL, 'ri-flask-line', NULL, '1', '1', '2026-12-13 01:34:18', '2026-12-13 01:34:18'),
('3', 'guide', 'Guide', NULL, 'ri-book-open-line', 'documents', '2', '1', '2026-12-13 01:34:18', '2026-12-13 01:34:18'),
('4', 'policy_brief', 'Policy brief', NULL, 'ri-government-line', NULL, '3', '1', '2026-12-13 01:34:18', '2026-12-13 01:34:18'),
('5', 'working_paper', 'Working paper', NULL, 'ri-article-line', NULL, '4', '1', '2026-12-13 01:34:18', '2026-12-13 01:34:18'),
('6', 'support_formation', 'Support de formation', NULL, 'ri-slideshow-line', 'documents', '5', '1', '2026-12-13 01:34:18', '2026-12-13 01:34:18'),
('7', 'document_institutionnel', 'Document institutionnel', NULL, 'ri-bank-line', 'documents', '6', '1', '2026-12-13 01:34:18', '2026-12-13 01:34:18'),
('8', 'donnees', 'Données', NULL, 'ri-database-2-line', 'donnees', '7', '1', '2026-12-13 01:34:18', '2026-12-13 01:34:18'),
('9', 'indicateur', 'Indicateurs', NULL, 'ri-bar-chart-box-line', 'donnees', '8', '1', '2026-12-13 01:34:18', '2026-12-13 01:34:18'),
('10', 'carte', 'Cartographie', NULL, 'ri-map-2-line', 'donnees', '9', '1', '2026-12-13 01:34:18', '2026-12-13 01:34:18');

INSERT IGNORE INTO `entry_types` (`id`, `slug`, `name`, `name_en`, `icon`, `page`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('1', 'etudes', 'Étude', NULL, 'ri-file-search-line', 'etudes', '0', '1', '2026-12-13 02:26:41', '2026-12-13 02:26:41'),
('2', 'audits', 'Audit', NULL, 'ri-shield-check-line', 'audits', '1', '1', '2026-12-13 02:26:41', '2026-12-13 02:26:41'),
('3', 'evaluation', 'Évaluation', NULL, 'ri-bar-chart-box-line', 'evaluation', '2', '1', '2026-12-13 02:26:41', '2026-12-13 02:26:41'),
('4', 'appui-technique', 'Appui technique', NULL, 'ri-customer-service-2-line', 'appui-technique', '3', '1', '2026-12-13 02:26:41', '2026-12-13 02:26:41'),
('5', 'sauvegardes', 'Sauvegardes', NULL, 'ri-shield-star-line', 'sauvegardes', '4', '1', '2026-12-13 02:26:41', '2026-12-13 02:26:41'),
('6', 'dechets', 'Déchets', NULL, 'ri-recycle-line', 'dechets', '5', '1', '2026-12-13 02:26:41', '2026-12-13 02:26:41'),
('7', 'climat', 'Climat', NULL, 'ri-sun-cloudy-line', 'climat', '6', '1', '2026-12-13 02:26:41', '2026-12-13 02:26:41'),
('8', 'recherche-action', 'Recherche-action', NULL, 'ri-flask-line', 'recherche-action', '7', '1', '2026-12-13 02:26:41', '2026-12-13 02:26:41'),
('9', 'savoirs-endogenes', 'Savoir endogène', NULL, 'ri-seedling-line', 'savoirs-endogenes', '8', '1', '2026-12-13 02:26:41', '2026-12-13 02:26:41'),
('10', 'sensibilisation', 'Action de sensibilisation', NULL, 'ri-megaphone-line', 'sensibilisation', '9', '1', '2026-12-13 02:26:41', '2026-12-13 02:26:41'),
('11', 'politiques-publiques', 'Contribution aux politiques publiques', NULL, 'ri-government-line', 'politiques-publiques', '10', '1', '2026-12-13 02:26:41', '2026-12-13 02:26:41'),
('12', 'histoires-impact', 'Histoire d’impact', NULL, 'ri-chat-quote-line', 'histoires-impact', '11', '1', '2026-12-13 02:26:41', '2026-12-13 02:26:41');

INSERT IGNORE INTO `event_types` (`id`, `name`, `name_en`, `slug`, `description`, `description_en`, `icon`, `in_conferences`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('1', 'Congrès scientifique annuel', NULL, 'congres', NULL, NULL, 'ri-trophy-line', '0', '1', '1', '2026-12-13 01:01:00', '2026-12-13 01:01:00'),
('2', 'Journée scientifique interne', NULL, 'journee_scientifique', NULL, NULL, 'ri-microscope-line', '0', '2', '1', '2026-12-13 01:01:00', '2026-12-13 01:01:00'),
('3', 'Séminaire interdisciplinaire', NULL, 'seminaire', NULL, NULL, 'ri-presentation-line', '0', '3', '1', '2026-12-13 01:01:00', '2026-12-13 01:01:00'),
('4', 'Panel d’experts', NULL, 'panel', NULL, NULL, 'ri-group-line', '1', '4', '1', '2026-12-13 01:01:00', '2026-12-13 01:01:00'),
('5', 'Table ronde', NULL, 'table_ronde', NULL, NULL, 'ri-discuss-line', '1', '5', '1', '2026-12-13 01:01:00', '2026-12-13 01:01:00'),
('6', 'Webinaire', NULL, 'webinaire', NULL, NULL, 'ri-live-line', '0', '6', '1', '2026-12-13 01:01:00', '2026-12-13 01:01:00'),
('7', 'Conférence publique', NULL, 'conference_publique', NULL, NULL, 'ri-mic-line', '1', '7', '1', '2026-12-13 01:01:00', '2026-12-13 01:01:00');

INSERT IGNORE INTO `faq_categories` (`id`, `name`, `name_en`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('1', 'CREDS', NULL, '0', '1', '2026-12-13 01:46:57', '2026-12-13 01:46:57');

INSERT IGNORE INTO `media_types` (`id`, `slug`, `name`, `name_en`, `icon`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('1', 'communique', 'Communiqués', NULL, 'ri-megaphone-line', '0', '1', '2026-12-13 02:32:17', '2026-12-13 02:32:17'),
('2', 'interview', 'Interviews', NULL, 'ri-mic-line', '1', '1', '2026-12-13 02:32:17', '2026-12-13 02:32:17'),
('3', 'video', 'Vidéos', NULL, 'ri-movie-line', '2', '1', '2026-12-13 02:32:17', '2026-12-13 02:32:17'),
('4', 'podcast', 'Podcasts', NULL, 'ri-headphone-line', '3', '1', '2026-12-13 02:32:17', '2026-12-13 02:32:17'),
('5', 'presse', 'Revue de presse', NULL, 'ri-newspaper-line', '4', '1', '2026-12-13 02:32:17', '2026-12-13 02:32:17');

INSERT IGNORE INTO `opportunity_types` (`id`, `slug`, `name`, `name_en`, `icon`, `page`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('1', 'bourses', 'Bourse', NULL, 'ri-award-line', 'bourses', '0', '1', '2026-12-13 02:00:02', '2026-12-13 02:00:02'),
('2', 'stages', 'Stage', NULL, 'ri-user-star-line', 'stages', '1', '1', '2026-12-13 02:00:02', '2026-12-13 02:00:02'),
('3', 'fellowships', 'Fellowship', NULL, 'ri-medal-line', 'fellowships', '2', '1', '2026-12-13 02:00:02', '2026-12-13 02:00:02'),
('4', 'appels-projets', 'Appel à projets', NULL, 'ri-lightbulb-flash-line', 'appels-projets', '3', '1', '2026-12-13 02:00:02', '2026-12-13 02:00:02'),
('5', 'appels-communications', 'Appel à communications', NULL, 'ri-megaphone-line', 'appels-communications', '4', '1', '2026-12-13 02:00:02', '2026-12-13 02:00:02'),
('6', 'carrieres', 'Poste / recrutement', NULL, 'ri-briefcase-4-line', 'carrieres', '5', '1', '2026-12-13 02:00:02', '2026-12-13 02:00:02');

INSERT IGNORE INTO `partner_categories` (`id`, `name`, `name_en`, `slug`, `description`, `description_en`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('1', 'Universités', NULL, 'universites', NULL, NULL, '1', '1', '2026-12-13 00:52:29', '2026-12-13 00:52:29'),
('2', 'Centres de recherche', NULL, 'centres', NULL, NULL, '2', '1', '2026-12-13 00:52:29', '2026-12-13 00:52:29'),
('3', 'Institutions (ministères, collectivités territoriales)', NULL, 'institutions', NULL, NULL, '3', '1', '2026-12-13 00:52:29', '2026-12-13 00:52:29'),
('4', 'ONG', NULL, 'ong', NULL, NULL, '4', '1', '2026-12-13 00:52:29', '2026-12-13 00:52:29'),
('5', 'Bailleurs de fonds et organisations internationales', NULL, 'bailleurs', NULL, NULL, '5', '1', '2026-12-13 00:52:29', '2026-12-13 00:52:29'),
('6', 'Secteur privé', NULL, 'secteur-prive', NULL, NULL, '6', '1', '2026-12-13 00:52:29', '2026-12-13 00:52:29'),
('7', 'Réseaux scientifiques nationaux et internationaux', NULL, 'reseaux', NULL, NULL, '7', '1', '2026-12-13 00:52:29', '2026-12-13 00:52:29');

INSERT IGNORE INTO `partnership_types` (`id`, `name`, `name_en`, `slug`, `description`, `description_en`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('1', 'Recherche collaborative', NULL, 'recherche_collaborative', NULL, NULL, '1', '1', '2026-12-13 00:52:29', '2026-12-13 00:52:29'),
('2', 'Partenariat technique', NULL, 'technique', NULL, NULL, '2', '1', '2026-12-13 00:52:29', '2026-12-13 00:52:29'),
('3', 'Partenariat financier', NULL, 'financier', NULL, NULL, '3', '1', '2026-12-13 00:52:29', '2026-12-13 00:52:29'),
('4', 'Prestations d’expertise', NULL, 'expertise', NULL, NULL, '4', '1', '2026-12-13 00:52:29', '2026-12-13 00:52:29');

INSERT IGNORE INTO `programs` (`id`, `number`, `slug`, `title`, `title_en`, `summary`, `summary_en`, `problematic`, `problematic_en`, `leader`, `team`, `results`, `results_en`, `image`, `sort_order`, `is_published`, `created_at`, `updated_at`) VALUES
('1', '1', 'programme-1', 'Gouvernance environnementale et développement territorial', NULL, 'Analyser les politiques, institutions et pratiques de gestion de l’environnement et leurs effets sur le développement des territoires.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', '1', '2026-12-13 02:26:41', '2026-12-13 03:27:03'),
('2', '2', 'programme-2', 'Environnement urbain et gestion durable des déchets', NULL, 'Comprendre les filières de déchets à Kinshasa et proposer des modèles de gestion durables, inclusifs et adaptés au contexte urbain.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2', '1', '2026-12-13 02:26:41', '2026-12-13 03:27:03'),
('3', '3', 'programme-3', 'Pollution, santé environnementale et qualité de vie', NULL, 'Mesurer les pollutions et leurs effets sanitaires, et construire des indicateurs de santé environnementale.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '3', '1', '2026-12-13 02:26:41', '2026-12-13 03:27:04'),
('4', '4', 'programme-4', 'Participation citoyenne et cohésion sociale', NULL, 'Étudier les dynamiques communautaires et la participation des citoyens aux décisions environnementales.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '4', '1', '2026-12-13 02:26:41', '2026-12-13 03:27:04'),
('5', '5', 'programme-5', 'Gestion sociale des projets et sauvegardes environnementales', NULL, 'Accompagner les projets dans l’application des normes de sauvegarde environnementale et sociale.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '5', '1', '2026-12-13 02:26:41', '2026-12-13 03:27:04'),
('6', '6', 'programme-6', 'Changements climatiques et résilience urbaine', NULL, 'Évaluer la vulnérabilité des villes aux risques climatiques et renforcer leur capacité d’adaptation.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '6', '1', '2026-12-13 02:26:41', '2026-12-13 03:27:04'),
('7', '7', 'programme-7', 'Savoirs endogènes et innovation sociale', NULL, 'Documenter et valoriser les savoirs locaux comme leviers d’innovation et de durabilité.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '7', '1', '2026-12-13 02:26:41', '2026-12-13 03:27:04'),
('8', '8', 'programme-8', 'Éducation environnementale et changement comportemental', NULL, 'Concevoir et évaluer des dispositifs d’éducation favorisant des comportements respectueux de l’environnement.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '8', '1', '2026-12-13 02:26:41', '2026-12-13 03:27:04');

INSERT IGNORE INTO `publication_types` (`id`, `slug`, `name`, `name_en`, `icon`, `page`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('1', 'articles', 'Article scientifique', NULL, 'ri-article-line', 'articles', '0', '1', '2026-12-13 02:00:02', '2026-12-13 02:00:02'),
('2', 'ouvrages', 'Ouvrage', NULL, 'ri-book-2-line', 'ouvrages', '1', '1', '2026-12-13 02:00:02', '2026-12-13 02:00:02'),
('3', 'revue', 'Numéro de la revue', NULL, 'ri-newspaper-line', 'revue', '2', '1', '2026-12-13 02:00:02', '2026-12-13 02:00:02'),
('4', 'actes', 'Actes de congrès', NULL, 'ri-presentation-line', 'actes', '3', '1', '2026-12-13 02:00:02', '2026-12-13 02:00:02'),
('5', 'rapports', 'Rapport', NULL, 'ri-file-chart-line', 'rapports', '4', '1', '2026-12-13 02:00:02', '2026-12-13 02:00:02'),
('6', 'working-papers', 'Working paper', NULL, 'ri-draft-line', 'working-papers', '5', '1', '2026-12-13 02:00:02', '2026-12-13 02:00:02'),
('7', 'policy-briefs', 'Policy brief', NULL, 'ri-government-line', 'policy-briefs', '6', '1', '2026-12-13 02:00:02', '2026-12-13 02:00:02');

INSERT IGNORE INTO `static_pages` (`id`, `slug`, `title`, `content`, `created_at`, `updated_at`) VALUES
('1', 'presentation', 'Présentation', '{\"intro\": null, \"title\": null, \"values\": [], \"subtitle\": null, \"more_text\": null, \"band_title\": null, \"more_title\": null, \"vision_link\": null, \"vision_text\": null, \"band_eyebrow\": null, \"context_text\": null, \"mission_link\": null, \"mission_text\": null, \"values_title\": null, \"vision_label\": null, \"context_image\": null, \"context_title\": null, \"mission_label\": null, \"context_button\": null, \"download_label\": null, \"identity_badge\": null, \"identity_image\": \"pages/CuXshPNBJC1BlTkAriBVh7DE1Fm3jJsOFRuUBpbX.jpg\", \"values_eyebrow\": null, \"context_eyebrow\": null, \"breadcrumb_label\": null, \"governance_label\": null, \"identity_eyebrow\": null}', '2026-12-13 00:01:07', '2026-12-13 00:03:35'),
('2', 'vision', 'Vision', '[]', '2026-12-13 00:09:33', '2026-12-13 00:09:33'),
('3', 'mission', 'Mission', '[]', '2026-12-13 00:09:33', '2026-12-13 00:09:33'),
('4', 'historique', 'Historique', '[]', '2026-12-13 00:09:33', '2026-12-13 00:09:33'),
('5', 'equipe', 'Équipe', '[]', '2026-12-13 00:16:56', '2026-12-13 00:16:56'),
('6', 'gouvernance', 'Gouvernance', '[]', '2026-12-13 00:36:00', '2026-12-13 00:36:00'),
('7', 'ancrage-unikin', 'Ancrage UNIKIN', '[]', '2026-12-13 00:44:53', '2026-12-13 00:44:53'),
('8', 'universites', 'Universités', '[]', '2026-12-13 00:52:31', '2026-12-13 00:52:31'),
('9', 'centres', 'Centres', '[]', '2026-12-13 00:52:31', '2026-12-13 00:52:31'),
('10', 'institutions', 'Institutions', '[]', '2026-12-13 00:52:31', '2026-12-13 00:52:31'),
('11', 'ong', 'ONG', '[]', '2026-12-13 00:52:31', '2026-12-13 00:52:31'),
('12', 'bailleurs', 'Bailleurs', '[]', '2026-12-13 00:52:31', '2026-12-13 00:52:31'),
('13', 'secteur-prive', 'Secteur privé', '[]', '2026-12-13 00:52:31', '2026-12-13 00:52:31'),
('14', 'reseaux', 'Réseaux', '[]', '2026-12-13 00:52:31', '2026-12-13 00:52:31'),
('15', 'agenda', 'Agenda', '[]', '2026-12-13 01:01:02', '2026-12-13 01:01:02'),
('16', 'conferences', 'Conférences', '[]', '2026-12-13 01:01:02', '2026-12-13 01:01:02'),
('17', 'congres', 'Congrès', '[]', '2026-12-13 01:01:02', '2026-12-13 01:01:02'),
('18', 'medias', 'Médias', '[]', '2026-12-13 01:14:48', '2026-12-13 01:14:48'),
('19', 'galerie', 'Galerie', '[]', '2026-12-13 01:14:48', '2026-12-13 01:14:48'),
('20', 'bibliotheque', 'Bibliothèque', '[]', '2026-12-13 01:23:42', '2026-12-13 01:23:42'),
('21', 'documents', 'Documents', '[]', '2026-12-13 01:23:42', '2026-12-13 01:23:42'),
('22', 'rapports-annuels', 'Rapports annuels', '[]', '2026-12-13 01:23:42', '2026-12-13 01:23:42'),
('23', 'donnees', 'Données', '[]', '2026-12-13 01:23:42', '2026-12-13 01:23:42'),
('24', 'newsletter', 'Newsletter', '[]', '2026-12-13 01:23:42', '2026-12-13 01:23:42'),
('25', 'faq', 'FAQ', '[]', '2026-12-13 01:23:42', '2026-12-13 01:23:42'),
('26', 'articles', 'Articles', '[]', '2026-12-13 02:00:04', '2026-12-13 02:00:04'),
('27', 'ouvrages', 'Ouvrages', '[]', '2026-12-13 02:00:04', '2026-12-13 02:00:04'),
('28', 'revue', 'Revue', '[]', '2026-12-13 02:00:04', '2026-12-13 02:00:04'),
('29', 'actes', 'Actes', '[]', '2026-12-13 02:00:04', '2026-12-13 02:00:04'),
('30', 'rapports', 'Rapports', '[]', '2026-12-13 02:00:04', '2026-12-13 02:00:04'),
('31', 'working-papers', 'Working Papers', '[]', '2026-12-13 02:00:04', '2026-12-13 02:00:04'),
('32', 'policy-briefs', 'Policy Briefs', '[]', '2026-12-13 02:00:04', '2026-12-13 02:00:04'),
('33', 'bourses', 'Bourses', '[]', '2026-12-13 02:00:04', '2026-12-13 02:00:04'),
('34', 'stages', 'Stages', '[]', '2026-12-13 02:00:04', '2026-12-13 02:00:04'),
('35', 'fellowships', 'Fellowships', '[]', '2026-12-13 02:00:04', '2026-12-13 02:00:04'),
('36', 'appels-projets', 'Appels à projets', '[]', '2026-12-13 02:00:04', '2026-12-13 02:00:04'),
('37', 'appels-communications', 'Appels à communications', '[]', '2026-12-13 02:00:04', '2026-12-13 02:00:04'),
('38', 'carrieres', 'Carrières', '[]', '2026-12-13 02:00:04', '2026-12-13 02:00:04'),
('39', 'axes-recherche', 'Axes de recherche', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('40', 'equipes-recherche', 'Équipes de recherche', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('41', 'observatoires', 'Observatoires', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('42', 'programmes', '8 programmes', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('43', 'projets', 'Projets', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('44', 'chercheurs', 'Chercheurs', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('45', 'formations', 'Formations', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('46', 'certificats', 'Certificats', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('47', 'mentorat', 'Mentorat', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('48', 'ateliers', 'Ateliers', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('49', 'seminaires', 'Séminaires', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('50', 'ecoles-terrain', 'Écoles de terrain', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('51', 'webinaires', 'Webinaires', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('52', 'etudes', 'Études', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('53', 'audits', 'Audits', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('54', 'evaluation', 'Évaluation', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('55', 'appui-technique', 'Appui technique', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('56', 'sauvegardes', 'Sauvegardes', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('57', 'dechets', 'Déchets', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('58', 'climat', 'Climat', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('59', 'recherche-action', 'Recherche-action', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('60', 'savoirs-endogenes', 'Savoirs endogènes', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('61', 'sensibilisation', 'Sensibilisation', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('62', 'politiques-publiques', 'Politiques publiques', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('63', 'histoires-impact', 'Histoires d’impact', '[]', '2026-12-13 02:26:44', '2026-12-13 02:26:44'),
('64', 'accueil', 'Accueil', '[]', '2026-12-13 03:37:01', '2026-12-13 03:37:01'),
('65', 'mentions-legales', 'Mentions légales', '[]', '2026-12-13 03:37:01', '2026-12-13 03:37:01'),
('66', 'politique-confidentialite', 'Politique de confidentialité', '[]', '2026-12-13 03:37:01', '2026-12-13 03:37:01');

INSERT IGNORE INTO `team_groups` (`id`, `name`, `name_en`, `slug`, `description`, `description_en`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('1', 'Direction du CREDS', NULL, 'direction', 'Directeur du Centre, Directeur des programmes et Secrétariat permanent.', NULL, '1', '1', '2026-12-13 00:30:55', '2026-12-13 00:30:55'),
('2', 'Conseil scientifique', NULL, 'conseil_scientifique', 'Orientation, conseil et évaluation scientifique stratégique.', NULL, '2', '1', '2026-12-13 00:30:55', '2026-12-13 00:30:55'),
('3', 'Comité scientifique', NULL, 'comite_scientifique', 'Coordination et programmation scientifique.', NULL, '3', '1', '2026-12-13 00:30:55', '2026-12-13 00:30:55'),
('4', 'Chercheurs', NULL, 'chercheur', 'Profils scientifiques, domaines d’expertise et programmes.', NULL, '4', '1', '2026-12-13 00:30:55', '2026-12-13 00:30:55'),
('5', 'Personnel technique et administratif', NULL, 'personnel', 'Les fonctions support indispensables au fonctionnement du centre.', NULL, '5', '1', '2026-12-13 00:30:55', '2026-12-13 00:30:55');

INSERT IGNORE INTO `team_members` (`id`, `name`, `slug`, `group`, `role`, `role_en`, `grade`, `grade_en`, `institution`, `expertise`, `expertise_en`, `qualification`, `qualification_en`, `bio`, `bio_en`, `photo`, `email`, `phone`, `linkedin`, `facebook`, `twitter`, `orcid`, `google_scholar`, `researchgate`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('1', 'NDIWAYESU John Santos', 'ndiwayesu-john-santos', 'personnel', 'ATB1', NULL, 'Licence (Bac+5) en Informatique', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'team/xfmpXayQgolmKys0whYgFzCK0z0vIfFz49k1UPrI.jpg', 'christianbetoko@gmail.com', NULL, NULL, 'http://facebook.com', NULL, NULL, NULL, NULL, '1', '1', '2026-12-13 00:19:28', '2026-12-13 00:27:57'),
('2', 'MATAKOKO IBANZI Isaac-Oscar', 'matakoko-ibanzi-isaac-oscar', 'personnel', 'ATB1, Secrétaire de direction', NULL, 'Licence (Bac+5) en Science du travail', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2', '1', '2026-12-13 00:19:28', '2026-12-13 00:19:28');

INSERT IGNORE INTO `training_types` (`id`, `slug`, `name`, `name_en`, `icon`, `page`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('1', 'formations', 'Formation', NULL, 'ri-graduation-cap-line', 'formations', '0', '1', '2026-12-13 02:26:41', '2026-12-13 02:26:41'),
('2', 'certificats', 'Formation certifiante', NULL, 'ri-medal-2-line', 'certificats', '1', '1', '2026-12-13 02:26:41', '2026-12-13 02:26:41'),
('3', 'mentorat', 'Mentorat', NULL, 'ri-user-heart-line', 'mentorat', '2', '1', '2026-12-13 02:26:41', '2026-12-13 02:26:41'),
('4', 'ateliers', 'Atelier', NULL, 'ri-tools-line', 'ateliers', '3', '1', '2026-12-13 02:26:41', '2026-12-13 02:26:41'),
('5', 'seminaires', 'Séminaire', NULL, 'ri-presentation-line', 'seminaires', '4', '1', '2026-12-13 02:26:41', '2026-12-13 02:26:41'),
('6', 'ecoles-terrain', 'École de terrain', NULL, 'ri-map-pin-user-line', 'ecoles-terrain', '5', '1', '2026-12-13 02:26:41', '2026-12-13 02:26:41'),
('7', 'webinaires', 'Webinaire', NULL, 'ri-live-line', 'webinaires', '6', '1', '2026-12-13 02:26:41', '2026-12-13 02:26:41');

-- 4. Migrations enregistrées
INSERT INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_13_000000_create_articles_table', 8);
INSERT INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_13_100000_create_article_categories_table', 8);
INSERT INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_13_110000_create_article_comments_table', 8);
INSERT INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_13_120000_add_presentation_file_to_entreprises_table', 8);
INSERT INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_13_130000_create_static_pages_table', 8);
INSERT INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_13_140000_create_team_members_table', 8);
INSERT INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_13_150000_create_team_groups_table', 8);
INSERT INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_13_160000_create_partners_tables', 8);
INSERT INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_13_170000_create_events_tables', 8);
INSERT INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_13_180000_create_media_gallery_tables', 8);
INSERT INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_13_190000_create_resources_tables', 8);
INSERT INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_13_200000_create_document_types_table', 8);
INSERT INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_13_210000_create_faq_categories_table', 8);
INSERT INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_13_220000_create_publications_opportunities_tables', 8);
INSERT INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_13_230000_create_opportunity_applications_table', 8);
INSERT INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_14_100000_create_research_training_impact_tables', 8);
INSERT INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_15_100000_create_media_types_and_newsletter_campaigns', 8);
INSERT INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_16_100000_create_social_links_table', 8);
INSERT INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_17_100000_link_researchers_programs_publications', 8);
INSERT INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_17_110000_add_attachment_to_collaboration_requests', 8);
INSERT INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_17_120000_add_role_to_users_table', 8);
INSERT INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_17_130000_create_activity_logs_table', 8);
INSERT INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_17_140000_create_page_views_table', 8);
INSERT INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_18_100000_add_english_translation_columns', 8);

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;

