# College Event Management System (Beginner PHP & MySQL Project)

A simple, beginner-friendly dynamic web application built with **HTML**, **CSS**, **PHP (MySQLi)**, and **MySQL** for XAMPP.

## Files Overview
- `db.php` — Database connection + automatic creation of `college_events` database, tables, and sample data.
- `database.sql` — SQL file you can also import in phpMyAdmin.
- `header.php` / `footer.php` / `style.css` — Shared navigation bar, footer, and clean styling.
- `index.php` — Home page displaying events with category filter (`Academic`, `Technical`, `Cultural`, `Extracurricular`) and search.
- `event_details.php` — Event description, date, time, venue, participation guidelines, and online registration button.
- `register.php` / `login.php` / `logout.php` — Student registration and login/logout.
- `dashboard.php` / `profile.php` — Student dashboard (view/cancel registrations) and profile management.
- `admin.php` / `admin_registrations.php` / `admin_students.php` — Admin dashboard to add/edit/delete events, manage event registrations, and view/delete student records.

## How to Run in XAMPP
1. Open **XAMPP Control Panel** and click **Start** on **Apache** and **MySQL**.
2. Open your browser and go to `http://localhost/colllage/`.
3. Tables and sample data are created automatically on the first visit (or you can import `database.sql` in `http://localhost/phpmyadmin`).

## Demo Accounts
- **Student:** `rahul@college.edu` / `student123`
- **Admin:** `admin@college.edu` / `admin123`
