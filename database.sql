CREATE DATABASE notice_board;

USE notice_board;

-- 1. Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Categories Table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL
);

-- 3. Notices Table
CREATE TABLE notices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

USE notice_board;

-- Insert Users
INSERT INTO users (name, email, password)
VALUES
('Rahul', 'rahul@gmail.com', 'demo123'),
('Amit', 'amit@gmail.com', 'demo456');

-- Insert Categories
INSERT INTO categories (category_name)
VALUES
('Education'),
('Events'),
('General');

-- Insert Notices
INSERT INTO notices
(user_id, category_id, title, description)
VALUES
(1, 1, 'Exam Notice', 'Exam starts next week'),
(2, 2, 'College Event', 'Annual function announcement');