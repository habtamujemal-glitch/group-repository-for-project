-- RentConnect database schema (MySQL 8 / MariaDB)
-- WARNING: This script creates tables only if they do not already exist.
-- Back up your database before changing an existing project database.
CREATE DATABASE IF NOT EXISTS rentconnect
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE rentconnect;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  phone VARCHAR(30) DEFAULT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('tenant','landlord','admin') NOT NULL DEFAULT 'tenant',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS properties (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  landlord_id INT UNSIGNED NOT NULL,
  title VARCHAR(180) NOT NULL,
  description TEXT,
  location VARCHAR(180) NOT NULL,
  monthly_price DECIMAL(12,2) NOT NULL,
  property_type ENUM('house','apartment','room') NOT NULL,
  bedrooms TINYINT UNSIGNED DEFAULT NULL,
  image_path VARCHAR(255) DEFAULT NULL,
  status ENUM('available','rented') NOT NULL DEFAULT 'available',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_properties_landlord FOREIGN KEY (landlord_id)
    REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS rental_requests (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  property_id INT UNSIGNED NOT NULL,
  tenant_id INT UNSIGNED NOT NULL,
  message TEXT,
  status ENUM('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_tenant_property (tenant_id, property_id),
  CONSTRAINT fk_requests_property FOREIGN KEY (property_id)
    REFERENCES properties(id) ON DELETE CASCADE,
  CONSTRAINT fk_requests_tenant FOREIGN KEY (tenant_id)
    REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
