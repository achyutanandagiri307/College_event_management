<?php
$pageTitle = "Student Registration";
include "header.php";

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name       = trim($_POST['name'] ?? '');
    $roll_no    = strtoupper(trim($_POST['roll_no'] ?? ''));
    $email      = strtolower(trim($_POST['email'] ?? ''));
    $department = trim($_POST['department'] ?? '');
    $year       = trim($_POST['year'] ?? '');
    $phone      = trim($_POST['phone'] ?? '');
    $password   = $_POST['password'] ?? '';

    if ($name === '' || $roll_no === '' || $email === '' || $department === '' || $year === '' || $password === '') {
        $error = "Please fill in all required fields.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        // Check if email already exists
        $chk = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($chk, "s", $email);
        mysqli_stmt_execute($chk);
        $res = mysqli_stmt_get_result($chk);

        if (mysqli_num_rows($res) > 0) {
            $error = "This email is already registered.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "INSERT INTO users (name, roll_no, email, department, year, phone, password, role) VALUES (?, ?, ?, ?, ?, ?, ?, 'student')");
            mysqli_stmt_bind_param($stmt, "sssssss", $name, $roll_no, $email, $department, $year, $phone, $hashed);

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['msg'] = "Registration successful! Please login with your email and password.";
                $_SESSION['msg_type'] = "success";
                header("Location: login.php");
                exit;
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>

<div class="form-box">
    <h2>Student Registration</h2>

    <?php if ($error !== ""): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" action="register.php">
        <div class="form-group">
            <label>Full Name *</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label>Roll Number / Student ID *</label>
            <input type="text" name="roll_no" placeholder="e.g., CS202501" value="<?php echo htmlspecialchars($_POST['roll_no'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label>College Email *</label>
            <input type="email" name="email" placeholder="you@college.edu" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label>Department *</label>
            <select name="department" required>
                <option value="">-- Select Department --</option>
                <option value="Computer Science">Computer Science</option>
                <option value="Electronics">Electronics</option>
                <option value="Mechanical">Mechanical</option>
                <option value="Civil">Civil</option>
                <option value="Business Administration">Business Administration</option>
            </select>
        </div>

        <div class="form-group">
            <label>Academic Year *</label>
            <select name="year" required>
                <option value="">-- Select Year --</option>
                <option value="1st Year">1st Year</option>
                <option value="2nd Year">2nd Year</option>
                <option value="3rd Year">3rd Year</option>
                <option value="4th Year">4th Year</option>
            </select>
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label>Password (min 6 characters) *</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" class="btn btn-success" style="width:100%;">Register Account</button>
    </form>

    <p style="margin-top:15px; text-align:center; font-size:14px;">
        Already have an account? <a href="login.php">Login here</a>
    </p>
</div>

<?php include "footer.php"; ?>
