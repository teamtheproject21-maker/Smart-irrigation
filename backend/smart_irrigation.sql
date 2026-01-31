-- ============================================
-- DATABASE SETUP - smart_irrigation.sql
-- ============================================

-- Create Database
CREATE DATABASE IF NOT EXISTS smart_irrigation;
USE smart_irrigation;

-- Drop existing tables if they exist
DROP TABLE IF EXISTS esp_logs;
DROP TABLE IF EXISTS esp_commands;
DROP TABLE IF EXISTS mode_settings;
DROP TABLE IF EXISTS motor_status;
DROP TABLE IF EXISTS pump_status;
DROP TABLE IF EXISTS sensors;
DROP TABLE IF EXISTS users;

-- ============================================
-- USERS TABLE
-- ============================================
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    token VARCHAR(255) NULL,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- SENSORS TABLE
-- ============================================
CREATE TABLE sensors (
    id INT PRIMARY KEY AUTO_INCREMENT,
    soil_moisture DECIMAL(5, 2) NOT NULL COMMENT 'Soil moisture percentage 0-100',
    rain_sensor TINYINT NOT NULL DEFAULT 0 COMMENT '0=No rain, 1=Rain detected',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_created_at (created_at DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- PUMP STATUS TABLE
-- ============================================
CREATE TABLE pump_status (
    id INT PRIMARY KEY AUTO_INCREMENT,
    status ENUM('ON', 'OFF') NOT NULL DEFAULT 'OFF',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_updated_at (updated_at DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- MOTOR STATUS TABLE
-- ============================================
CREATE TABLE motor_status (
    id INT PRIMARY KEY AUTO_INCREMENT,
    status ENUM('ON', 'OFF') NOT NULL DEFAULT 'OFF',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_updated_at (updated_at DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- ESP LOGS TABLE
-- ============================================
CREATE TABLE esp_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_created_at (created_at DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- ESP COMMANDS TABLE (for sending commands to ESP32)
-- ============================================
CREATE TABLE esp_commands (
    id INT PRIMARY KEY AUTO_INCREMENT,
    command_type VARCHAR(50) NOT NULL COMMENT 'PUMP_ON, PUMP_OFF, MOTOR_ON, MOTOR_OFF',
    command_data JSON,
    executed TINYINT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_executed (executed),
    INDEX idx_created_at (created_at DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- MODE SETTINGS TABLE (AUTO or MANUAL mode)
-- ============================================
CREATE TABLE mode_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    mode_type ENUM('AUTO', 'MANUAL') NOT NULL DEFAULT 'MANUAL',
    threshold_moisture INT DEFAULT 40 COMMENT 'Soil moisture threshold for AUTO mode',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_updated_at (updated_at DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- INSERT DEFAULT DATA
-- ============================================

-- Insert default admin user (password: 123456789)
INSERT INTO users (username, password) VALUES (
    'admin',
    '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWDeD.p1vYlnXGYi'
);

-- Insert initial pump and motor status (OFF)
INSERT INTO pump_status (status) VALUES ('OFF');
INSERT INTO motor_status (status) VALUES ('OFF');

-- Insert default mode (MANUAL)
INSERT INTO mode_settings (mode_type, threshold_moisture) VALUES ('MANUAL', 40);

-- Insert initial sensor data
INSERT INTO sensors (soil_moisture, rain_sensor) VALUES (50.0, 0);

-- ============================================
-- QUERIES FOR COMMON OPERATIONS
-- ============================================

-- Get latest sensor reading:
-- SELECT soil_moisture, rain_sensor, created_at FROM sensors ORDER BY created_at DESC LIMIT 1;

-- Get all logs from last 24 hours:
-- SELECT * FROM esp_logs WHERE created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR) ORDER BY created_at DESC;

-- Get pump history:
-- SELECT * FROM pump_status ORDER BY updated_at DESC LIMIT 10;

-- Check if rain detected:
-- SELECT rain_sensor FROM sensors ORDER BY created_at DESC LIMIT 1;
