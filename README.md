### Hospital Management System
A comprehensive, full-featured Hospital Management System designed to streamline the management of patient records, appointments, billing, and staff information. This system enhances operational efficiency and improves data accessibility for healthcare providers.

## Features
1. Patient registration and record management
2. Doctor and staff management
3. Appointment scheduling system
4. Billing and invoice generation
5. User-friendly interface for ease of use
6. Backend integration with MySQL for persistent data storage

## Prerequisites
1. Before running the project, ensure the following software is installed on your system:
2. XAMPP (Apache server and MySQL database)
3. MySQL (included with XAMPP)

## How to Run
1. Clone or download this repository.
2. Open the project folder in Visual Studio Code (or any preferred code editor).
3. Start XAMPP and ensure both Apache and MySQL services are running.
4. Import the database file (e.g., hospital.sql) into phpMyAdmin (usually accessible at http://   localhost/phpmyadmin).
5. Open Front.html in your browser using the path:
http://localhost/your-folder-name/Front.html

## Folder Structure (Optional)
bash
Copy
Edit
Hospital-Management-System/
│
├── php/                # Backend PHP scripts
├── Front.html          # Entry point (main UI)
├── HMS.sql        # Database file
└── README.md           # Project documentation

## Notes
1. Ensure all PHP and HTML files are placed inside the htdocs directory of XAMPP.
2. Customize database credentials in PHP files if needed (e.g., username/password).