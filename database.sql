CREATE DATABASE IF NOT EXISTS life_scenario_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE life_scenario_db;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(180) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE user_profiles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  age INT NULL,
  occupation VARCHAR(150) NULL,
  typical_daily_hours_free INT NOT NULL DEFAULT 0,
  typical_monthly_budget_flex DECIMAL(10,2) NOT NULL DEFAULT 0,
  preferred_energy_focus ENUM('physical','mental','balanced') NOT NULL DEFAULT 'balanced',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_profiles_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE user_goals (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(200) NOT NULL,
  description TEXT,
  category ENUM('career','health','finance','learning','lifestyle','other') NOT NULL DEFAULT 'other',
  target_date DATE NULL,
  priority TINYINT NOT NULL DEFAULT 3,
  status ENUM('active','paused','completed') NOT NULL DEFAULT 'active',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_goals_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE user_habits (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  name VARCHAR(200) NOT NULL,
  description TEXT,
  frequency ENUM('daily','weekly','monthly') NOT NULL DEFAULT 'weekly',
  avg_time_per_occurrence_minutes INT NOT NULL DEFAULT 0,
  avg_cost_per_occurrence DECIMAL(10,2) NOT NULL DEFAULT 0,
  energy_impact ENUM('boost','neutral','drain') NOT NULL DEFAULT 'neutral',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_habits_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE decisions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(200) NOT NULL,
  description TEXT NOT NULL,
  decision_type ENUM('education','health','finance','diet','lifestyle','other') NOT NULL DEFAULT 'other',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  time_horizon_weeks INT NOT NULL DEFAULT 4,
  CONSTRAINT fk_decisions_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE decision_scenarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  decision_id INT NOT NULL,
  scenario_type ENUM('yes','no','alternative') NOT NULL DEFAULT 'yes',
  label VARCHAR(200) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_scenarios_decision FOREIGN KEY (decision_id) REFERENCES decisions(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE scenario_impacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  scenario_id INT NOT NULL,
  week_number INT NOT NULL,
  energy_level TINYINT NOT NULL,
  budget_change DECIMAL(10,2) NOT NULL,
  time_free_hours DECIMAL(10,2) NOT NULL,
  goal_progress_score TINYINT NOT NULL,
  summary TEXT,
  CONSTRAINT fk_impacts_scenario FOREIGN KEY (scenario_id) REFERENCES decision_scenarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE decision_ai_insights (
  id INT AUTO_INCREMENT PRIMARY KEY,
  decision_id INT NOT NULL,
  proceed_insight TEXT NOT NULL,
  dont_proceed_insight TEXT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_ai_decision FOREIGN KEY (decision_id) REFERENCES decisions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

