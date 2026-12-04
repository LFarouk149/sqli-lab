CREATE DATABASE IF NOT EXISTS sqli_lab CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sqli_lab;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    department VARCHAR(100) NOT NULL
);

INSERT INTO students (name, email, department) VALUES
('Ahmed Benali', 'ahmed@example.test', 'Cybersecurity'),
('Sara Mansouri', 'sara@example.test', 'Software Engineering'),
('Yacine Bouziane', 'yacine@example.test', 'Cybersecurity');

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

INSERT IGNORE INTO users (username, password) VALUES
('admin', 'admin123'),
('student', 'student123');

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    category_id INT NOT NULL
);

INSERT INTO products (name, price, category_id) VALUES
('Clavier', 2500.00, 1),
('Souris', 1200.00, 1),
('Ecran', 35000.00, 2);

CREATE USER IF NOT EXISTS 'sqli_user'@'%' IDENTIFIED BY 'sqli_pass';
GRANT SELECT, INSERT, CREATE ON sqli_lab.* TO 'sqli_user'@'%';
FLUSH PRIVILEGES;
