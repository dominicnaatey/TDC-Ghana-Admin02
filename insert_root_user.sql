-- 1. Create super_admin role if it doesn't exist
INSERT INTO `roles` (`name`, `guard_name`, `created_at`, `updated_at`)
SELECT 'super_admin', 'web', NOW(), NOW()
WHERE NOT EXISTS (SELECT 1 FROM `roles` WHERE `name` = 'super_admin');

-- 2. Create root user if it doesn't exist
INSERT INTO `users` (`name`, `username`, `email`, `password`, `email_verified_at`, `created_at`, `updated_at`)
SELECT 'Root Admin', 'root', 'root@tdc.gh', '$2y$12$bUaiDOO1q3.vEEzk7nnF7OBtAxa4Tir1wKH9ePrEyMz48o1q4iodS', NOW(), NOW(), NOW()
WHERE NOT EXISTS (SELECT 1 FROM `users` WHERE `email` = 'root@tdc.gh');

-- 3. Assign super_admin role to root user
INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`)
SELECT 
    (SELECT `id` FROM `roles` WHERE `name` = 'super_admin' LIMIT 1),
    'App\\Models\\User',
    (SELECT `id` FROM `users` WHERE `email` = 'root@tdc.gh' LIMIT 1)
WHERE NOT EXISTS (
    SELECT 1 FROM `model_has_roles` 
    WHERE `role_id` = (SELECT `id` FROM `roles` WHERE `name` = 'super_admin' LIMIT 1)
    AND `model_type` = 'App\\Models\\User'
    AND `model_id` = (SELECT `id` FROM `users` WHERE `email` = 'root@tdc.gh' LIMIT 1)
);
