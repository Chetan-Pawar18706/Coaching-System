# EduHub Coaching System

A PHP/MySQL coaching institute management system built for admin, teacher, and student workflows.

## Introduction

EduHub provides a lightweight platform to manage batches, students, teachers, fees, attendance, and reports. It includes separate portals for administrators, faculty, and learners, built using Bootstrap and PHP.

## Key Features

- Admin dashboard for students, teachers, batches, fees, attendance, and reports
- Teacher dashboard for attendance marking, reporting, and profile management
- Student dashboard for attendance tracking, fee overview, and profile details
- Role-based login for Admin, Teacher, and Student
- Password reset support for Admin, Teacher, and Student accounts
- Responsive front-end experience using Bootstrap 5

## Tech Stack

- PHP 7.x
- MySQL / MariaDB
- HTML, CSS, JavaScript
- Bootstrap 5

## Setup Instructions

1. Place the project directory in your web server root, for example:
   `C:\xampp\htdocs\coaching-system`
2. Start Apache and MySQL from XAMPP.
3. Open phpMyAdmin or MySQL command line and import:
   `database/coaching_system.sql`
4. Verify the connection settings in:
   `includes/db.php`
   - Default values: `localhost`, `root`, password ``, database `coaching_system`
5. Open the app in your browser:
   `http://localhost/coaching-system/`

## Directory Structure

- `index.php` — public landing page
- `auth/` — authentication pages, registration, forgot password, reset password
- `admin/` — admin dashboard and management pages
- `teacher/` — teacher dashboard and attendance pages
- `student/` — student dashboard and profile pages
- `includes/` — shared includes for database connection, auth checks, header/footer
- `assets/` — CSS and static assets
- `database/` — SQL schema and sample data
- `uploads/` — uploaded receipts and student photos

## Notes

- `includes/db.php` includes runtime schema checks for password reset token support.
- `auth/login.php` supports login by role and student access via email or `student_id`.
- Passwords are stored in plain text in the current version; consider migrating to hashed passwords before production.

## Troubleshooting

- If login fails, confirm the database import succeeded and credentials match the sample data.
- If pages redirect to login unexpectedly, verify that sessions are enabled in PHP and `session_start()` is working.
- Use `php -l` to validate PHP files for syntax issues.

## Customization

- Edit styles in `assets/css/`.
- Update front-end content in `index.php` and auth pages.
- Extend functionality by creating new pages under `admin/`, `teacher/`, or `student/`.

## Support

For further development, start with `auth/login.php`, `includes/db.php`, and the auth-check files in `includes/`.
