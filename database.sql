-- Portfolio Database - Run in phpMyAdmin or MySQL
-- Creates all tables and sample data for the portfolio site

CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_db;

-- ============================================
-- Profile (single row - name, location, etc.)
-- ============================================
CREATE TABLE IF NOT EXISTS profile (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    location VARCHAR(255) DEFAULT NULL,
    experience_years VARCHAR(50) DEFAULT NULL,
    freelance_status VARCHAR(50) DEFAULT NULL,
    email VARCHAR(255) DEFAULT NULL,
    linkedin_url VARCHAR(255) DEFAULT NULL,
    avatar_url VARCHAR(500) DEFAULT NULL,
    hero_badge VARCHAR(255) DEFAULT NULL,
    headline VARCHAR(255) DEFAULT NULL,
    hero_intro TEXT DEFAULT NULL,
    about_short TEXT DEFAULT NULL,
    what_i_do TEXT DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO profile (full_name, location, experience_years, freelance_status, email, linkedin_url, hero_badge, headline, hero_intro, about_short, what_i_do) VALUES
('Your Name', 'Your City, Country', '3+ Years', 'Available', 'you@example.com', 'https://linkedin.com/in/yourprofile',
 'Welcome to my world', 'Front-end Developer',
 'I build modern, responsive web applications with clean code and beautiful design.',
 'I''m a passionate developer focused on building high-quality digital experiences. I love turning complex problems into simple, beautiful, and intuitive designs.',
 'I specialize in front-end development with a strong focus on responsive design, performance optimization, and modern JavaScript frameworks.');


UPDATE `profile` SET `id`='1',`full_name`='Gourav Sain',`location`='GANGANAGAR RAJ(335062)',`experience_years`='Only +3 months',`freelance_status`='No But i am Start Soon',`email`='gouravsainittechexprt@gamil.com',`linkedin_url`='https://www.linkedin.com/in/gourav-sain-44a8473b5/',`avatar_url`='[value-8]',`hero_badge`='[value-9]',`headline`='[value-10]',`hero_intro`='[value-11]',`about_short`='[value-12]',`what_i_do`='[value-13]',`created_at`='[value-14]' WHERE 1
-- ============================================
-- Social Links (GitHub, LinkedIn, Twitter, etc.)
-- ============================================
CREATE TABLE IF NOT EXISTS social_links (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    label VARCHAR(100) NOT NULL,
    url VARCHAR(255) NOT NULL,
    icon_class VARCHAR(100) DEFAULT NULL,
    sort_order INT DEFAULT 0,
    INDEX idx_sort (sort_order)
) ENGINE=InnoDB;

INSERT INTO social_links (label, url, icon_class, sort_order) VALUES
('GitHub', 'https://github.com/yourname', 'bi bi-github', 1),
('LinkedIn', 'https://linkedin.com/in/yourprofile', 'bi bi-linkedin', 2),
('Twitter', 'https://twitter.com/yourhandle', 'bi bi-twitter-x', 3);

-- ============================================
-- Skills (with percent and bar color)
-- ============================================
CREATE TABLE IF NOT EXISTS skills (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    percent INT NOT NULL,
    bar_class VARCHAR(50) DEFAULT 'bg-primary',
    sort_order INT DEFAULT 0,
    INDEX idx_sort (sort_order)
) ENGINE=InnoDB;

INSERT INTO skills (name, percent, bar_class, sort_order) VALUES
('HTML / CSS', 95, 'bg-primary', 1),
('JavaScript', 90, 'bg-success', 2),
('Bootstrap 5', 90, 'bg-info', 3),
('React', 80, 'bg-warning', 4),
('Node.js', 75, 'bg-danger', 5),
('UI/UX Design', 70, 'bg-secondary', 6);

-- ============================================
-- Services / Offers
-- ============================================
CREATE TABLE IF NOT EXISTS services (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    icon_class VARCHAR(100) DEFAULT NULL,
    sort_order INT DEFAULT 0,
    INDEX idx_sort (sort_order)
) ENGINE=InnoDB;

INSERT INTO services (title, description, icon_class, sort_order) VALUES
('Web Development', 'Custom, responsive websites built with modern technologies and best practices.', 'bi bi-window-sidebar', 1),
('Responsive Design', 'Seamless user experiences on desktops, tablets, and mobile devices.', 'bi bi-phone-flip', 2),
('Performance Optimization', 'Faster load times, better SEO, and improved Core Web Vitals.', 'bi bi-speedometer2', 3);

-- ============================================
-- Stats (Projects Done, Happy Clients, etc.)
-- ============================================
CREATE TABLE IF NOT EXISTS stats (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    label VARCHAR(150) NOT NULL,
    value INT NOT NULL,
    suffix VARCHAR(10) DEFAULT '+',
    sort_order INT DEFAULT 0,
    INDEX idx_sort (sort_order)
) ENGINE=InnoDB;

INSERT INTO stats (label, value, suffix, sort_order) VALUES
('Projects Done', 50, '+', 1),
('Happy Clients', 35, '+', 2),
('Years Experience', 5, '+', 3),
('Awards Won', 12, '+', 4);

-- ============================================
-- Contact form messages
-- ============================================
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_created (created_at)
) ENGINE=InnoDB;

-- ============================================
-- Portfolio projects
-- ============================================
CREATE TABLE IF NOT EXISTS portfolio_projects (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    short_description VARCHAR(255) DEFAULT NULL,
    full_description TEXT DEFAULT NULL,
    image_url VARCHAR(500) NOT NULL,
    category VARCHAR(50) NOT NULL COMMENT 'web, ui, app',
    project_url VARCHAR(500) DEFAULT NULL,
    sort_order INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_sort (sort_order)
) ENGINE=InnoDB;

INSERT INTO portfolio_projects (title, short_description, full_description, image_url, category, project_url, sort_order) VALUES
('Project One', 'A responsive landing page built with Bootstrap 5.', 'A modern landing page optimized for conversions with clean, responsive design.', 'https://images.unsplash.com/photo-1467232004584-a241de8bcf5d?w=600&h=400&fit=crop', 'web', '#', 1),
('Dashboard UI', 'A sleek admin dashboard with dark mode support.', 'An interactive dashboard UI with charts, widgets, and a responsive layout.', 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&h=400&fit=crop', 'ui', '#', 2),
('Mobile App', 'A cross-platform mobile app prototype with modern UI.', 'A concept for a mobile app with intuitive navigation and engaging interactions.', 'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=600&h=400&fit=crop', 'app', '#', 3);

-- ============================================
-- Testimonials
-- ============================================
CREATE TABLE IF NOT EXISTS testimonials (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    quote TEXT NOT NULL,
    client_name VARCHAR(100) NOT NULL,
    client_role VARCHAR(100) DEFAULT NULL,
    avatar_url VARCHAR(500) DEFAULT NULL,
    sort_order INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_sort (sort_order)
) ENGINE=InnoDB;

INSERT INTO testimonials (quote, client_name, client_role, avatar_url, sort_order) VALUES
('An exceptional developer who delivers high quality work on time. Communication was clear and proactive throughout the project.', 'Client Name', 'CEO, Company', 'https://ui-avatars.com/api/?name=Client+Name&size=80&background=6366f1&color=fff', 1),
('Transformed our outdated website into a modern, responsive experience. Highly recommended for any front-end work.', 'Another Client', 'Product Manager', 'https://ui-avatars.com/api/?name=Another+Client&size=80&background=6366f1&color=fff', 2);
