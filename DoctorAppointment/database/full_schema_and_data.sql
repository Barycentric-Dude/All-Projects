-- =============================================================
-- MindScape Counselling Centre - Full Database Schema & Seed Data
-- =============================================================
-- Default password for admin/superuser: Admin@123
-- (bcrypt hash generated for that password)

CREATE DATABASE IF NOT EXISTS DrAppointment
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_0900_ai_ci;

USE DrAppointment;

-- =============================================================
-- USERS
-- =============================================================
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_type` enum('admin','superuser','visitor','guest') DEFAULT 'visitor',
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- =============================================================
-- CLINIC SETTINGS
-- =============================================================
CREATE TABLE IF NOT EXISTS `clinic_settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- =============================================================
-- OTP VERIFICATION
-- =============================================================
CREATE TABLE IF NOT EXISTS `otp_verification` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `otp_code` varchar(6) NOT NULL,
  `expires_at` datetime NOT NULL,
  `is_used` tinyint(1) DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- =============================================================
-- BLOG CATEGORIES (also serves as front-page service categories)
-- =============================================================
CREATE TABLE IF NOT EXISTS `blog_categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `description` text,
  `image` varchar(500) DEFAULT NULL,
  `sort_order` int DEFAULT '0',
  `show_on_front` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- =============================================================
-- BLOG POSTS
-- =============================================================
CREATE TABLE IF NOT EXISTS `blog_posts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `category_id` int DEFAULT NULL,
  `image1` varchar(255) DEFAULT NULL,
  `image2` varchar(255) DEFAULT NULL,
  `image3` varchar(255) DEFAULT NULL,
  `video` varchar(255) DEFAULT NULL,
  `author_id` int NOT NULL,
  `is_published` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_category` (`category_id`),
  KEY `idx_published` (`is_published`),
  KEY `idx_created` (`created_at`),
  KEY `author_id` (`author_id`),
  CONSTRAINT `blog_posts_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `blog_categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `blog_posts_ibfk_2` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- =============================================================
-- APPOINTMENTS
-- =============================================================
CREATE TABLE IF NOT EXISTS `appointments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `visitor_id` int NOT NULL,
  `booked_by` int DEFAULT NULL,
  `booking_type` enum('visitor','vip','auto') DEFAULT 'visitor',
  `appointment_date` date NOT NULL,
  `time_slot` time NOT NULL,
  `status` enum('scheduled','completed','cancelled') DEFAULT 'scheduled',
  `notes` text,
  `psychological_analysis` text,
  `prescription` text,
  `next_appointment_date` date DEFAULT NULL,
  `next_time_slot` time DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `treatment_category_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `visitor_id` (`visitor_id`),
  KEY `booked_by` (`booked_by`),
  CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`visitor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`booked_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- =============================================================
-- TREATMENT CATEGORIES
-- =============================================================
CREATE TABLE IF NOT EXISTS `treatment_categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `description` text,
  `icon` varchar(50) DEFAULT 'fa-stethoscope',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- =============================================================
-- TREATMENT PROTOCOLS
-- =============================================================
CREATE TABLE IF NOT EXISTS `treatment_protocols` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category_id` int NOT NULL,
  `step_number` int NOT NULL,
  `step_name` varchar(200) NOT NULL,
  `description` text,
  `amount` decimal(10,2) DEFAULT '0.00',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `treatment_protocols_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `treatment_categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- =============================================================
-- PATIENT TREATMENTS
-- =============================================================
CREATE TABLE IF NOT EXISTS `patient_treatments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `patient_id` int NOT NULL,
  `category_id` int NOT NULL,
  `appointment_id` int DEFAULT NULL,
  `diagnosis_notes` text,
  `status` enum('active','completed','cancelled') DEFAULT 'active',
  `total_amount` decimal(10,2) DEFAULT '0.00',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `patient_id` (`patient_id`),
  KEY `category_id` (`category_id`),
  KEY `appointment_id` (`appointment_id`),
  CONSTRAINT `patient_treatments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `patient_treatments_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `treatment_categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `patient_treatments_ibfk_3` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- =============================================================
-- PATIENT TREATMENT STEPS
-- =============================================================
CREATE TABLE IF NOT EXISTS `patient_treatment_steps` (
  `id` int NOT NULL AUTO_INCREMENT,
  `patient_treatment_id` int NOT NULL,
  `protocol_id` int NOT NULL,
  `status` enum('pending','completed','skipped') DEFAULT 'pending',
  `paid_amount` decimal(10,2) DEFAULT '0.00',
  `completed_at` datetime DEFAULT NULL,
  `notes` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `patient_treatment_id` (`patient_treatment_id`),
  KEY `protocol_id` (`protocol_id`),
  CONSTRAINT `patient_treatment_steps_ibfk_1` FOREIGN KEY (`patient_treatment_id`) REFERENCES `patient_treatments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `patient_treatment_steps_ibfk_2` FOREIGN KEY (`protocol_id`) REFERENCES `treatment_protocols` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- =============================================================
