CREATE DATABASE IF NOT EXISTS sqli_lab CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sqli_lab;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    department VARCHAR(100) NOT NULL
);

INSERT INTO students (name, email, department)
SELECT seed.name, seed.email, seed.department
FROM (
    SELECT 'Ahmed Benali' AS name, 'ahmed@example.test' AS email, 'Cybersecurity' AS department
    UNION ALL SELECT 'Sara Mansouri', 'sara@example.test', 'Software Engineering'
    UNION ALL SELECT 'Yacine Bouziane', 'yacine@example.test', 'Cybersecurity'
) AS seed
WHERE NOT EXISTS (
    SELECT 1 FROM students WHERE students.email = seed.email
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

INSERT IGNORE INTO users (username, password) VALUES
('farouk', 'farouk');


CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    category_id INT NOT NULL
);

INSERT INTO products (name, price, category_id)
SELECT seed.name, seed.price, seed.category_id
FROM (
    SELECT 'Clavier' AS name, 2500.00 AS price, 1 AS category_id
    UNION ALL SELECT 'Souris', 1200.00, 1
    UNION ALL SELECT 'Ecran', 35000.00, 2
) AS seed
WHERE NOT EXISTS (
    SELECT 1 FROM products
    WHERE products.name = seed.name
      AND products.price = seed.price
      AND products.category_id = seed.category_id
);

CREATE USER IF NOT EXISTS 'sqli_user'@'%' IDENTIFIED BY 'sqli_pass';
GRANT SELECT, INSERT, CREATE ON sqli_lab.* TO 'sqli_user'@'%';
FLUSH PRIVILEGES;
