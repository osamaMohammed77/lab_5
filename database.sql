CREATE DATABASE IF NOT EXISTS store_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE store_db;
CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(100) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL, role ENUM('admin','enduser') NOT NULL);
CREATE TABLE IF NOT EXISTS products (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(150) NOT NULL, price DECIMAL(10,2) NOT NULL, discount DECIMAL(10,2) NOT NULL, image VARCHAR(255) NOT NULL DEFAULT '');
INSERT IGNORE INTO users(username,password,role) VALUES ('admin','$2y$12$aQC3k5qxHeTJ9xRNGTBMf.hvsywWHapnalhfG9bVl3BLLS0Xeuo2C','admin'),('user','$2y$12$TOIfqpUmdxZwTk7ScivcfeTEeq/2T0jhDQqJ8omiUaiGFNFQMzCZm','enduser');
INSERT IGNORE INTO products(id,name,price,discount,image) VALUES (1,'عصير',200,100,'juice.svg'),(2,'عنب',500,100,'grapes.svg'),(3,'تفاح',200,100,'apple.svg'),(4,'جزر',100,100,'carrot.svg');
