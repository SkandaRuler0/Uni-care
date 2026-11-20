CREATE DATABASE IF NOT EXISTS uni_care CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE uni_care;
CREATE TABLE IF NOT EXISTS complaints (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 complaint_code VARCHAR(30) UNIQUE NULL,
 submitter_type ENUM('Student','Teacher') NOT NULL,
 person_name VARCHAR(120) NOT NULL,
 person_id VARCHAR(80) NOT NULL,
 email VARCHAR(190) NOT NULL,
 department VARCHAR(180) NULL,
 category VARCHAR(180) NOT NULL,
 priority ENUM('Low','Medium','High') NOT NULL,
 location VARCHAR(200) NULL,
 description TEXT NOT NULL,
 status ENUM('Pending','In Progress','Resolved') NOT NULL DEFAULT 'Pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
