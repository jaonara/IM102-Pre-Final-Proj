-- IM102 setup.sql
-- Import this file in phpMyAdmin (XAMPP) to initialize the database.

CREATE DATABASE IF NOT EXISTS im102_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE im102_db;

-- Drop tables first so import is repeatable.
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS comments;
DROP TABLE IF EXISTS likes;
DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- Users table (Week 3 + Week 4 + Week 5 roles)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(50) NOT NULL,
    role ENUM('admin', 'editor', 'user') DEFAULT 'user',
    profile_picture VARCHAR(255) DEFAULT NULL,
    bio TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Posts table (Week 6 social feed)
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Likes table (Week 6 social)
CREATE TABLE likes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    post_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_like (user_id, post_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
);

-- Comments table (Week 6 social)
CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    post_id INT NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
);

-- Sample users
-- Password for all users below: Password123
INSERT INTO users (username, email, password_hash, full_name, role) VALUES
('admin', 'admin@test.com', '$2y$10$3ly88SjopxjjaWEu0Jxdte9RynQ7ZL7lFCGvSLJe6.6QYQ9CV4dwm', 'Admin User', 'admin'),
('editor', 'editor@test.com', '$2y$10$3ly88SjopxjjaWEu0Jxdte9RynQ7ZL7lFCGvSLJe6.6QYQ9CV4dwm', 'Editor User', 'editor'),
('user1', 'user@test.com', '$2y$10$3ly88SjopxjjaWEu0Jxdte9RynQ7ZL7lFCGvSLJe6.6QYQ9CV4dwm', 'Regular User', 'user');

-- Sample posts
INSERT INTO posts (user_id, content) VALUES
(1, 'This is the first post!'),
(2, 'Another post here');

-- If you already imported an older version, run this manually once:
-- ALTER TABLE users ADD COLUMN profile_picture VARCHAR(255) DEFAULT NULL;
-- ALTER TABLE users ADD COLUMN bio TEXT DEFAULT NULL;
-- ALTER TABLE users ADD COLUMN full_name VARCHAR(50) NOT NULL;
-- ALTER TABLE posts CHANGE author_id user_id INT NOT NULL;
