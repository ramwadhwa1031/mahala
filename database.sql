-- ============================================
-- Mahla Hospitality Private Limited
-- Database Schema
-- ============================================

CREATE DATABASE IF NOT EXISTS mahla_hospitality;
USE mahla_hospitality;

-- Admin Users
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin (password: admin123 - CHANGE IN PRODUCTION!)
INSERT INTO admin_users (username, password, full_name) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator');

-- Banner Slides (Dynamic Hero Slider)
CREATE TABLE IF NOT EXISTS banners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    subtitle VARCHAR(500),
    cta_text VARCHAR(100) DEFAULT 'Learn More',
    cta_link VARCHAR(500) DEFAULT '#about',
    image_path VARCHAR(500) NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default banners
INSERT INTO banners (title, subtitle, cta_text, cta_link, image_path, is_active, sort_order) VALUES
('Crafting Culinary Excellence', 'One of India''s largest and fastest growing QSR operators delivering exceptional dining experiences across 10+ locations', 'Explore Our Story', '#about', 'assets/images/default/hero-1.png', 1, 1),
('A World of Flavors', 'From aromatic Indian spices to international cuisines — experience the finest food court dining under one roof', 'View Our Brands', '#brands', 'assets/images/default/hero-2.png', 1, 2),
('Expanding Horizons', 'Our vision stretches beyond borders — bringing quality dining experiences to India and the world', 'Our Mission', '#mission', 'assets/images/default/hero-3.png', 1, 3);

-- Articles / Blog Posts (for SEO & SMO)
CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    excerpt TEXT,
    content LONGTEXT,
    image_path VARCHAR(500),
    meta_title VARCHAR(255),
    meta_description TEXT,
    meta_keywords VARCHAR(500),
    author VARCHAR(100) DEFAULT 'Mahla Hospitality',
    is_published TINYINT(1) DEFAULT 0,
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample articles
INSERT INTO articles (title, slug, excerpt, content, image_path, meta_title, meta_description, is_published) VALUES
('Grand Opening: Our 10th Store Milestone', 'grand-opening-10th-store', 
'Mahla Hospitality celebrates a remarkable milestone with the launch of our 10th food court store, reinforcing our position as a leading QSR operator in India.', 
'<p>We are thrilled to announce that Mahla Hospitality Private Limited has reached an incredible milestone — the grand opening of our 10th food court store. This achievement reflects our unwavering commitment to delivering exceptional dining experiences across India.</p><p>Since our establishment on 5th May 2025, we have grown rapidly, driven by our passion for quality food, innovative concepts, and dedicated team members who make every meal memorable.</p><p>Our Managing Directors, Mrs. Pramila and Mr. Anil Kumar, expressed their gratitude to the entire team and our loyal customers who have made this journey possible.</p>', 
'assets/images/default/hero-1.png', 'Mahla Hospitality Opens 10th Store', 'Mahla Hospitality celebrates opening its 10th food court store across India', 1),

('The Future of Food Courts in India', 'future-of-food-courts-india', 
'Exploring how modern food courts are reshaping India''s dining landscape with diverse cuisines, premium interiors, and technology-driven experiences.', 
'<p>The Indian food court industry is experiencing a revolutionary transformation. With changing consumer preferences and a growing appetite for diverse cuisines, food courts have evolved from basic food halls to premium dining destinations.</p><p>At Mahla Hospitality, we are at the forefront of this evolution, creating food court experiences that combine world-class interiors, curated brand portfolios, and exceptional customer service.</p><p>Our interior design team, led by Mr. Satnam Singh, ensures every Mahla food court delivers a visually stunning and comfortable dining environment.</p>', 
'assets/images/default/hero-3.png', 'Future of Food Courts in India', 'How modern food courts are reshaping India dining landscape', 1),

('Quality & Hygiene: Our Core Promise', 'quality-hygiene-core-promise', 
'At Mahla Hospitality, quality and hygiene are not just standards — they are the foundation of everything we do across all our food court operations.', 
'<p>In the food service industry, nothing is more important than the quality of food and the hygiene standards maintained in its preparation. At Mahla Hospitality Private Limited, we have built our reputation on an uncompromising commitment to both.</p><p>Our operations cell, led by Mr. Lalit Mohan and Mr. Sandeep Kumar, implements rigorous quality control protocols across all our food court locations.</p><p>From sourcing fresh ingredients daily to maintaining kitchen hygiene, every aspect of our operations is designed to deliver food that our customers can enjoy with complete confidence.</p>', 
'assets/images/default/about.png', 'Quality and Hygiene at Mahla Hospitality', 'Our commitment to quality food and hygiene standards', 1);

-- Brands (Food Court Brands)
CREATE TABLE IF NOT EXISTS brands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    logo_path VARCHAR(500),
    image_path VARCHAR(500),
    website_url VARCHAR(500),
    is_active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
