-- Create database (adjust name if desired)
CREATE DATABASE IF NOT EXISTS phonebook_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE phonebook_db;

CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
