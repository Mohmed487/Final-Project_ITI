-- Job Board Database Creation Script
-- Use this script in phpMyAdmin to create the database

CREATE DATABASE IF NOT EXISTS job_board CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE job_board;

-- Users table
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'employer', 'candidate') NOT NULL DEFAULT 'candidate',
    phone VARCHAR(20) NULL,
    company_name VARCHAR(255) NULL,
    company_logo VARCHAR(255) NULL,
    bio TEXT NULL,
    location VARCHAR(255) NULL,
    website VARCHAR(255) NULL,
    resume VARCHAR(255) NULL,
    skills TEXT NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Job listings table
CREATE TABLE job_listings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    requirements TEXT NULL,
    responsibilities TEXT NULL,
    benefits TEXT NULL,
    category VARCHAR(100) NOT NULL,
    location VARCHAR(255) NOT NULL,
    work_type ENUM('remote', 'on-site', 'hybrid') NOT NULL DEFAULT 'on-site',
    experience_level ENUM('entry', 'mid', 'senior', 'executive') NOT NULL DEFAULT 'entry',
    salary_min DECIMAL(10,2) NULL,
    salary_max DECIMAL(10,2) NULL,
    application_deadline DATE NULL,
    status ENUM('draft', 'pending', 'approved', 'rejected', 'closed') NOT NULL DEFAULT 'pending',
    employer_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (employer_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_status_created (status, created_at),
    INDEX idx_category_location (category, location)
);

-- Applications table
CREATE TABLE applications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    job_id BIGINT UNSIGNED NOT NULL,
    candidate_id BIGINT UNSIGNED NOT NULL,
    cover_letter TEXT NULL,
    resume_path VARCHAR(255) NULL,
    contact_email VARCHAR(255) NULL,
    contact_phone VARCHAR(20) NULL,
    status ENUM('pending', 'reviewed', 'interview', 'accepted', 'rejected') NOT NULL DEFAULT 'pending',
    applied_at TIMESTAMP NULL,
    reviewed_at TIMESTAMP NULL,
    notes TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (job_id) REFERENCES job_listings(id) ON DELETE CASCADE,
    FOREIGN KEY (candidate_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_application (job_id, candidate_id),
    INDEX idx_status_applied (status, applied_at)
);

-- Sessions table (for Laravel session management)
CREATE TABLE sessions (
    id VARCHAR(255) NOT NULL PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    payload LONGTEXT NOT NULL,
    last_activity INT NOT NULL,
    INDEX sessions_user_id_index (user_id),
    INDEX sessions_last_activity_index (last_activity)
);

-- Insert demo data
INSERT INTO users (name, email, password, role, company_name, bio, location, created_at, updated_at) VALUES
('Admin User', 'admin@jobboard.com', '$2y$12$LfItPhoWQP8o2Z8w8m8TmeB3qhxr3SfJHKw5tKLfGZdKcJ8JhUkwW', 'admin', NULL, 'System Administrator', 'Headquarters', NOW(), NOW()),
('Tech Solutions Inc.', 'employer@techsolutions.com', '$2y$12$LfItPhoWQP8o2Z8w8m8TmeB3qhxr3SfJHKw5tKLfGZdKcJ8JhUkwW', 'employer', 'Tech Solutions Inc.', 'Leading technology company specializing in web development', 'San Francisco, CA', NOW(), NOW()),
('Creative Agency', 'employer@creative.com', '$2y$12$LfItPhoWQP8o2Z8w8m8TmeB3qhxr3SfJHKw5tKLfGZdKcJ8JhUkwW', 'employer', 'Creative Agency', 'Digital creative agency focusing on modern web solutions', 'New York, NY', NOW(), NOW()),
('Marketing Pro', 'employer@marketingpro.com', '$2y$12$LfItPhoWQP8o2Z8w8m8TmeB3qhxr3SfJHKw5tKLfGZdKcJ8JhUkwW', 'employer', 'Marketing Pro', 'Full-service marketing and advertising agency', 'Los Angeles, CA', NOW(), NOW()),
('John Candidate', 'candidate@example.com', '$2y$12$LfItPhoWQP8o2Z8w8m8TmeB3qhxr3SfJHKw5tKLfGZdKcJ8JhUkwW', 'candidate', NULL, 'Experienced developer looking for new opportunities', 'Remote', NOW(), NOW());