-- SERVICE ITEMS (front-page tiles)
-- =============================================================
CREATE TABLE IF NOT EXISTS `service_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category` varchar(255) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `content` text,
  `image` varchar(500) DEFAULT NULL,
  `sort_order` int DEFAULT '0',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `category_id` int DEFAULT NULL,
  `layout` varchar(50) DEFAULT 'vertical',
  `image2` varchar(500) DEFAULT NULL,
  `image3` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- =============================================================
-- SEED DATA: USERS
-- Default password for admin/superuser: Admin@123
-- =============================================================
INSERT INTO `users` (`id`, `user_type`, `full_name`, `email`, `phone`, `password`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'admin',    'Dr. Uday Karve',    'udaykarve@gmail.com',    '+91XXXXXXXXXX', '$2y$12$93q9/FOwmy1X/aXNUItOxuUWejurgydJTyD0s3uww6si3SvKc92JO', 1, '2026-04-27 20:18:48', '2026-04-27 20:18:48'),
(2, 'superuser', 'Admin Staff',       'karveUdayRavindra@gmail.com', '+91XXXXXXXXXX', '$2y$12$93q9/FOwmy1X/aXNUItOxuUWejurgydJTyD0s3uww6si3SvKc92JO', 1, '2026-04-27 20:18:48', '2026-04-27 20:18:48'),
(4, 'visitor',   'Smita',             'smitak355@gmail.com',   '7972574237',    '$2y$12$.BtfnyyFPBgfy4.YFtTzfeYomMiv/Mt4wSQ67uiTNSaoMN1C1XX7a', 1, '2026-04-28 00:34:57', '2026-05-09 11:18:44'),
(5, 'visitor',   'Gopal',             'Gopal@gmail.com',       '88889999',      '$2y$12$NSzZ9JsvAKUfENMvOCrDSe6SjLRsLswAuK0w1smVO81RqPSqLv4fC', 1, '2026-05-17 01:04:20', '2026-05-17 01:05:17');

-- =============================================================
-- SEED DATA: CLINIC SETTINGS
-- =============================================================
INSERT INTO `clinic_settings` (`setting_key`, `setting_value`) VALUES
('clinic_name',       'MindScape Counceling Centre'),
('clinic_email',      'udaykarve@gmail.com'),
('clinic_phone',      ''),
('clinic_address',    ''),
('facebook',          ''),
('instagram',         ''),
('twitter',           ''),
('youtube',           ''),
('whatsapp_number',   '7972574237'),
('whatsapp_notify',   '1');

