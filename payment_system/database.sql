CREATE DATABASE IF NOT EXISTS college_website;
USE college_website;

CREATE TABLE form_fillup (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id VARCHAR(50),
  registration_no VARCHAR(50),
  full_name VARCHAR(100),
  department VARCHAR(100),
  session VARCHAR(50),
  semester VARCHAR(50),
  email VARCHAR(100),
  phone VARCHAR(20),
  photo VARCHAR(255),
  exam_type VARCHAR(50),
  subject_list TEXT,
  exam_year INT,
  payment_method VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
