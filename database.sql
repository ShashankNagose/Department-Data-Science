-- Create database
CREATE DATABASE IF NOT EXISTS ds_department;
USE ds_department;

-- Admin table
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Faculty table
CREATE TABLE IF NOT EXISTS faculty (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    designation VARCHAR(100) NOT NULL,
    qualification VARCHAR(200) NOT NULL,
    specialization VARCHAR(200) NOT NULL,
    experience VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    image VARCHAR(255) DEFAULT 'default.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- HOD table
CREATE TABLE IF NOT EXISTS hod (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    designation VARCHAR(100) NOT NULL,
    qualification VARCHAR(200) NOT NULL,
    specialization VARCHAR(200) NOT NULL,
    experience VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    image VARCHAR(255) DEFAULT 'default.jpg',
    bio TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Courses table
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    semester INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    code VARCHAR(50) NOT NULL,
    credits INT NOT NULL,
    syllabus TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Achievements table
CREATE TABLE IF NOT EXISTS achievements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    student_name VARCHAR(100) NOT NULL,
    achievement_date DATE NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Events table
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    event_date DATE NOT NULL,
    event_type ENUM('Workshop', 'Seminar', 'Field Visit', 'Conference', 'Other') NOT NULL,
    venue VARCHAR(200) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Marquee table
CREATE TABLE IF NOT EXISTS marquee (
    id INT AUTO_INCREMENT PRIMARY KEY,
    text TEXT NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default admin (username: admin, password: admin123)
INSERT INTO admin (username, password, email) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@dsdepartment.edu');

-- Insert sample faculty
INSERT INTO faculty (name, designation, qualification, specialization, experience, email, phone) VALUES
('Dr. Jane Smith', 'Associate Professor', 'Ph.D. in Computer Science', 'Big Data Analytics', '12 Years', 'jane.smith@dsdepartment.edu', '+91 9876543211');

-- Insert sample HOD
INSERT INTO hod (name, designation, qualification, specialization, experience, email, phone, bio) VALUES
('Dr. John Doe', 'Professor & Head of Department', 'Ph.D. in Data Science', 'Machine Learning, Deep Learning', '15 Years', 'john.doe@dsdepartment.edu', '+91 9876543210', 'Dr. John Doe is the Head of the Department of CSE (Data Science) with over 15 years of experience in teaching and research. His expertise lies in machine learning and deep learning applications.');

-- Insert sample courses
INSERT INTO courses (semester, title, code, credits, syllabus) VALUES
(3, 'Data Structures and Algorithms', 'DS301', 4, 'Introduction to data structures, algorithms, complexity analysis, arrays, linked lists, stacks, queues, trees, graphs, sorting and searching algorithms.'),
(4, 'Database Management Systems', 'DS401', 4, 'Database concepts, ER model, relational model, SQL, normalization, transaction processing, concurrency control, database security.');

-- Insert sample achievements
INSERT INTO achievements (title, description, student_name, achievement_date) VALUES
('Best Paper Award', 'Won first place in National Level Technical Paper Presentation', 'Rahul Sharma', '2023-11-15'),
('Hackathon Winners', 'Secured 1st place in Inter-College Hackathon', 'Team Data Wizards', '2023-10-20');

-- Insert sample events
INSERT INTO events (title, description, event_date, event_type, venue) VALUES
('Data Science Workshop', 'Hands-on workshop on Machine Learning with Python', '2024-01-15', 'Workshop', 'Seminar Hall, Block A'),
('Industrial Visit to Tech Park', 'Visit to leading tech companies to understand industry practices', '2024-02-10', 'Field Visit', 'Tech Park, City');

-- Insert sample marquee
INSERT INTO marquee (text) VALUES
('<a href="courses.php">Explore Our Courses</a> | <a href="events.php">Check Upcoming Events</a> | <a href="achievements.php">View Student Achievements</a>');

-- Table to store schemes/links per semester (managed from admin panel)
CREATE TABLE IF NOT EXISTS course_schemes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    semester INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    url VARCHAR(1000) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table to store homepage slideshow images
CREATE TABLE IF NOT EXISTS slideshow_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    filename VARCHAR(255) NOT NULL,
    caption VARCHAR(255) DEFAULT NULL,
    link VARCHAR(1000) DEFAULT NULL,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);