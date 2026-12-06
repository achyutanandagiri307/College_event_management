<?php
$pageTitle = "My Profile";
include "header.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

$uid = (int)$_SESSION['user_id'];
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name       = trim($_POST['name'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $year       = trim($_POST['year'] ?? '');
    $phone      = trim($_POST['phone'] ?? '');
    $newPass    = $_POST['new_password'] ?? '';

    if ($name === '' || $department === '' || $year === '') {
        $error = "Name, Department, and Year are required.";
    } else {
        $upd = mysqli_prepare($conn, "UPDATE users SET name = ?, department = ?, year = ?, phone = ? WHERE id = ?");
        mysqli_stmt_bind_param($upd, "ssssi", $name, $department, $year, $phone, $uid);
        mysqli_stmt_execute($upd);

        // Optional password update if entered
        if ($newPass !== '') {
            if (strlen($newPass) < 6) {
                $error = "New password must be at least 6 characters.";
            } else {
                $hashed = password_hash($newPass, PASSWORD_DEFAULT);
                $pUpd = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");
                mysqli_stmt_bind_param($pUpd, "si", $hashed, $uid);
                mysqli_stmt_execute($pUpd);
            }
        }

        if ($error === '') {
            $_SESSION['user_name'] = $name;
            $_SESSION['msg'] = "Profile updated successfully!";
            $_SESSION['msg_type'] = "success";
            header("Location: profile.php");
            exit;
        }
    }
}

$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $uid);
mysqli_stmt_execute($stmt);
$student = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>

<div class="form-box">
    <h2>Edit My Student Profile</h2>

    <?php if ($error !== ""): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" action="profile.php">
        <div class="form-group">
            <label>Roll Number (Cannot change)</label>
            <input type="text" value="<?php echo htmlspecialchars($student['roll_no']); ?>" disabled>
        </div>

        <div class="form-group">
            <label>Email Address (Cannot change)</label>
            <input type="email" value="<?php echo htmlspecialchars($student['email']); ?>" disabled>
        </div>

        <div class="form-group">
            <label>Full Name *</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required>
        </div>

        <div class="form-group">
            <label>Department *</label>
            <select name="department" required>
                <?php
                $depts = ['Computer Science', 'Electronics', 'Mechanical', 'Civil', 'Business Administration'];
                foreach ($depts as $d):
                    $sel = ($student['department'] === $d) ? 'selected' : '';
                ?>
                    <option value="<?php echo $d; ?>" <?php echo $sel; ?>><?php echo $d; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Academic Year *</label>
            <select name="year" required>
                <?php
                $years = ['1st Year', '2nd Year', '3rd Year', '4th Year'];
                foreach ($years as $y):
                    $sel = ($student['year'] === $y) ? 'selected' : '';
                ?>
                    <option value="<?php echo $y; ?>" <?php echo $sel; ?>><?php echo $y; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($student['phone'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label>New Password (Leave blank to keep current password)</label>
            <input type="password" name="new_password" placeholder="Optional">
        </div>

        <button type="submit" class="btn btn-success">Save Changes</button>
        <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </form>
</div>

<?php include "footer.php"; ?>
