# Registration Form (Simple)

A  registration form using **HTML, CSS, JavaScript (jQuery)** and **PHP**.  
Submissions are saved to a MySQL database and a  confirmation page is shown.

## Prerequisites
- XAMPP (or any Apache + PHP + MySQL stack)
- A browser

## Setup (step-by-step)

1. Put the project folder into your web server folder  
   - For XAMPP: copy `Registration_Form` to `C:\xampp\htdocs\`

2. Start services  
   - Open XAMPP Control Panel → **Start** Apache and MySQL

3. Create the database and table  
   - Open: `http://localhost/phpmyadmin`  
   - Create database named: `registration_db`  
   - Run this SQL (in phpMyAdmin → SQL tab):
     ```sql
     CREATE TABLE registrations (
       id INT AUTO_INCREMENT PRIMARY KEY,
       fullname VARCHAR(150) NOT NULL,
       email VARCHAR(150) NOT NULL,
       phone VARCHAR(20),
       course VARCHAR(100),
       comments TEXT,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
     );
     ```

4. Update database credentials  
   - Open `db_config.php` and set:
     ```php
     $db_host = 'localhost';
     $db_user = 'root';
     $db_pass = '';       // XAMPP default is empty
     $db_name = 'registration_db';
     ```

5. Open the app in your browser  
   - Visit: `http://localhost/Registration_Form/index.html`  
   - Fill the form and click **Submit**


