<?php
$pageTitle = "My Dashboard";
include "header.php";

// Only allow logged-in students
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

$uid = (int)$_SESSION['user_id'];

// Handle cancel button from dashboard
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_reg_id'])) {
    $regId = (int)$_POST['cancel_reg_id'];
    $upd = mysqli_prepare($conn, "UPDATE registrations SET status = 'Cancelled' WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($upd, "ii", $regId, $uid);
    mysqli_stmt_execute($upd);
    $_SESSION['msg'] = "Event registration cancelled.";
    $_SESSION['msg_type'] = "info";
    header("Location: dashboard.php");
    exit;
}

// Fetch student details
$uStmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($uStmt, "i", $uid);
mysqli_stmt_execute($uStmt);
$student = mysqli_fetch_assoc(mysqli_stmt_get_result($uStmt));

// Fetch student's event registrations
$rStmt = mysqli_prepare($conn, "
    SELECT r.id AS reg_id, r.status AS reg_status, r.registered_at,
           e.id AS event_id, e.title, e.category, e.event_date, e.event_time, e.venue
    FROM registrations r
    JOIN events e ON e.id = r.event_id
    WHERE r.user_id = ?
    ORDER BY r.registered_at DESC
");
mysqli_stmt_bind_param($rStmt, "i", $uid);
mysqli_stmt_execute($rStmt);
$registrations = mysqli_stmt_get_result($rStmt);
?>

<div class="card" style="margin-top:20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
    <div>
        <h2>Welcome, <?php echo htmlspecialchars($student['name']); ?></h2>
        <p style="color:#475569; font-size:14px;">
            Roll No: <strong><?php echo htmlspecialchars($student['roll_no']); ?></strong> |
            <?php echo htmlspecialchars($student['department']); ?> (<?php echo htmlspecialchars($student['year']); ?>)
        </p>
    </div>
    <div>
        <a href="profile.php" class="btn btn-secondary">Edit Profile</a>
        <a href="index.php" class="btn">Browse Events</a>
    </div>
</div>

<h2 style="margin: 24px 0 12px;">My Event Participation Details</h2>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Event Name</th>
                <th>Category</th>
                <th>Date &amp; Time</th>
                <th>Venue</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($registrations) === 0): ?>
                <tr>
                    <td colspan="6" style="text-align:center; padding:25px;">
                        You have not registered for any events yet. <a href="index.php">Browse events now!</a>
                    </td>
                </tr>
            <?php else: ?>
                <?php while ($row = mysqli_fetch_assoc($registrations)): ?>
                    <tr>
                        <td>
                            <a href="event_details.php?id=<?php echo (int)$row['event_id']; ?>">
                                <strong><?php echo htmlspecialchars($row['title']); ?></strong>
                            </a>
                        </td>
                        <td><span class="badge"><?php echo htmlspecialchars($row['category']); ?></span></td>
                        <td>
                            <?php echo htmlspecialchars($row['event_date']); ?><br>
                            <small style="color:#64748b;"><?php echo htmlspecialchars($row['event_time']); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($row['venue']); ?></td>
                        <td>
                            <?php
                            $badgeClass = 'badge-success';
                            if ($row['reg_status'] === 'Pending') $badgeClass = 'badge-warning';
                            if ($row['reg_status'] === 'Cancelled') $badgeClass = 'badge-danger';
                            ?>
                            <span class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($row['reg_status']); ?></span>
                        </td>
                        <td>
                            <a href="event_details.php?id=<?php echo (int)$row['event_id']; ?>" class="btn btn-secondary btn-sm">View</a>
                            <?php if ($row['reg_status'] !== 'Cancelled' && $row['reg_status'] !== 'Attended'): ?>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="cancel_reg_id" value="<?php echo (int)$row['reg_id']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Cancel this registration?');">Cancel</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include "footer.php"; ?>
