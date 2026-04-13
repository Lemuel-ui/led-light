-- ============================================================
--  ESP32 LED Dashboard — Database Setup
--  File: database_setup.sql
--
--  HOW TO USE:
--  1. Open phpMyAdmin (http://localhost/phpmyadmin)
--  2. Click "SQL" tab
--  3. Paste this entire file and click "Go"
--  OR run in terminal: mysql -u root -p < database_setup.sql
-- ============================================================

-- Create the database
CREATE DATABASE IF NOT EXISTS esp32_led_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE esp32_led_db;

-- ─── TABLE: led_control ──────────────────────────────────────
-- Stores the LATEST desired LED state (only 1 row needed)
CREATE TABLE IF NOT EXISTS led_control (
  id          INT           NOT NULL AUTO_INCREMENT,
  led_status  ENUM('ON','OFF') NOT NULL DEFAULT 'OFF',
  updated_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
                            ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

-- Insert the initial row (LED starts OFF)
INSERT INTO led_control (led_status) VALUES ('OFF');

-- ─── TABLE: led_history ──────────────────────────────────────
-- Stores every action for the dashboard history log
CREATE TABLE IF NOT EXISTS led_history (
  id          INT           NOT NULL AUTO_INCREMENT,
  led_status  ENUM('ON','OFF') NOT NULL,
  source      VARCHAR(50)   NOT NULL DEFAULT 'Dashboard',
  ip_address  VARCHAR(45)            DEFAULT NULL,
  created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

-- Insert a sample history entry
INSERT INTO led_history (led_status, source, ip_address)
VALUES ('OFF', 'System', '127.0.0.1');

-- ─── VERIFY ──────────────────────────────────────────────────
SELECT 'Database setup complete!' AS Status;
SELECT * FROM led_control;
SELECT * FROM led_history;
