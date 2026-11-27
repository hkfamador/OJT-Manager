-- Shared schema and sample data. Agree together before changing it.
-- WARNING: re-importing this file DELETES the existing OJT Manager tables.
CREATE DATABASE IF NOT EXISTS ojt_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ojt_manager;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS evaluations, milestone_submissions, milestones, hour_approvals,
  time_logs, daily_logs, weekly_reports, internship_placements,
  student_profiles, advisor_profiles, users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('student','advisor') NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE student_profiles (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL UNIQUE,
  student_no VARCHAR(30) NOT NULL UNIQUE,
  full_name VARCHAR(150) NOT NULL,
  course VARCHAR(100) NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE advisor_profiles (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL UNIQUE,
  full_name VARCHAR(150) NOT NULL,
  advisor_type ENUM('faculty','industry') NOT NULL,
  organization VARCHAR(150) NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE internship_placements (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id INT UNSIGNED NOT NULL,
  advisor_id INT UNSIGNED NOT NULL,
  required_hours SMALLINT UNSIGNED NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  INDEX (student_id), INDEX (advisor_id),
  FOREIGN KEY (student_id) REFERENCES student_profiles(id),
  FOREIGN KEY (advisor_id) REFERENCES advisor_profiles(id)
) ENGINE=InnoDB;

CREATE TABLE time_logs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  placement_id INT UNSIGNED NOT NULL,
  time_in DATETIME NOT NULL,
  time_out DATETIME NULL,
  INDEX (placement_id, time_in),
  FOREIGN KEY (placement_id) REFERENCES internship_placements(id)
) ENGINE=InnoDB;

-- A time log with no row here is "pending".
CREATE TABLE hour_approvals (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  time_log_id INT UNSIGNED NOT NULL UNIQUE,
  advisor_id INT UNSIGNED NOT NULL,
  decision ENUM('approved','rejected') NOT NULL,
  approved_hours DECIMAL(5,2) NOT NULL DEFAULT 0,
  remarks VARCHAR(500) NULL,
  decided_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX (advisor_id), INDEX (decision),
  FOREIGN KEY (time_log_id) REFERENCES time_logs(id),
  FOREIGN KEY (advisor_id) REFERENCES advisor_profiles(id)
) ENGINE=InnoDB;

CREATE TABLE daily_logs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  placement_id INT UNSIGNED NOT NULL,
  log_date DATE NOT NULL,
  activities TEXT NOT NULL,
  status ENUM('submitted','reviewed','revision_required') NOT NULL DEFAULT 'submitted',
  feedback TEXT NULL,
  UNIQUE (placement_id, log_date), INDEX (status),
  FOREIGN KEY (placement_id) REFERENCES internship_placements(id)
) ENGINE=InnoDB;

CREATE TABLE weekly_reports (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  placement_id INT UNSIGNED NOT NULL,
  week_start DATE NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  status ENUM('submitted','reviewed','revision_required') NOT NULL DEFAULT 'submitted',
  feedback TEXT NULL,
  UNIQUE (placement_id, week_start), INDEX (status),
  FOREIGN KEY (placement_id) REFERENCES internship_placements(id)
) ENGINE=InnoDB;

CREATE TABLE milestones (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  created_by INT UNSIGNED NOT NULL,
  title VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  due_date DATE NOT NULL,
  INDEX (created_by), INDEX (due_date),
  FOREIGN KEY (created_by) REFERENCES advisor_profiles(id)
) ENGINE=InnoDB;

CREATE TABLE milestone_submissions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  milestone_id INT UNSIGNED NOT NULL,
  placement_id INT UNSIGNED NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  status ENUM('submitted','graded','revision_required') NOT NULL DEFAULT 'submitted',
  submitted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (milestone_id, placement_id), INDEX (placement_id), INDEX (status),
  FOREIGN KEY (milestone_id) REFERENCES milestones(id),
  FOREIGN KEY (placement_id) REFERENCES internship_placements(id)
) ENGINE=InnoDB;

CREATE TABLE evaluations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  submission_id INT UNSIGNED NOT NULL UNIQUE,
  advisor_id INT UNSIGNED NOT NULL,
  grade DECIMAL(5,2) NOT NULL,
  feedback TEXT NULL,
  evaluated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX (advisor_id),
  FOREIGN KEY (submission_id) REFERENCES milestone_submissions(id),
  FOREIGN KEY (advisor_id) REFERENCES advisor_profiles(id)
) ENGINE=InnoDB;

-- Sample accounts (development only). Password for both: ChangeMe123!
INSERT INTO users (id, email, password_hash, role) VALUES
  (1, 'student@example.com', '$2y$10$ibecXOjPRji3mUHKRjQdPeQjfIF1ltqXrBkVpT93ayfvJFXk/65Su', 'student'),
  (2, 'advisor@example.com', '$2y$10$zALs2VxSmhKB76unac1yTufgKsFX2S9zdMTdKZXHTMA7COPYFe54y', 'advisor');
INSERT INTO student_profiles (id, user_id, student_no, full_name, course) VALUES
  (1, 1, '2023-0001', 'Sample Student', 'BSCS');
INSERT INTO advisor_profiles (id, user_id, full_name, advisor_type, organization) VALUES
  (1, 2, 'Sample Advisor', 'faculty', 'College of Computer Studies');
INSERT INTO internship_placements (id, student_id, advisor_id, required_hours, start_date, end_date) VALUES
  (1, 1, 1, 500, '2026-11-02', '2027-03-26');
