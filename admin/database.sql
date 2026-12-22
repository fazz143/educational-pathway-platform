-- Database for the Educational Pathway Platform.
-- Import it in phpMyAdmin: create nothing first, open the Import tab and choose this file.

CREATE DATABASE IF NOT EXISTS aero_launch CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aero_launch;

CREATE TABLE university (
  university_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL
);

CREATE TABLE courses (
  course_id INT AUTO_INCREMENT PRIMARY KEY,
  university_id INT NOT NULL,
  level VARCHAR(100),
  study_area VARCHAR(150),
  subject VARCHAR(200) NOT NULL,
  description TEXT,
  duration VARCHAR(100),
  license VARCHAR(150),
  intake VARCHAR(100),
  entry_requirements TEXT,
  apply_now_link VARCHAR(255),
  status VARCHAR(20) NOT NULL DEFAULT 'active',
  FOREIGN KEY (university_id) REFERENCES university(university_id)
);

CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE course_applications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT,
  course_name VARCHAR(200),
  university_name VARCHAR(150),
  name VARCHAR(100),
  email VARCHAR(150),
  country VARCHAR(100),
  contact_no VARCHAR(30),
  gender VARCHAR(20),
  cv_file VARCHAR(255),
  remarks TEXT,
  submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(id)
);

CREATE TABLE career_guidance (
  cg_id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT,
  name VARCHAR(100),
  email VARCHAR(150),
  mobile_number VARCHAR(30),
  consultation_time VARCHAR(50),
  domain VARCHAR(100),
  submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(id)
);

INSERT INTO university (university_id, name) VALUES
  (1, 'Nilai University'),
  (2, 'European Pilot Academy'),
  (3, 'Global College Malta'),
  (4, 'University of Brighton'),
  (5, 'Kingston University'),
  (6, 'Transport and Telecommunication Institute');

-- Demo admin for local testing only: admin@example.com / admin123
INSERT INTO admins (email, password) VALUES
  ('admin@example.com', '$2y$10$ystgcEIauGV5PPaRek3XHeFXLCYi.D9wOsSiQtq5W58p05aLpLWG.');
