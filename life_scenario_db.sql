-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2025 at 03:43 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `life_scenario_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `decisions`
--

CREATE TABLE `decisions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `decision_type` enum('education','health','finance','diet','lifestyle','other') NOT NULL DEFAULT 'other',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `time_horizon_weeks` int(11) NOT NULL DEFAULT 4
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `decisions`
--

INSERT INTO `decisions` (`id`, `user_id`, `title`, `description`, `decision_type`, `created_at`, `time_horizon_weeks`) VALUES
(1, 2, 'reduce weight', 'How to reduce my weight', 'health', '2025-12-15 23:27:37', 4),
(2, 2, 'daily food intake', 'how many eggs should i eat daily to loose weight', 'health', '2025-12-16 00:48:51', 4);

-- --------------------------------------------------------

--
-- Table structure for table `decision_ai_insights`
--

CREATE TABLE `decision_ai_insights` (
  `id` int(11) NOT NULL,
  `decision_id` int(11) NOT NULL,
  `proceed_insight` text NOT NULL,
  `dont_proceed_insight` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `decision_ai_insights`
--

INSERT INTO `decision_ai_insights` (`id`, `decision_id`, `proceed_insight`, `dont_proceed_insight`, `created_at`) VALUES
(4, 1, 'We couldn\'t generate AI insights right now. Use the metrics above as your main guide and check back later.', 'We couldn\'t generate AI insights right now. Use the metrics above as your main guide and check back later.', '2025-12-16 00:39:25'),
(5, 2, 'AI insights are not available because no Gemini API key is configured. You can still review the numeric trends above to understand how energy, budget, time and goal progress change week by week.', 'AI insights are not available because no Gemini API key is configured. You can still review the numeric trends above to understand how energy, budget, time and goal progress change week by week.', '2025-12-16 00:48:52');

-- --------------------------------------------------------

--
-- Table structure for table `decision_scenarios`
--

CREATE TABLE `decision_scenarios` (
  `id` int(11) NOT NULL,
  `decision_id` int(11) NOT NULL,
  `scenario_type` enum('yes','no','alternative') NOT NULL DEFAULT 'yes',
  `label` varchar(200) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `decision_scenarios`
--

INSERT INTO `decision_scenarios` (`id`, `decision_id`, `scenario_type`, `label`, `created_at`) VALUES
(11, 1, 'yes', 'If you proceed with this decision', '2025-12-16 00:39:23'),
(12, 1, 'no', 'If you don\'t proceed', '2025-12-16 00:39:23'),
(13, 2, 'yes', 'If you proceed with this decision', '2025-12-16 00:48:51'),
(14, 2, 'no', 'If you don\'t proceed', '2025-12-16 00:48:51');

-- --------------------------------------------------------

--
-- Table structure for table `scenario_impacts`
--

CREATE TABLE `scenario_impacts` (
  `id` int(11) NOT NULL,
  `scenario_id` int(11) NOT NULL,
  `week_number` int(11) NOT NULL,
  `energy_level` tinyint(4) NOT NULL,
  `budget_change` decimal(10,2) NOT NULL,
  `time_free_hours` decimal(10,2) NOT NULL,
  `goal_progress_score` tinyint(4) NOT NULL,
  `summary` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `scenario_impacts`
--

INSERT INTO `scenario_impacts` (`id`, `scenario_id`, `week_number`, `energy_level`, `budget_change`, `time_free_hours`, `goal_progress_score`, `summary`) VALUES
(41, 11, 1, 70, -12.00, 32.42, 43, 'Week 1: Energy at 70%. Free time about 32.416666666667h. Budget change -12. Goals advancing to 43%.'),
(42, 11, 2, 74, -10.00, 32.42, 48, 'Week 2: Energy at 74%. Free time about 32.416666666667h. Budget change -10. Goals advancing to 48%.'),
(43, 11, 3, 69, -9.00, 32.42, 55, 'Week 3: Energy at 69%. Free time about 32.416666666667h. Budget change -9. Goals advancing to 55%.'),
(44, 11, 4, 68, -11.00, 32.42, 58, 'Week 4: Energy at 68%. Free time about 32.416666666667h. Budget change -11. Goals advancing to 58%.'),
(45, 12, 1, 71, 0.00, 34.42, 41, 'Week 1: Energy at 71%. Free time about 34.416666666667h. Budget change 0. Goals advancing to 41%.'),
(46, 12, 2, 75, -1.00, 34.42, 42, 'Week 2: Energy at 75%. Free time about 34.416666666667h. Budget change -1. Goals advancing to 42%.'),
(47, 12, 3, 75, -2.00, 34.42, 42, 'Week 3: Energy at 75%. Free time about 34.416666666667h. Budget change -2. Goals advancing to 42%.'),
(48, 12, 4, 74, 0.00, 34.42, 43, 'Week 4: Energy at 74%. Free time about 34.416666666667h. Budget change 0. Goals advancing to 43%.'),
(49, 13, 1, 74, -10.00, 32.42, 47, 'Week 1: Energy at 74%. Free time about 32.416666666667h. Budget change -10. Goals advancing to 47%.'),
(50, 13, 2, 71, -12.00, 32.42, 48, 'Week 2: Energy at 71%. Free time about 32.416666666667h. Budget change -12. Goals advancing to 48%.'),
(51, 13, 3, 72, -8.00, 32.42, 53, 'Week 3: Energy at 72%. Free time about 32.416666666667h. Budget change -8. Goals advancing to 53%.'),
(52, 13, 4, 72, -8.00, 32.42, 63, 'Week 4: Energy at 72%. Free time about 32.416666666667h. Budget change -8. Goals advancing to 63%.'),
(53, 14, 1, 72, -1.00, 34.42, 43, 'Week 1: Energy at 72%. Free time about 34.416666666667h. Budget change -1. Goals advancing to 43%.'),
(54, 14, 2, 74, 0.00, 34.42, 40, 'Week 2: Energy at 74%. Free time about 34.416666666667h. Budget change 0. Goals advancing to 40%.'),
(55, 14, 3, 72, 1.00, 34.42, 46, 'Week 3: Energy at 72%. Free time about 34.416666666667h. Budget change 1. Goals advancing to 46%.'),
(56, 14, 4, 72, 1.00, 34.42, 45, 'Week 4: Energy at 72%. Free time about 34.416666666667h. Budget change 1. Goals advancing to 45%.');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(180) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `created_at`) VALUES
(1, 'Janli Maning', 'maningjanli@gmail.com', '$2y$10$d8v0lXKnYXV/tHbVZ2R/Le2MH.I9ULHKTyHiw0ek8MqK5vVwxBgwi', '2025-12-15 16:47:43'),
(2, 'Jhonn Lee', 'jhonnleemaning07@gmail.com', '$2y$10$qisVR2ZZVKSD2YZk4zICW.S1PU0BUAMgzDfArVZ5aNzzSQPW6rozm', '2025-12-15 23:17:32');

-- --------------------------------------------------------

--
-- Table structure for table `user_goals`
--

CREATE TABLE `user_goals` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `category` enum('career','health','finance','learning','lifestyle','other') NOT NULL DEFAULT 'other',
  `target_date` date DEFAULT NULL,
  `priority` tinyint(4) NOT NULL DEFAULT 3,
  `status` enum('active','paused','completed') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_goals`
--

INSERT INTO `user_goals` (`id`, `user_id`, `title`, `description`, `category`, `target_date`, `priority`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'Reduce weight', 'I want to reduce my weight', 'health', '2026-09-07', 5, 'active', '2025-12-15 23:24:54', '2025-12-15 23:24:54');

-- --------------------------------------------------------

--
-- Table structure for table `user_habits`
--

CREATE TABLE `user_habits` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `frequency` enum('daily','weekly','monthly') NOT NULL DEFAULT 'weekly',
  `avg_time_per_occurrence_minutes` int(11) NOT NULL DEFAULT 0,
  `avg_cost_per_occurrence` decimal(10,2) NOT NULL DEFAULT 0.00,
  `energy_impact` enum('boost','neutral','drain') NOT NULL DEFAULT 'neutral',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_habits`
--

INSERT INTO `user_habits` (`id`, `user_id`, `name`, `description`, `frequency`, `avg_time_per_occurrence_minutes`, `avg_cost_per_occurrence`, `energy_impact`, `created_at`, `updated_at`) VALUES
(1, 2, 'weight loss', 'Road to weight loss', 'daily', 5, 10.00, 'boost', '2025-12-15 23:43:20', '2025-12-15 23:43:20');

-- --------------------------------------------------------

--
-- Table structure for table `user_profiles`
--

CREATE TABLE `user_profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `age` int(11) DEFAULT NULL,
  `occupation` varchar(150) DEFAULT NULL,
  `typical_daily_hours_free` int(11) NOT NULL DEFAULT 0,
  `typical_monthly_budget_flex` decimal(10,2) NOT NULL DEFAULT 0.00,
  `preferred_energy_focus` enum('physical','mental','balanced') NOT NULL DEFAULT 'balanced',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_profiles`
--

INSERT INTO `user_profiles` (`id`, `user_id`, `age`, `occupation`, `typical_daily_hours_free`, `typical_monthly_budget_flex`, `preferred_energy_focus`, `created_at`, `updated_at`) VALUES
(1, 2, 21, 'Student', 5, 4000.00, 'physical', '2025-12-15 23:23:01', '2025-12-15 23:29:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `decisions`
--
ALTER TABLE `decisions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_decisions_user` (`user_id`);

--
-- Indexes for table `decision_ai_insights`
--
ALTER TABLE `decision_ai_insights`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_aiinsights_decision` (`decision_id`);

--
-- Indexes for table `decision_scenarios`
--
ALTER TABLE `decision_scenarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_scenarios_decision` (`decision_id`);

--
-- Indexes for table `scenario_impacts`
--
ALTER TABLE `scenario_impacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_impacts_scenario` (`scenario_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_goals`
--
ALTER TABLE `user_goals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_goals_user` (`user_id`);

--
-- Indexes for table `user_habits`
--
ALTER TABLE `user_habits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_habits_user` (`user_id`);

--
-- Indexes for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_profiles_user` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `decisions`
--
ALTER TABLE `decisions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `decision_ai_insights`
--
ALTER TABLE `decision_ai_insights`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `decision_scenarios`
--
ALTER TABLE `decision_scenarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `scenario_impacts`
--
ALTER TABLE `scenario_impacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_goals`
--
ALTER TABLE `user_goals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_habits`
--
ALTER TABLE `user_habits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_profiles`
--
ALTER TABLE `user_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `decisions`
--
ALTER TABLE `decisions`
  ADD CONSTRAINT `fk_decisions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `decision_ai_insights`
--
ALTER TABLE `decision_ai_insights`
  ADD CONSTRAINT `fk_aiinsights_decision` FOREIGN KEY (`decision_id`) REFERENCES `decisions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `decision_scenarios`
--
ALTER TABLE `decision_scenarios`
  ADD CONSTRAINT `fk_scenarios_decision` FOREIGN KEY (`decision_id`) REFERENCES `decisions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `scenario_impacts`
--
ALTER TABLE `scenario_impacts`
  ADD CONSTRAINT `fk_impacts_scenario` FOREIGN KEY (`scenario_id`) REFERENCES `decision_scenarios` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_goals`
--
ALTER TABLE `user_goals`
  ADD CONSTRAINT `fk_goals_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_habits`
--
ALTER TABLE `user_habits`
  ADD CONSTRAINT `fk_habits_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD CONSTRAINT `fk_profiles_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