-- =============================================================
-- SEED DATA: BLOG CATEGORIES (including front-page service cats)
-- =============================================================
INSERT INTO `blog_categories` (`id`, `name`, `description`, `sort_order`, `show_on_front`) VALUES
-- Blog-only categories (show_on_front = 0)
(1,  'Counselling',                             NULL, 99, 0),
(2,  'Anxiety & Stress Management',             NULL, 99, 0),
(3,  'Depression & Mood Disorders',             NULL, 99, 0),
(4,  'Child & Adolescent Mental Health',        NULL, 99, 0),
(5,  'Relationship & Family Counseling',        NULL, 99, 0),
(6,  'Addiction & Substance Abuse Recovery',    NULL, 99, 0),
(7,  'Sleep Disorders & Insomnia',              NULL, 99, 0),
(8,  'Trauma & Emotional Healing',              NULL, 99, 0),
(9,  'Anger Management & Emotional Control',    NULL, 99, 0),
(10, 'Personality & Behavioral Disorders',      NULL, 99, 0),
(11, 'Women''s Mental Health',                  NULL, 99, 0),
(12, 'Senior Citizen Mental Wellness',          NULL, 99, 0),
(13, 'Workplace Mental Health',                 NULL, 99, 0),
(14, 'Self-Confidence & Personal Growth',       NULL, 99, 0),
(15, 'Mindfulness, Meditation & Healing',       NULL, 99, 0),
(16, 'Psychiatric Treatments & Therapies',      NULL, 99, 0),
(17, 'Mental Health Awareness',                 NULL, 99, 0),
(18, 'Suicide Prevention & Crisis Support',     NULL, 99, 0),
(19, 'Student Mental Health',                   NULL, 99, 0),
(20, 'OCD & Repetitive Thought Disorders',      NULL, 99, 0),
(21, 'Positive Living & Inspirational Stories', NULL, 99, 0),
(22, 'Cognitive Behavioral Therapy (CBT)',      NULL, 99, 0),
(23, 'Psychotherapy & Counseling',              NULL, 99, 0),
(24, 'Emotional Wellness & Self-Care',          NULL, 99, 0),
(25, 'Panic Attacks & Fear Management',         NULL, 99, 0),
(26, 'Social Anxiety & Communication Issues',   NULL, 99, 0),
(27, 'Parenting & Child Behavior Guidance',     NULL, 99, 0),
(28, 'Grief & Loss Counseling',                 NULL, 99, 0),
(29, 'Digital Addiction & Screen Dependency',   NULL, 99, 0),
(30, 'Marriage & Couple Therapy',               NULL, 99, 0),
(31, 'Meditation & Relaxation Techniques',      NULL, 99, 0),
(32, 'Emotional Intelligence Development',      NULL, 99, 0),
(33, 'Life Coaching & Motivation',              NULL, 99, 0),
(34, 'Behavioral Therapy',                      NULL, 99, 0),
(35, 'Group Therapy & Support Sessions',        NULL, 99, 0),
(36, 'Mental Health Tips & Awareness Blogs',    NULL, 99, 0),
-- Front-page service categories (show_on_front = 1)
(37, 'Consultation & Assessment',    'Initial evaluations, assessments, and diagnostic services.', 1, 1),
(38, 'Therapy & Counseling',         'Professional therapy and counseling for emotional well-being.', 1, 1),
(39, 'Mood & Anxiety Disorders',     'Treatment for mood-related and anxiety conditions.', 2, 1),
(40, 'Child & Adolescent Services',  'Specialized care for children, teens, and families.', 3, 1),
(41, 'Trauma & Stress',             'Support for trauma recovery and stress management.', 4, 1),
(42, 'Sleep & Emotional Wellness',  'Better sleep, mindfulness, and emotional balance.', 5, 1),
(43, 'Specialized Care',            'Anger management, social anxiety, senior care, and more.', 6, 1),
-- Custom user-created category
(51, 'All New Category',            'New One', 0, 1);

-- =============================================================
-- SEED DATA: BLOG POSTS
-- =============================================================
INSERT INTO `blog_posts` (`id`, `title`, `content`, `category_id`, `author_id`, `is_published`, `created_at`, `updated_at`) VALUES
(1, 'Just a Few Words Can Change Your Life — Just Have a Word',
    'A few words of encouragement, when shared at the right time, can change someone''s entire perspective. At MindScape Counselling Centre, we believe in the power of conversation and the healing it brings. Whether you are struggling with anxiety, depression, or simply need someone to listen, reaching out is the first step toward a healthier mind.\n\nHave a word with us today.',
    1, 1, 1, '2026-05-09 11:14:49', '2026-05-09 11:14:49');

