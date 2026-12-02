<?php
// Simple Database Connection using MySQLi (XAMPP)
mysqli_report(MYSQLI_REPORT_OFF);

$host = "127.0.0.1";
$user = "root";
$pass = "";
$dbname = "college_events";

// 1. Connect to MySQL server
$conn = @mysqli_connect($host, $user, $pass);
if (!$conn) {
    die("
        <div style='font-family:Arial,sans-serif;max-width:520px;margin:60px auto;padding:20px;border:1px solid #f5c2c7;background:#f8d7da;color:#842029;border-radius:8px;'>
            <h2 style='margin-top:0;'>Database Connection Failed</h2>
            <p>Please open <strong>XAMPP Control Panel</strong> and click <strong>Start</strong> on <strong>MySQL</strong>, then refresh this page.</p>
        </div>
    ");
}

// 2. Create database if it does not exist yet, then select it
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `$dbname`");
mysqli_select_db($conn, $dbname);
mysqli_set_charset($conn, "utf8mb4");

// 3. Create tables automatically on first run
mysqli_query($conn, "
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        roll_no VARCHAR(30) DEFAULT NULL,
        email VARCHAR(120) NOT NULL UNIQUE,
        department VARCHAR(80) DEFAULT NULL,
        year VARCHAR(30) DEFAULT NULL,
        phone VARCHAR(20) DEFAULT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('student', 'admin') NOT NULL DEFAULT 'student',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

mysqli_query($conn, "
    CREATE TABLE IF NOT EXISTS events (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(150) NOT NULL,
        category VARCHAR(50) NOT NULL,
        description TEXT NOT NULL,
        guidelines TEXT NOT NULL,
        event_date DATE NOT NULL,
        event_time VARCHAR(50) NOT NULL,
        venue VARCHAR(120) NOT NULL,
        max_seats INT NOT NULL DEFAULT 100,
        status VARCHAR(30) NOT NULL DEFAULT 'Upcoming',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

mysqli_query($conn, "
    CREATE TABLE IF NOT EXISTS registrations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        event_id INT NOT NULL,
        user_id INT NOT NULL,
        status VARCHAR(30) NOT NULL DEFAULT 'Confirmed',
        registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_reg (event_id, user_id),
        FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )
");

// 4. Insert sample data only if users table is empty
$checkUsers = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
$rowUsers = mysqli_fetch_assoc($checkUsers);

if ((int)$rowUsers['total'] === 0) {
    $adminPass = password_hash("admin123", PASSWORD_DEFAULT);
    $studentPass = password_hash("student123", PASSWORD_DEFAULT);

    mysqli_query($conn, "
        INSERT INTO users (name, roll_no, email, department, year, phone, password, role) VALUES
        ('College Admin', NULL, 'admin@college.edu', 'Administration', NULL, '9876500000', '$adminPass', 'admin'),
        ('Rahul Sharma', 'CS202401', 'rahul@college.edu', 'Computer Science', '3rd Year', '9876543210', '$studentPass', 'student'),
        ('Priya Nair', 'EC202405', 'priya@college.edu', 'Electronics', '2nd Year', '9876512345', '$studentPass', 'student')
    ");

    mysqli_query($conn, "
        INSERT INTO events (title, category, description, guidelines, event_date, event_time, venue, max_seats, status) VALUES
        (
            'Campus Tech Hackathon 2026',
            'Technical',
            'A 12-hour coding and project-building event where students work in teams to solve real campus problems.',
            '1. Bring your college ID card.\n2. Teams can have 2 to 4 students.\n3. Carry your own laptop and charger.',
            DATE_ADD(CURDATE(), INTERVAL 5 DAY),
            '09:00 AM - 06:00 PM',
            'Main Auditorium',
            100,
            'Upcoming'
        ),
        (
            'National Seminar on Artificial Intelligence',
            'Academic',
            'Expert guest lecture and paper presentation session on modern AI tools and career opportunities.',
            '1. Formal or semi-formal dress code.\n2. Arrive 15 minutes before the session.\n3. Certificates will be provided.',
            DATE_ADD(CURDATE(), INTERVAL 9 DAY),
            '10:00 AM - 03:00 PM',
            'Seminar Hall B',
            150,
            'Upcoming'
        ),
        (
            'Annual Cultural Fest - Sargam',
            'Cultural',
            'Celebrate music, dance, drama, and art with performances from all college departments.',
            '1. Valid college ID is required at entry.\n2. Performers must register 2 days early.\n3. Follow campus discipline.',
            DATE_ADD(CURDATE(), INTERVAL 14 DAY),
            '04:00 PM - 09:00 PM',
            'Open Air Theatre',
            250,
            'Upcoming'
        ),
        (
            'Inter-Department Badminton Tournament',
            'Extracurricular',
            'Knockout badminton matches for boys and girls singles and doubles categories.',
            '1. Non-marking sports shoes are compulsory.\n2. Bring your own racket.\n3. Report 15 minutes before your match.',
            DATE_ADD(CURDATE(), INTERVAL 18 DAY),
            '03:30 PM - 06:30 PM',
            'Indoor Sports Complex',
            60,
            'Upcoming'
        )
    ");

    // Add one sample registration for Rahul
    mysqli_query($conn, "INSERT INTO registrations (event_id, user_id, status) VALUES (1, 2, 'Confirmed')");
}
?>

