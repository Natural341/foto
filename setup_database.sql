-- Create the database if it doesn't exist (optional, usually done manually)
-- CREATE DATABASE IF NOT EXISTS aura_archive;
-- USE aura_archive;

-- Create the images table
CREATE TABLE IF NOT EXISTS images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type VARCHAR(20) NOT NULL DEFAULT 'image',
    url VARCHAR(255) NOT NULL,
    title VARCHAR(100) NOT NULL,
    author VARCHAR(100) NOT NULL,
    aspect_ratio FLOAT NOT NULL,
    created_at DATETIME NOT NULL,
    thumbnail VARCHAR(255),
    note TEXT,
    rating INT DEFAULT 0,
    filters TEXT
);

-- Create tags table for normalization
CREATE TABLE IF NOT EXISTS tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
);

-- Create image_tags table for many-to-many relationship
CREATE TABLE IF NOT EXISTS image_tags (
    image_id INT NOT NULL,
    tag_id INT NOT NULL,
    PRIMARY KEY (image_id, tag_id),
    FOREIGN KEY (image_id) REFERENCES images(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE
);

-- No mock data inserted by default anymore.