-- =============================================================
-- SEED DATA: APPOINTMENTS
-- =============================================================
INSERT INTO `appointments` (`id`, `visitor_id`, `booked_by`, `booking_type`, `appointment_date`, `time_slot`, `status`, `notes`, `psychological_analysis`, `prescription`, `next_appointment_date`, `next_time_slot`, `created_at`, `updated_at`, `treatment_category_id`) VALUES
(1, 1, 1, 'visitor', '2026-04-27', '10:30:00', 'scheduled', 'Sample Session Note',
    'Stable Thoughts, Stress ful Lifestyle\n\n--- Important Info ---\nNot Family History',
    'No Need', '2026-04-29', '15:00:00', '2026-04-27 20:29:48', '2026-04-27 21:32:36', NULL),
(2, 1, 1, 'auto',   '2026-04-29', '15:00:00', 'scheduled', NULL, NULL, NULL, NULL, NULL, '2026-04-27 21:32:36', '2026-04-27 21:32:36', NULL),
(3, 4, 4, 'visitor', '2026-05-11', '10:00:00', 'scheduled', '22',
    '22\n\n--- Important Info ---\n22\n\n--- Important Info ---\n22\n\n--- Important Info ---\n22',
    'tesk rest', NULL, NULL, '2026-05-09 02:25:07', '2026-05-14 00:36:38', 1),
(4, 4, 4, 'visitor', '2026-05-11', '16:00:00', 'scheduled', 'session note 111',
    'Normal but some ctressful lifestyle\n\n--- Important Info ---\nNo family history ',
    'Good sleep, Yoga, Listen happy songs.', NULL, NULL, '2026-05-09 11:22:25', '2026-05-09 11:32:52', NULL),
(5, 4, 4, 'visitor', '2026-05-27', '10:00:00', 'scheduled', NULL, NULL, NULL, NULL, NULL, '2026-05-09 18:55:35', '2026-05-09 18:55:35', NULL),
(6, 5, 5, 'visitor', '2026-05-16', '09:30:00', 'scheduled', 'test',
    'test1\n\n--- Important Info ---\ntest2',
    'test3', NULL, NULL, '2026-05-17 01:06:24', '2026-05-17 01:09:54', 2),
(7, 5, 5, 'visitor', '2026-05-19', '16:00:00', 'scheduled', NULL, NULL, NULL, NULL, NULL, '2026-05-17 10:47:34', '2026-05-17 10:47:34', NULL);

-- =============================================================
-- SEED DATA: TREATMENT CATEGORIES
-- =============================================================
INSERT INTO `treatment_categories` (`id`, `name`, `description`, `icon`, `is_active`) VALUES
(1, 'Physiotherapy Counceling', 'test', 'fa-stethoscope', 1),
(2, 'Addiction Counceling',     'Counceling sessions for Addiction', 'fa-stethoscope', 1);

-- =============================================================
-- SEED DATA: TREATMENT PROTOCOLS (steps for each category)
-- =============================================================
INSERT INTO `treatment_protocols` (`id`, `category_id`, `step_number`, `step_name`, `description`, `amount`) VALUES
-- Physiotherapy Counceling (category 1): 4 steps
(1, 1, 1, 'Initial assessment', '',           500.00),
(2, 1, 2, 'Seating 1',          '',           200.00),
(3, 1, 3, 'Seating 2',          '',           200.00),
(4, 1, 4, 'Seating 3',          '',           200.00),
-- Addiction Counceling (category 2): 4 steps
(5, 2, 1, '1st Seating',   'Understanding Background',  100.00),
(6, 2, 2, '2nd Seating',   'Understanding Situation',   200.00),
(7, 2, 3, '3rd Seating',   'Cause analysis',            500.00),
(8, 2, 4, '4th Seating',   'Hand of Support - Mentoring', 500.00);

-- =============================================================
-- SEED DATA: PATIENT TREATMENTS
-- =============================================================
INSERT INTO `patient_treatments` (`id`, `patient_id`, `category_id`, `appointment_id`, `diagnosis_notes`, `status`, `total_amount`) VALUES
(1, 4, 1, 3, 'tesk rest', 'active', 0.00),
(2, 5, 2, 6, 'test3',     'active', 0.00);

