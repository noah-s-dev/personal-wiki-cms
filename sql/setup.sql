-- Personal Wiki CMS Database Setup
-- Run this script to create the database and tables

CREATE DATABASE IF NOT EXISTS personal_wiki_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE personal_wiki_cms;

-- Users table for authentication
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email)
);

-- Wiki pages table
CREATE TABLE IF NOT EXISTS pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content TEXT,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_title (title),
    INDEX idx_slug (slug),
    INDEX idx_user_id (user_id),
    FULLTEXT idx_content (title, content)
);

-- Page links table for tracking internal links
CREATE TABLE IF NOT EXISTS page_links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    from_page_id INT NOT NULL,
    to_page_id INT NOT NULL,
    link_text VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (from_page_id) REFERENCES pages(id) ON DELETE CASCADE,
    FOREIGN KEY (to_page_id) REFERENCES pages(id) ON DELETE CASCADE,
    UNIQUE KEY unique_link (from_page_id, to_page_id),
    INDEX idx_from_page (from_page_id),
    INDEX idx_to_page (to_page_id)
);

-- Insert a default admin user (password: admin123)
-- Note: Change this password immediately after setup
INSERT INTO users (username, email, password_hash) VALUES 
('admin', 'admin@example.com', '$2y$10$H.NY4Xay79YTL9xHX2v5deIPnqwWsefWxuafESzOmoUbOo1mnooxO');

-- Insert a sample page
INSERT INTO pages (title, slug, content, user_id) VALUES 
('Welcome to Your Personal Wiki', 'welcome', 
'# Welcome to Your Personal Wiki

This is your personal knowledge management system. You can:

- Create new pages by clicking "New Page"
- Edit existing pages by clicking the "Edit" button
- Link to other pages using [[Page Title]] syntax
- Search for pages using the search box

## Getting Started

1. Create your first page
2. Start writing and organizing your knowledge
3. Use internal links to connect related topics

Happy writing!', 1);

