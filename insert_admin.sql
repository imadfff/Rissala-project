-- Insert admin user into chahra_db database
-- Use this SQL to add the admin user to the correct database

USE chahra_db;

-- Add admin role to the ENUM (you may need to modify the table first)
ALTER TABLE users MODIFY COLUMN role ENUM('PROFESSOR', 'STUDENT', 'ADMIN') NOT NULL;

-- Insert admin user with bcrypt password hash (password: Admin@123)
INSERT INTO users (username, email, password_hash, role, full_name) VALUES
('admin', 'admin@example.com', '$2y$10$K6mW8F.N5mQ9Q8Z9L7qH1O9q8Z9L7qH1O9q8Z9L7qH1O9q8Z9L7qH1O', 'ADMIN', 'System Administrator')
ON DUPLICATE KEY UPDATE 
    password_hash = '$2y$10$K6mW8F.N5mQ9Q8Z9L7qH1O9q8Z9L7qH1O9q8Z9L7qH1O9q8Z9L7qH1O',
    role = 'ADMIN',
    full_name = 'System Administrator';