-- =============================================================
-- SEED DATA: PATIENT TREATMENT STEPS
-- =============================================================
INSERT INTO `patient_treatment_steps` (`id`, `patient_treatment_id`, `protocol_id`, `status`, `paid_amount`, `completed_at`, `notes`) VALUES
-- Smita -> Physiotherapy Counceling: steps 1-2 completed, 3-4 pending
(1, 1, 1, 'completed', 500.00, '2026-05-14 00:37:50', ''),
(2, 1, 2, 'completed', 200.00, '2026-05-14 00:37:53', ''),
(3, 1, 3, 'pending',    0.00, NULL, NULL),
(4, 1, 4, 'pending',    0.00, NULL, NULL),
-- Gopal -> Addiction Counceling: all pending
(5, 2, 5, 'pending',    0.00, NULL, NULL),
(6, 2, 6, 'pending',    0.00, NULL, NULL),
(7, 2, 7, 'pending',    0.00, NULL, NULL),
(8, 2, 8, 'pending',    0.00, NULL, NULL);

-- =============================================================
-- SEED DATA: SERVICE ITEMS (front-page tiles)
-- =============================================================
INSERT INTO `service_items` (`id`, `category_id`, `title`, `content`, `image`, `sort_order`, `layout`, `is_active`) VALUES
-- Consultation & Assessment (category 37)
(25, 37, 'Psychiatric Consultation',
    'Comprehensive psychiatric evaluation and personalized treatment planning for emotional, behavioral, and psychological concerns.',
    'uploads/services/svc_1778956882_a5cd66bb.png', 0, 'card', 1),
(26, 37, 'Mental Health Assessment',
    'Professional assessment to understand emotional health, behavioral patterns, stress levels, and psychological well-being.',
    'uploads/services/svc_1778957031_8b9a6073.png', 1, 'vertical', 1),
(27, 37, 'Psychological Testing & Evaluation',
    'Professional psychological assessments for emotional, behavioral, cognitive, and personality-related concerns.',
    'uploads/services/svc_1778958121_06e567da.png', 2, 'vertical', 1),
(28, 37, 'Medication Management',
    'Safe psychiatric medication evaluation, monitoring, and treatment planning for improved mental health outcomes.',
    NULL, 3, 'vertical', 1),

-- Therapy & Counseling (category 38)
(29, 38, 'Psychotherapy Sessions',
    'Professional talk therapy sessions aimed at emotional healing, self-awareness, and long-term mental wellness.',
    'uploads/services/svc_1779015463_c2bbed7d.jpg', 0, 'grid', 1),
(30, 38, 'Cognitive Behavioral Therapy (CBT)',
    'Structured therapy focused on identifying negative thinking patterns and developing healthier thought processes.',
    'uploads/services/svc_1779015475_4863f490.jpg', 1, 'grid', 1),
(31, 38, 'Individual Counseling',
    'Private one-on-one counseling sessions tailored to personal emotional concerns and psychological well-being.',
    NULL, 2, 'grid', 1),
(32, 38, 'Online Counseling & Telepsychiatry',
    'Secure and confidential online consultations and therapy sessions from the comfort of your home.',
    NULL, 3, 'grid', 1),

-- Mood & Anxiety Disorders (category 39)
(33, 39, 'Anxiety Disorder Treatment',
    'Specialized support for anxiety, panic attacks, excessive worrying, nervousness, and fear-related disorders.',
    NULL, 0, 'vertical', 1),
(34, 39, 'Depression Treatment',
    'Compassionate care for individuals experiencing sadness, hopelessness, emotional exhaustion, and mood disturbances.',
    NULL, 1, 'vertical', 1),
(35, 39, 'OCD Treatment',
    'Professional care for obsessive thoughts, repetitive behaviors, compulsive habits, and anxiety-driven routines.',
    NULL, 2, 'vertical', 1),
(36, 39, 'Bipolar Disorder Management',
    'Long-term psychiatric care and emotional support for managing mood fluctuations and maintaining emotional stability.',
    NULL, 3, 'vertical', 1),

