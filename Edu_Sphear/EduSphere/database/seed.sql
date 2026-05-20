-- EduSphere ERP Demo/Seed Data
USE edusphere_db;

-- Sample Academic Years
INSERT INTO academic_years (name, start_date, end_date, is_current) VALUES
('2024-2025', '2024-06-01', '2025-05-31', 0),
('2025-2026', '2025-06-01', '2026-05-31', 1);

-- Sample Classes
INSERT INTO classes (academic_year_id, name, section, code) VALUES
(2, 'Grade 1', 'A', 'GR1-A'),
(2, 'Grade 1', 'B', 'GR1-B'),
(2, 'Grade 2', 'A', 'GR2-A'),
(2, 'Grade 3', 'A', 'GR3-A'),
(2, 'Grade 4', 'A', 'GR4-A'),
(2, 'Grade 5', 'A', 'GR5-A'),
(2, 'Grade 6', 'A', 'GR6-A'),
(2, 'Grade 7', 'A', 'GR7-A'),
(2, 'Grade 8', 'A', 'GR8-A'),
(2, 'Grade 9', 'A', 'GR9-A'),
(2, 'Grade 10', 'A', 'GR10-A'),
(2, 'Grade 11', 'Science', 'GR11-SCI'),
(2, 'Grade 11', 'Commerce', 'GR11-COM'),
(2, 'Grade 12', 'Science', 'GR12-SCI'),
(2, 'Grade 12', 'Commerce', 'GR12-COM');

-- Sample Subjects
INSERT INTO subjects (class_id, name, code, type) VALUES
(NULL, 'Mathematics', 'MATH', 'core'),
(NULL, 'English Language', 'ENG', 'core'),
(NULL, 'Science', 'SCI', 'core'),
(NULL, 'Social Studies', 'SST', 'core'),
(NULL, 'Physics', 'PHY', 'core'),
(NULL, 'Chemistry', 'CHEM', 'core'),
(NULL, 'Biology', 'BIO', 'core'),
(NULL, 'Computer Science', 'CS', 'core'),
(NULL, 'History', 'HIST', 'core'),
(NULL, 'Geography', 'GEO', 'core'),
(NULL, 'Economics', 'ECO', 'core'),
(NULL, 'Art & Craft', 'ART', 'co-curricular'),
(NULL, 'Physical Education', 'PE', 'co-curricular'),
(NULL, 'Music', 'MUS', 'co-curricular'),
(NULL, 'French', 'FRE', 'language');

-- Sample Holidays
INSERT INTO holidays (academic_year_id, name, date, type) VALUES
(2, 'New Year', '2026-01-01', 'public'),
(2, 'Martin Luther King Jr. Day', '2026-01-19', 'public'),
(2, 'Presidents Day', '2026-02-16', 'public'),
(2, 'Spring Break', '2026-03-16', 'break'),
(2, 'Spring Break', '2026-03-17', 'break'),
(2, 'Spring Break', '2026-03-18', 'break'),
(2, 'Spring Break', '2026-03-19', 'break'),
(2, 'Spring Break', '2026-03-20', 'break'),
(2, 'Memorial Day', '2026-05-25', 'public'),
(2, 'Independence Day', '2026-07-04', 'public'),
(2, 'Labor Day', '2026-09-07', 'public'),
(2, 'Thanksgiving Break', '2026-11-26', 'break'),
(2, 'Thanksgiving Break', '2026-11-27', 'break'),
(2, 'Winter Break Start', '2026-12-21', 'break'),
(2, 'Christmas Day', '2026-12-25', 'public');

-- Sample Time Slots
INSERT INTO time_slots (name, start_time, end_time, is_break, sort_order) VALUES
('Period 1', '08:00:00', '08:45:00', 0, 1),
('Period 2', '08:45:00', '09:30:00', 0, 2),
('Period 3', '09:30:00', '10:15:00', 0, 3),
('Break', '10:15:00', '10:30:00', 1, 4),
('Period 4', '10:30:00', '11:15:00', 0, 5),
('Period 5', '11:15:00', '12:00:00', 0, 6),
('Lunch', '12:00:00', '12:45:00', 1, 7),
('Period 6', '12:45:00', '13:30:00', 0, 8),
('Period 7', '13:30:00', '14:15:00', 0, 9),
('Period 8', '14:15:00', '15:00:00', 0, 10);

-- Sample Fee Categories
INSERT INTO fee_categories (name, description, sort_order) VALUES
('Tuition Fee', 'Standard tuition fee', 1),
('Admission Fee', 'One-time admission fee', 2),
('Examination Fee', 'Annual examination fee', 3),
('Library Fee', 'Library membership fee', 4),
('Sports Fee', 'Sports and activities fee', 5),
('Transport Fee', 'School transport fee', 6),
('Laboratory Fee', 'Science lab fee', 7),
('Computer Fee', 'Computer lab fee', 8),
('Development Fee', 'Infrastructure development fee', 9),
('Miscellaneous', 'Other charges', 10);

-- Sample Grade System
INSERT INTO grade_system (grade, min_percentage, max_percentage, grade_point) VALUES
('A+', 95.00, 100.00, 4.0),
('A', 90.00, 94.99, 3.7),
('A-', 85.00, 89.99, 3.3),
('B+', 80.00, 84.99, 3.0),
('B', 75.00, 79.99, 2.7),
('B-', 70.00, 74.99, 2.3),
('C+', 65.00, 69.99, 2.0),
('C', 60.00, 64.99, 1.7),
('C-', 55.00, 59.99, 1.3),
('D+', 50.00, 54.99, 1.0),
('D', 45.00, 49.99, 0.7),
('F', 0.00, 44.99, 0.0);

-- Sample CMS Pages
INSERT INTO cms_pages (title, slug, content, status, created_by) VALUES
('About Us', 'about-us', '<h2>Welcome to EduSphere</h2><p>EduSphere is a premier educational institution committed to excellence in education. We provide a nurturing environment that fosters academic growth, creativity, and character development.</p>', 'published', 1),
('Admissions', 'admissions', '<h2>Admission Process</h2><p>We welcome applications from students who are eager to learn and grow. Our admission process is designed to identify and nurture talent.</p>', 'published', 1),
('Contact Us', 'contact-us', '<h2>Get In Touch</h2><p>We would love to hear from you. Reach out to us for any inquiries about admissions, programs, or partnerships.</p>', 'published', 1),
('Vision & Mission', 'vision-mission', '<h2>Our Vision</h2><p>To be a globally recognized institution that nurtures future leaders and innovators.</p><h2>Our Mission</h2><p>To provide quality education that empowers students with knowledge, skills, and values.</p>', 'published', 1);
