CREATE DATABASE college_db;

USE college_db;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name_en VARCHAR(100) NOT NULL,
    full_name_bn VARCHAR(100) NOT NULL,
    dob DATE,
    student_id VARCHAR(50),
    religion VARCHAR(50),
    blood_group VARCHAR(10),
    gender VARCHAR(20),
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20),
    profile_pic VARCHAR(255),
    father_name VARCHAR(100),
    mother_name VARCHAR(100),
    present_address TEXT,
    permanent_address TEXT,
    education_level VARCHAR(50),
    department VARCHAR(100),
    session VARCHAR(20),
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);