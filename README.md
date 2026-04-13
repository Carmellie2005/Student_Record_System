# Student Record System

A native PHP + MySQLi web application for managing student records with secure authentication and full CRUD functionality.

## Project Description

This project is a simple, database-driven Student Record System built using plain PHP and MySQL.  
Users can register, log in, and manage student data (create, read, update, delete) through a clean interface.

## Features

- User registration and login using PHP sessions
- Logout functionality
- CSRF protection for form submissions
- Prepared statements (`mysqli`) to help prevent SQL injection
- Add student records
- View student details
- Edit student records (modal on the landing page)
- Delete student records
- Responsive layout (table and form side-by-side on desktop)

## Tech Stack

- PHP (native/plain PHP)
- MySQL
- MySQLi extension
- HTML/CSS/JavaScript

## Project Structure

- `index.php` - landing page, add form, student table, edit modal
- `view.php` - student detail page
- `create_student.php` - create student action
- `update_student.php` - update student action
- `delete_student.php` - delete student action
- `login.php`, `login_process.php`, `logout.php` - authentication flow
- `register.php`, `register_process.php` - user registration flow
- `config/database.php` - database connection config
- `config/auth.php` - session/auth helper functions
- `database/setup.sql` - database and table setup script

## Setup Instructions

1. Place the project in your web root (example: `C:\laragon\www\activity`).
2. Create/import the database schema by running `database/setup.sql`.
3. Update DB credentials in `config/database.php` if needed.
4. Start Apache and MySQL (Laragon or your preferred stack).
5. Open the app in your browser:
   - `http://localhost/activity/login.php`

## Default Account

- Username: `admin`
- Password: `admin123`

You can also create a new account from the registration page.
