-- Blood Bank Database Schema
-- Yeh file XAMPP/phpMyAdmin me import karne ke liye hai.
-- phpMyAdmin -> Import -> file choose karein -> Go.
-- Ya phir SQL tab khol kar yeh poora content paste kar dein.


-- Donors Table
CREATE TABLE IF NOT EXISTS donors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    blood_group VARCHAR(10) NOT NULL,
    phone VARCHAR(15),
    city VARCHAR(50),
    availability VARCHAR(20) DEFAULT 'Available'
);

-- Hospitals Table
CREATE TABLE IF NOT EXISTS hospitals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    city VARCHAR(50),
    contact_number VARCHAR(15)
);

-- Blood Requests Table
CREATE TABLE IF NOT EXISTS blood_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_name VARCHAR(100) NOT NULL,
    blood_group VARCHAR(10) NOT NULL,
    hospital_name VARCHAR(100),
    contact_number VARCHAR(15),
    status VARCHAR(20) DEFAULT 'Pending'
);

-- Donation History Table
CREATE TABLE IF NOT EXISTS donation_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donor_name VARCHAR(100) NOT NULL,
    donation_date DATE,
    units INT DEFAULT 1
);

-- Sample data taaki dashboard khaali na lage (optional)
INSERT INTO donors (name, blood_group, phone, city, availability) VALUES
('Aamir Khan',   'O+',  '9876543210', 'Srinagar', 'Available'),
('Priya Sharma', 'A+',  '9876500001', 'Jammu',    'Available'),
('Rahul Verma',  'B+',  '9876500002', 'Srinagar', 'Not Available');

INSERT INTO hospitals (name, city, contact_number) VALUES
('SMHS Hospital',  'Srinagar', '0194123456'),
('GMC Jammu',      'Jammu',    '0191123456');
