CREATE DATABASE IF NOT EXISTS food_waste_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE food_waste_db;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 phone VARCHAR(30),
 password VARCHAR(255) NOT NULL,
 role ENUM('user','admin','delivery') NOT NULL DEFAULT 'user',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE food_donations (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 food VARCHAR(150) NOT NULL,
 meal ENUM('veg','non-veg') NOT NULL,
 category ENUM('raw','cooked','packed') NOT NULL,
 quantity VARCHAR(100) NOT NULL,
 phone VARCHAR(30),
 district VARCHAR(120),
 address TEXT NOT NULL,
 delivery_id INT NULL,
 status ENUM('pending','approved','assigned','picked_up','delivered','cancelled') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id),
 FOREIGN KEY (delivery_id) REFERENCES users(id)
);

CREATE TABLE food_requests (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 food VARCHAR(150) NOT NULL,
 quantity VARCHAR(100) NOT NULL,
 phone VARCHAR(30),
 address TEXT NOT NULL,
 status ENUM('pending','approved','fulfilled','cancelled') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE user_feedback (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NULL,
 message TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);