-- Child & Adolescent Services (category 40)
(37, 40, 'Child Psychiatry Services',
    'Specialized psychiatric care for children experiencing emotional, behavioral, learning, or developmental concerns.',
    NULL, 0, 'vertical', 1),
(38, 40, 'Teen Counseling & Adolescent Therapy',
    'Supportive counseling for teenagers facing academic pressure, emotional confusion, social anxiety, and self-esteem issues.',
    NULL, 1, 'vertical', 1),
(39, 40, 'Parenting Guidance Counseling',
    'Helping parents better understand children\'s emotional needs, behavioral patterns, and healthy parenting approaches.',
    NULL, 2, 'vertical', 1),

-- Trauma & Stress (category 41)
(40, 41, 'Trauma & PTSD Therapy',
    'Therapeutic support for emotional trauma, painful memories, abuse recovery, grief, and post-traumatic stress.',
    NULL, 0, 'vertical', 1),
(41, 41, 'Stress Management Counseling',
    'Guidance and therapy to help manage work stress, personal pressure, emotional overload, and daily life challenges.',
    NULL, 1, 'vertical', 1),
(42, 41, 'Grief & Loss Counseling',
    'Compassionate emotional support for individuals coping with loss, bereavement, heartbreak, and emotional pain.',
    NULL, 2, 'vertical', 1),

-- Sleep & Emotional Wellness (category 42)
(43, 42, 'Sleep Disorder Treatment',
    'Comprehensive evaluation and treatment for insomnia, disturbed sleep, sleep anxiety, and irregular sleep patterns.',
    NULL, 0, 'vertical', 1),
(44, 42, 'Mindfulness & Relaxation Therapy',
    'Guided techniques to reduce stress, improve emotional calmness, and promote mental clarity.',
    NULL, 1, 'vertical', 1),
(45, 42, 'Emotional Wellness Counseling',
    'Helping individuals achieve emotional balance, positivity, confidence, and healthier coping mechanisms.',
    NULL, 2, 'vertical', 1),

-- Specialized Care (category 43)
(46, 43, 'Anger Management Therapy',
    'Professional counseling to improve emotional control, reduce aggression, and develop healthier communication skills.',
    NULL, 0, 'vertical', 1),
(47, 43, 'Social Anxiety Treatment',
    'Supportive therapy to improve confidence, communication skills, and comfort in social situations.',
    NULL, 1, 'vertical', 1),
(48, 43, 'Senior Citizen Mental Health Care',
    'Compassionate support for elderly individuals facing loneliness, memory concerns, emotional stress, or age-related challenges.',
    NULL, 2, 'vertical', 1),

-- All New Category (category 51) - custom user-added
(49, 51, 'New Test',
    'A Content Management System (CMS) is software that helps you create, manage, edit, and publish digital content—usually for websites—without needing advanced technical skills like coding.',
    'uploads/services/svc_1778958661_8bea750f.png', 0, 'vertical', 1),
(50, 51, 'All new for test 2 column',
    'A Content Management System (CMS) is software that helps you create, manage, edit, and publish digital content—usually for websites—without needing advanced technical skills like coding.',
    'uploads/services/svc_1779015701_daff2b57.jpg', 0, 'vertical', 1);

-- =============================================================
-- Reset AUTO_INCREMENT counters
-- =============================================================
ALTER TABLE `users`                    AUTO_INCREMENT = 6;
ALTER TABLE `appointments`             AUTO_INCREMENT = 8;
ALTER TABLE `blog_categories`          AUTO_INCREMENT = 52;
ALTER TABLE `blog_posts`               AUTO_INCREMENT = 2;
ALTER TABLE `clinic_settings`          AUTO_INCREMENT = 45;
ALTER TABLE `otp_verification`         AUTO_INCREMENT = 7;
ALTER TABLE `patient_treatment_steps`  AUTO_INCREMENT = 9;
ALTER TABLE `patient_treatments`       AUTO_INCREMENT = 3;
ALTER TABLE `service_items`            AUTO_INCREMENT = 51;
ALTER TABLE `treatment_categories`     AUTO_INCREMENT = 3;
ALTER TABLE `treatment_protocols`      AUTO_INCREMENT = 9;
