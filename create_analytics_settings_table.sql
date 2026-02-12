CREATE TABLE `analytics_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `measurement_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Google Analytics Measurement ID (G-XXXXXXXXXX)',
  `service_account_json` text COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Google Cloud Service Account JSON for backend widgets',
  `property_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Google Analytics Property ID for backend widgets',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
