CREATE DATABASE portfolio_db;
USE portfolio_db;

-- Users Table
CREATE TABLE users (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20),
    image VARCHAR(255),
    address TEXT,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Blogs Table
CREATE TABLE blogs (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(255),
    title VARCHAR(255) NOT NULL,
    short_description TEXT,
    long_description LONGTEXT,
    blog_image VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    user_id BIGINT,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Skills Table
CREATE TABLE skills (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    type VARCHAR(100),
    skill_name VARCHAR(255),
    short_description TEXT,
    project_link VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    user_id BIGINT,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Portfolios Table
CREATE TABLE portfolios (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    project_name VARCHAR(255),
    description TEXT,
    image VARCHAR(255),
    stack VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    user_id BIGINT,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Contacts Table
CREATE TABLE contacts (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    link VARCHAR(255),
    new_column VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    user_id BIGINT,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);