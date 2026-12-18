CREATE DATABASE IF NOT EXISTS rentconnect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE rentconnect;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  phone VARCHAR(30),
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('tenant','landlord','admin') NOT NULL DEFAULT 'tenant',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS properties (
  id INT AUTO_INCREMENT PRIMARY KEY,
  landlord_id INT NOT NULL,
  title VARCHAR(160) NOT NULL,
  description TEXT NOT NULL,
  location VARCHAR(180) NOT NULL,
  monthly_price DECIMAL(10,2) NOT NULL,
  property_type ENUM('house','apartment','room') NOT NULL,
  bedrooms TINYINT UNSIGNED NOT NULL DEFAULT 1,
  image_path VARCHAR(255),
  status ENUM('available','rented') NOT NULL DEFAULT 'available',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_property_landlord FOREIGN KEY (landlord_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS rental_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  property_id INT NOT NULL,
  tenant_id INT NOT NULL,
  message TEXT,
  status ENUM('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_request_property FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
  CONSTRAINT fk_request_tenant FOREIGN KEY (tenant_id) REFERENCES users(id) ON DELETE CASCADE,
  UNIQUE KEY unique_tenant_property (property_id, tenant_id)
);
