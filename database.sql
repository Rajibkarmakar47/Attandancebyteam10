CREATE DATABASE attendance_system;
USE attendance_system;
CREATE TABLE students(
student_id INT AUTO_INCREMENT PRIMARY KEY,
roll_no VARCHAR(20) UNIQUE,
name VARCHAR(100),
email VARCHAR(100),
semester INT,
department VARCHAR(100)
);
CREATE TABLE teachers(
teacher_id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
email VARCHAR(100),
phone VARCHAR(15)
);
CREATE TABLE attendance(
attendance_id INT AUTO_INCREMENT PRIMARY KEY,
student_id INT,
subject_id INT,
attendance_date DATE,
status ENUM('Present','Absent')
);
CREATE TABLE attendance_session (
    session_id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_name VARCHAR(100),
    class_name VARCHAR(50),
    subject_name VARCHAR(100),
    attendance_date DATE
);