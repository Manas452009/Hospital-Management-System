create database hospital;
use hospital;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'doctor', 'patient') NOT NULL
);
INSERT INTO users (username, password, role) VALUES ('Manas', '1122', 'admin');
select * from us;

select * from users;
CREATE TABLE us (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);
select * from us;
CREATE TABLE admin (
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);
INSERT INTO  (username, password,email) VALUES ('Ma', '00','mana@123');
CREATE TABLE doctor (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email varchar(255) NOT NULL,
    specialization varchar (255) NOT NULL,
    phone int(10) NOT NULL
);
DROP TABLE appointments;
desc doctor;
select * from admin;
select * from doctor;
CREATE TABLE patient (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email varchar(255) NOT NULL,
    age int (255) NOT NULL,
    phone int(10) NOT NULL,
     gender ENUM('Male', 'Female', 'Other') NOT NULL
);
desc appointments;
select * from patient;
select * from appointments;
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_username varchar (100),
    doctor_username varchar (100),
    appointment_date DATE,
    appointment_time TIME,
    status ENUM('Pending', 'Accepted', 'Rejected') DEFAULT 'Pending',
    FOREIGN KEY (patient_username) REFERENCES patient(username),
    FOREIGN KEY (doctor_username) REFERENCES doctor(username)
);
INSERT INTO  appointments (patient_id,doctor_id,appointment_data,appointment_time,status) VALUES ('la', 'ku','20/11/24',05,Accepted);
UPDATE doctor SET specialization = "surgen" WHERE phone = 1234567; 
ALTER TABLE doctor AUTO_INCREMENT = 1;
CREATE TABLE prescriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_username VARCHAR(255) NOT NULL,
    doctor_username VARCHAR(255) NOT NULL,
    diseases TEXT NOT NULL,
    medicines TEXT NOT NULL,
    age INT NOT NULL,
    weight FLOAT NOT NULL,
    health_notes TEXT,
    UNIQUE (patient_username, doctor_username)
);
select * from prescriptions;
UPDATE patient
SET username = 'ram'
WHERE age = 34;