INSERT INTO job_listings (title, description, requirements, responsibilities, benefits, category, location, work_type, experience_level, salary_min, salary_max, application_deadline, status, employer_id, created_at, updated_at) VALUES
('Senior Laravel Developer', 'We are looking for an experienced Laravel developer to join our dynamic team. You will be responsible for developing high-quality web applications using Laravel framework.', '• 5+ years of experience with PHP and Laravel\n• Strong knowledge of MySQL and database design\n• Experience with Git version control\n• Understanding of RESTful API development\n• Knowledge of frontend technologies (HTML, CSS, JavaScript)', '• Develop and maintain web applications using Laravel\n• Write clean, well-documented code\n• Collaborate with team members on project requirements\n• Participate in code reviews\n• Troubleshoot and debug applications', '• Competitive salary\n• Health insurance\n• Remote work flexibility\n• Professional development opportunities\n• Annual bonus', 'technology', 'Remote', 'remote', 'senior', 80000.00, 120000.00, DATE_ADD(NOW(), INTERVAL 30 DAY), 'approved', 2, DATE_SUB(NOW(), INTERVAL 2 DAY), NOW()),
('Frontend React Developer', 'Join our frontend team to build amazing user interfaces with React and modern JavaScript. We are looking for a passionate developer who loves creating exceptional user experiences.', '• 3+ years of experience with React and JavaScript\n• Strong knowledge of HTML5, CSS3, and responsive design\n• Experience with state management (Redux, Context API)\n• Familiarity with build tools (Webpack, Vite)\n• Understanding of version control with Git', '• Develop responsive web applications using React\n• Collaborate with designers and backend developers\n• Optimize applications for maximum speed and scalability\n• Implement user interface components\n• Maintain and improve existing codebase', '• Competitive salary and benefits\n• Flexible work arrangements\n• Learning and development budget\n• Modern development tools\n• Team building activities', 'technology', 'New York, NY', 'hybrid', 'mid', 70000.00, 95000.00, DATE_ADD(NOW(), INTERVAL 25 DAY), 'approved', 3, DATE_SUB(NOW(), INTERVAL 1 DAY), NOW()),
('Digital Marketing Specialist', 'We need a creative marketing specialist to help grow our brand presence online. You will be responsible for developing and executing digital marketing campaigns.', '• Bachelor\'s degree in Marketing or related field\n• 2+ years of digital marketing experience\n• Knowledge of SEO, SEM, and social media marketing\n• Experience with Google Analytics and marketing tools\n• Strong analytical and communication skills', '• Develop and execute digital marketing strategies\n• Manage social media accounts and content\n• Analyze campaign performance and ROI\n• Create engaging content for various platforms\n• Collaborate with cross-functional teams', '• Competitive salary\n• Health and dental insurance\n• Professional development opportunities\n• Creative work environment\n• Performance bonuses', 'marketing', 'San Francisco, CA', 'on-site', 'entry', 50000.00, 70000.00, DATE_ADD(NOW(), INTERVAL 20 DAY), 'approved', 4, DATE_SUB(NOW(), INTERVAL 3 DAY), NOW());

-- Insert sample applications
INSERT INTO applications (job_id, candidate_id, cover_letter, contact_email, contact_phone, status, created_at, updated_at) VALUES
(1, 5, 'I am very interested in this Laravel developer position. With my 6 years of PHP experience and strong Laravel background, I believe I would be a great fit for your team.', 'candidate@example.com', '+1-555-0123', 'pending', NOW(), NOW());

-- Password for all demo accounts is: password123
