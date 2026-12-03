<?php
$pageTitle = "Event Details";
include "header.php";

$eventId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = mysqli_prepare($conn, "SELECT * FROM events WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $eventId);
mysqli_stmt_execute($stmt);
$event = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$event) {
    echo "<div class='alert alert-error'>Event not found. <a href='index.php'>Back to Home</a></div>";
    include "footer.php";
    exit;
}

// Count active registrations
$countStmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM registrations WHERE event_id = ? AND status != 'Cancelled'");
mysqli_stmt_bind_param($countStmt, "i", $eventId);
mysqli_stmt_execute($countStmt);
$regCount = (int)mysqli_fetch_assoc(mysqli_stmt_get_result($countStmt))['total'];

// Check if logged-in student is already registered
$myReg = null;
if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'student') {
    $uid = (int)$_SESSION['user_id'];
    $chk = mysqli_prepare($conn, "SELECT * FROM registrations WHERE event_id = ? AND user_id = ?");
    mysqli_stmt_bind_param($chk, "ii", $eventId, $uid);
    mysqli_stmt_execute($chk);
    $myReg = mysqli_fetch_assoc(mysqli_stmt_get_result($chk));
}

// Handle Register / Cancel form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id']) && $_SESSION['role'] === 'student') {
    $uid = (int)$_SESSION['user_id'];
    $action = $_POST['action'] ?? '';

    if ($action === 'register') {
        if ($event['status'] === 'Completed' || $event['status'] === 'Cancelled') {
            $_SESSION['msg'] = "Registrations are closed for this event.";
            $_SESSION['msg_type'] = "error";
        } elseif ($regCount >= (int)$event['max_seats']) {
            $_SESSION['msg'] = "Sorry, all seats for this event are full.";
            $_SESSION['msg_type'] = "error";
        } elseif ($myReg && $myReg['status'] !== 'Cancelled') {
            $_SESSION['msg'] = "You are already registered for this event.";
            $_SESSION['msg_type'] = "info";
        } else {
            if ($myReg && $myReg['status'] === 'Cancelled') {
                $upd = mysqli_prepare($conn, "UPDATE registrations SET status = 'Confirmed' WHERE id = ?");
                mysqli_stmt_bind_param($upd, "i", $myReg['id']);
                mysqli_stmt_execute($upd);
            } else {
                $ins = mysqli_prepare($conn, "INSERT INTO registrations (event_id, user_id, status) VALUES (?, ?, 'Confirmed')");
                mysqli_stmt_bind_param($ins, "ii", $eventId, $uid);
                mysqli_stmt_execute($ins);
            }
            $_SESSION['msg'] = "Successfully registered for " . $event['title'] . "!";
            $_SESSION['msg_type'] = "success";
        }
    } elseif ($action === 'cancel' && $myReg) {
        $upd = mysqli_prepare($conn, "UPDATE registrations SET status = 'Cancelled' WHERE id = ?");
        mysqli_stmt_bind_param($upd, "i", $myReg['id']);
        mysqli_stmt_execute($upd);
        $_SESSION['msg'] = "Your registration has been cancelled.";
        $_SESSION['msg_type'] = "info";
    }

    header("Location: event_details.php?id=" . $eventId);
    exit;
}
?>

<p style="margin: 20px 0 10px;"><a href="index.php">&larr; Back to All Events</a></p>

<div class="card">
    <span class="badge"><?php echo htmlspecialchars($event['category']); ?></span>
    <span class="badge badge-success"><?php echo htmlspecialchars($event['status']); ?></span>

    <h1 style="margin: 12px 0;"><?php echo htmlspecialchars($event['title']); ?></h1>

    <div class="event-info" style="background:#f8fafc;padding:15px;border-radius:6px;border:1px solid #e2e8f0;">
        <strong>Date:</strong> <?php echo htmlspecialchars($event['event_date']); ?> &nbsp;|&nbsp;
        <strong>Time:</strong> <?php echo htmlspecialchars($event['event_time']); ?> &nbsp;|&nbsp;
        <strong>Venue:</strong> <?php echo htmlspecialchars($event['venue']); ?><br>
        <strong>Seats Filled:</strong> <?php echo $regCount; ?> / <?php echo (int)$event['max_seats']; ?>
    </div>

    <h3 style="margin: 18px 0 6px;">Event Description</h3>
    <p style="margin-bottom: 16px;"><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>

    <h3 style="margin: 18px 0 6px;">Participation Guidelines</h3>
    <p style="margin-bottom: 20px;"><?php echo nl2br(htmlspecialchars($event['guidelines'])); ?></p>

    <hr style="border:none;border-top:1px solid #e2e8f0;margin:20px 0;">

    <?php if (!isset($_SESSION['user_id'])): ?>
        <p style="margin-bottom: 10px;">Want to participate? Please login with your student account to register online.</p>
        <a href="login.php" class="btn">Login to Register</a>
        <a href="register.php" class="btn btn-secondary">New Student? Register Here</a>

    <?php elseif ($_SESSION['role'] === 'admin'): ?>
        <p>You are logged in as <strong>Admin</strong>. <a href="admin_registrations.php?event_id=<?php echo $eventId; ?>">View registered students for this event</a>.</p>

    <?php else: ?>
        <?php if ($myReg && $myReg['status'] !== 'Cancelled'): ?>
            <p style="margin-bottom: 12px;">
                <strong>Registration Status:</strong>
                <span class="badge badge-success"><?php echo htmlspecialchars($myReg['status']); ?></span>
            </p>
            <form method="post" style="display:inline;">
                <input type="hidden" name="action" value="cancel">
                <button type="submit" class="btn btn-danger" onclick="return confirm('Cancel your registration?');">Cancel Registration</button>
            </form>
            <a href="dashboard.php" class="btn btn-secondary">View in My Dashboard</a>
        <?php else: ?>
            <form method="post">
                <input type="hidden" name="action" value="register">
                <button type="submit" class="btn btn-success">Register Online for This Event</button>
            </form>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include "footer.php"; ?>
