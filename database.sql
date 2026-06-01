
CREATE DATABASE closet_db;
USE closet_db;

CREATE TABLE users(
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(50),
 email VARCHAR(100),
 password VARCHAR(255)
);

CREATE TABLE wardrobe(
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT,
 image VARCHAR(255),
 type VARCHAR(50),
 color VARCHAR(50),
 season VARCHAR(50),
 occasion VARCHAR(50),
 description TEXT
);
