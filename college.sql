-- Create database (you can change the name if needed)
CREATE DATABASE IF NOT EXISTS college;
USE college;

-- Admin table
CREATE TABLE `admin` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
);

-- Insert default admin (username = admin, password = admin123)
INSERT INTO `admin` (username, password)
VALUES ('admin', MD5('admin123'));

-- Notices table
CREATE TABLE `notices` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `notice_date` DATE NOT NULL,
  `notice_title` VARCHAR(255) NOT NULL,
  `notice_file` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
);
