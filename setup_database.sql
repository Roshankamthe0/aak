-- Run this in phpMyAdmin → SQL tab
-- Step 1: Create database
CREATE DATABASE IF NOT EXISTS aak_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aak_db;

-- Step 2: Main registrations table
CREATE TABLE IF NOT EXISTS registrations (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  m_number        VARCHAR(30)  NOT NULL,
  village         VARCHAR(100),
  vasti           VARCHAR(100),
  family_type     VARCHAR(100),
  member_count    INT DEFAULT 1,
  head_name       VARCHAR(150),
  head_gender     VARCHAR(20),
  head_dob        DATE,
  head_mobile     VARCHAR(15),
  has_aadhar      TINYINT(1) DEFAULT 0,
  aadhar_number   VARCHAR(20),
  has_ayushman    TINYINT(1) DEFAULT 0,
  ayushman_id     VARCHAR(50),
  has_illness     TINYINT(1) DEFAULT 0,
  has_operation   TINYINT(1) DEFAULT 0,
  married_status  VARCHAR(30),
  submitted_at    DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Step 3: Family members table
CREATE TABLE IF NOT EXISTS members (
  id                INT AUTO_INCREMENT PRIMARY KEY,
  registration_id   INT NOT NULL,
  name              VARCHAR(150),
  relation          VARCHAR(50),
  gender            VARCHAR(20),
  dob               DATE,
  aadhar            VARCHAR(20),
  married_status    VARCHAR(30),
  FOREIGN KEY (registration_id) REFERENCES registrations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SELECT 'Database setup complete!' AS Status;
