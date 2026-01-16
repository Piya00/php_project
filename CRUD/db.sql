-- Create database
CREATE DATABASE IF NOT EXISTS ems;
USE ems;

-- Employees table
CREATE OR REPLACE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,    -- Sn
    emp_id VARCHAR(10) UNIQUE NOT NULL,   -- Employee ID
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    department ENUM('IT','HR','Finance','Admin','Others') NOT NULL,
    position ENUM('Software Engineer','Manager','Analyst','Intern','Others') NOT NULL,
    status ENUM('Active','In Leave','Inactive') NOT NULL DEFAULT 'Active'
);

-- Users table for login (Admin & Employee)
CREATE OR REPLACE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    emp_id VARCHAR(10) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('Admin','Employee') NOT NULL DEFAULT 'Employee'
);


