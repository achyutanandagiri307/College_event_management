<?php
$pageTitle = "Login";
include "header.php";

if (isset($_SESSION['user_id'])) {
    header("Location: " . ($_SESSION['role'] === 'admin' ? 'admin.php' : 'dashboard.php'));
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = "Please enter both email and password.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = (int)$user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role']      = $user['role'];

            $_SESSION['msg'] = "Welcome back, " . $user['name'] . "!";
            $_SESSION['msg_type'] = "success";

            header("Location: " . ($user['role'] === 'admin' ? 'admin.php' : 'dashboard.php'));
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>

<div class="form-box">
    <h2>Login (Student / Admin)</h2>

    <?php if ($error !== ""): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" action="login.php">
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="you@college.edu" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" class="btn" style="width:100%;">Login</button>
    </form>

    <div style="margin-top:18px; padding:12px; background:#f8fafc; border:1px dashed #cbd5e1; border-radius:6px; font-size:13px;">
        <strong>Demo Login Credentials:</strong><br>
        Student: <code>rahul@college.edu</code> / <code>student123</code><br>
        Admin: <code>admin@college.edu</code> / <code>admin123</code>
    </div>

    <p style="margin-top:14px; text-align:center; font-size:14px;">
        New student? <a href="register.php">Register here</a>
    </p>
</div>

<?php include "footer.php"; ?>
