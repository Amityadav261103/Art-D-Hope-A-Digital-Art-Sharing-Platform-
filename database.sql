CREATE DATABASE A_D_H;

USE A_D_H;

CREATE TABLE artworks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    image VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 1. Add username to artworks to track who uploaded what
ALTER TABLE artworks ADD COLUMN username VARCHAR(255) DEFAULT 'Guest';

-- 2. Create the users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user'
);

-- 3. Create your Admin account
INSERT INTO users (username, email, password, role) 
VALUES ('Admin', 'akyadav151947@gmail.com', '321', 'admin');


