CREATE DATABASE student_db;
USE student_db;

CREATE TABLE students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50),
    roll_no VARCHAR(20),
    course VARCHAR(50),
    is_deleted TINYINT(1) NOT NULL DEFAULT 0
);
