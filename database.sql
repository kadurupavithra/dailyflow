CREATE DATABASE IF NOT EXISTS daily_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE daily_tracker;

CREATE TABLE IF NOT EXISTS activities (
 id INT AUTO_INCREMENT PRIMARY KEY,
 activity_name VARCHAR(150) NOT NULL,
 activity_time TIME NULL,
 category ENUM('Work','Health','Study','Personal','Other') NOT NULL DEFAULT 'Other',
 priority ENUM('High','Medium','Low') NOT NULL DEFAULT 'Medium',
 status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS activity_logs (
 id INT AUTO_INCREMENT PRIMARY KEY,
 activity_id INT NOT NULL,
 activity_date DATE NOT NULL,
 is_completed TINYINT(1) NOT NULL DEFAULT 0,
 completed_at DATETIME NULL,
 UNIQUE KEY unique_daily_activity (activity_id, activity_date),
 CONSTRAINT fk_activity_log FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE CASCADE
);

INSERT INTO activities (activity_name, activity_time, category, priority) VALUES
('Exercise & Fitness','06:15:00','Health','High'),
('English Practice','07:00:00','Study','High'),
('Java Learning','08:00:00','Study','High'),
('Coding & DSA','10:00:00','Study','High'),
('Aptitude Practice','14:00:00','Study','Medium'),
('Communication Skills','16:00:00','Personal','Medium'),
('Job Preparation','18:00:00','Work','High');
