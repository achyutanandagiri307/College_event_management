<?php
// Start session and connect to database
if (session_status() === PHP_SESSION_NONE) {
    $savePath = session_save_path();
    if ($savePath === '' || !is_dir($savePath) || !is_writable($savePath)) {
        $localSess = __DIR__ . '/sessions';
        if (!is_dir($localSess)) {
            mkdir($localSess, 0775, true);
        }
        session_save_path($localSess);
    }
    session_start();
}
require_once __DIR__ . '/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . " - " : ""; ?>College Event Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a href="index.php" class="logo">College Event Portal</a>

        <div class="nav-links">
            <a href="index.php">Home / Events</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="admin.php">Manage Events</a>
                    <a href="admin_registrations.php">Registrations</a>
                    <a href="admin_students.php">Students</a>
                <?php else: ?>
                    <a href="dashboard.php">My Dashboard</a>
                    <a href="profile.php">My Profile</a>
                <?php endif; ?>

                <span class="nav-user">Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Student Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container">
    <?php if (isset($_SESSION['msg'])): ?>
        <div class="alert alert-<?php echo htmlspecialchars($_SESSION['msg_type'] ?? 'info'); ?>">
            <?php
            echo htmlspecialchars($_SESSION['msg']);
            unset($_SESSION['msg'], $_SESSION['msg_type']);
            ?>
        </div>
    <?php endif; ?>
