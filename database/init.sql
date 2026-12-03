CREATE TABLE students (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL,
 department VARCHAR(100) NOT NULL
);
INSERT INTO students (name, email, department) VALUES
('Ahmed Benali','ahmed@example.test','Cybersecurity'),
('Sara Mansouri','sara@example.test','Software Engineering'),
('Yacine Bouziane','yacine@example.test','Cybersecurity');
