CREATE DATABASE ResultManagement;

USE ResultManagement;

CREATE TABLE Results (
    ResultID INT AUTO_INCREMENT PRIMARY KEY,
    StudentID VARCHAR(20),
    Name VARCHAR(100),
    Semester INT,
    Subject1 INT,
    Subject2 INT,
    Subject3 INT,
    Subject4 INT,
    Subject5 INT,
    TotalMarks INT,
    Percentage FLOAT,
    Class VARCHAR(50)
);

CREATE TABLE Users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    StudentID VARCHAR(20),
    password VARCHAR(255),
    role ENUM('student','admin')
);