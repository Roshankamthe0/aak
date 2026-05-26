-- ============================================================
-- आयुष्यमान आरोग्य केंद्र – Database Schema
-- ============================================================
CREATE DATABASE IF NOT EXISTS aak_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aak_db;

-- ── Families (head of family) ────────────────────────────────
CREATE TABLE IF NOT EXISTS families (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  m_number        VARCHAR(20)  NOT NULL UNIQUE,
  village         VARCHAR(100) NOT NULL,
  vasti           VARCHAR(100) NOT NULL,
  family_type     VARCHAR(100) DEFAULT '',
  member_count    INT          DEFAULT 1,

  head_name       VARCHAR(200) NOT NULL,
  head_gender     VARCHAR(20)  DEFAULT '',
  head_dob        DATE         DEFAULT NULL,
  head_mobile     VARCHAR(15)  DEFAULT '',
  occupation      VARCHAR(100) DEFAULT '',
  education       VARCHAR(100) DEFAULT '',
  married_status  VARCHAR(50)  DEFAULT '',

  has_aadhar      TINYINT(1)   DEFAULT 0,
  aadhar_number   VARCHAR(20)  DEFAULT '',
  has_ayushman    TINYINT(1)   DEFAULT 0,
  ayushman_id     VARCHAR(30)  DEFAULT '',

  has_illness     TINYINT(1)   DEFAULT 0,
  illness_desc    TEXT         DEFAULT NULL,
  illness_cert    VARCHAR(10)  DEFAULT '',
  illness_treatment VARCHAR(100) DEFAULT '',

  has_operation   TINYINT(1)   DEFAULT 0,
  operation_desc  TEXT         DEFAULT NULL,

  is_pregnant     TINYINT(1)   DEFAULT 0,
  pregnancy_months TINYINT     DEFAULT 0,
  menstrual_regular VARCHAR(10) DEFAULT '',
  next_visit      DATE         DEFAULT NULL,

  photo_path      VARCHAR(300) DEFAULT '',
  submitted_at    DATETIME     DEFAULT CURRENT_TIMESTAMP,
  updated_at      DATETIME     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Members (other family members) ──────────────────────────
CREATE TABLE IF NOT EXISTS members (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  family_id       INT          NOT NULL,
  m_number        VARCHAR(20)  NOT NULL,
  name            VARCHAR(200) DEFAULT '',
  relation        VARCHAR(50)  DEFAULT '',
  gender          VARCHAR(20)  DEFAULT '',
  dob             DATE         DEFAULT NULL,
  aadhar          VARCHAR(20)  DEFAULT '',
  has_ayushman    TINYINT(1)   DEFAULT 0,
  ayushman_id     VARCHAR(30)  DEFAULT '',
  married         VARCHAR(50)  DEFAULT '',
  occupation      VARCHAR(100) DEFAULT '',
  education       VARCHAR(100) DEFAULT '',

  has_illness     TINYINT(1)   DEFAULT 0,
  illness_desc    TEXT         DEFAULT NULL,
  illness_cert    VARCHAR(10)  DEFAULT '',
  illness_treatment VARCHAR(100) DEFAULT '',

  has_operation   TINYINT(1)   DEFAULT 0,
  operation_desc  TEXT         DEFAULT NULL,

  is_pregnant     TINYINT(1)   DEFAULT 0,
  pregnancy_months TINYINT     DEFAULT 0,
  menstrual_regular VARCHAR(10) DEFAULT '',
  next_visit      DATE         DEFAULT NULL,

  FOREIGN KEY (family_id) REFERENCES families(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── M-Number Counter (per village) ──────────────────────────
CREATE TABLE IF NOT EXISTS m_counter (
  village_code    VARCHAR(10) PRIMARY KEY,
  last_num        INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Extra Photos (multiple photos per family) ─────────────────
CREATE TABLE IF NOT EXISTS extra_photos (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  m_number        VARCHAR(20)  NOT NULL,
  photo_path      VARCHAR(300) NOT NULL,
  uploaded_at     DATETIME     DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (m_number) REFERENCES families(m_number) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed village codes
INSERT IGNORE INTO m_counter (village_code, last_num) VALUES
  ('KD', 0), ('TD', 0), ('PN', 0), ('NK', 0), ('KP', 0);
