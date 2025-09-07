-- Timetable Generator Database Schema (No Classrooms)
-- Created: 2025-09-06

CREATE DATABASE IF NOT EXISTS timetable_db;
USE timetable_db;

-- Semesters
CREATE TABLE semesters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    creationDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Subjects
CREATE TABLE subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    creationDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Teachers
CREATE TABLE teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    creationDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Timeslots
CREATE TABLE timeslots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    day VARCHAR(50) NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL
);

-- Semester-Subject Allocation
CREATE TABLE semester_subject (
    id INT AUTO_INCREMENT PRIMARY KEY,
    semester_id INT,
    subject_id INT,
    allocationDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (semester_id) REFERENCES semesters(id),
    FOREIGN KEY (subject_id) REFERENCES subjects(id)
);

-- Teacher-Subject Allocation
CREATE TABLE teacher_subject (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT,
    subject_id INT,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id),
    FOREIGN KEY (subject_id) REFERENCES subjects(id)
);

-- Timetable Entries
CREATE TABLE timetable (
    id INT AUTO_INCREMENT PRIMARY KEY,
    semester_id INT,
    subject_id INT,
    teacher_id INT,
    timeslot_id INT,
    FOREIGN KEY (semester_id) REFERENCES semesters(id),
    FOREIGN KEY (subject_id) REFERENCES subjects(id),
    FOREIGN KEY (teacher_id) REFERENCES teachers(id),
    FOREIGN KEY (timeslot_id) REFERENCES timeslots(id)
);

-- Admin Table
CREATE TABLE tbladmin (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    AdminName VARCHAR(200),
    UserName VARCHAR(200),
    MobileNumber BIGINT,
    Email VARCHAR(200),
    Password VARCHAR(200),
    AdminRegdate TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
