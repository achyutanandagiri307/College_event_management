<?php
$pageTitle = "Admin Dashboard";
include "header.php";

// Only allow logged-in admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Delete Event
if (isset($_GET['delete_id'])) {
    $delId = (int)$_GET['delete_id'];
    $del = mysqli_prepare($conn, "DELETE FROM events WHERE id = ?");
    mysqli_stmt_bind_param($del, "i", $delId);
    mysqli_stmt_execute($del);
    $_SESSION['msg'] = "Event deleted successfully.";
    $_SESSION['msg_type'] = "info";
    header("Location: admin.php");
    exit;
}

// Load event for editing if edit_id is provided
$editEvent = null;
if (isset($_GET['edit_id'])) {
    $editId = (int)$_GET['edit_id'];
    $eStmt = mysqli_prepare($conn, "SELECT * FROM events WHERE id = ?");
    mysqli_stmt_bind_param($eStmt, "i", $editId);
    mysqli_stmt_execute($eStmt);
    $editEvent = mysqli_fetch_assoc(mysqli_stmt_get_result($eStmt));
}

// Add or Update Event
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eventId     = (int)($_POST['event_id'] ?? 0);
    $title       = trim($_POST['title'] ?? '');
    $category    = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $guidelines  = trim($_POST['guidelines'] ?? '');
    $event_date  = trim($_POST['event_date'] ?? '');
    $event_time  = trim($_POST['event_time'] ?? '');
    $venue       = trim($_POST['venue'] ?? '');
    $max_seats   = (int)($_POST['max_seats'] ?? 100);
    $status      = trim($_POST['status'] ?? 'Upcoming');

    if ($eventId > 0) {
        $stmt = mysqli_prepare($conn, "UPDATE events SET title=?, category=?, description=?, guidelines=?, event_date=?, event_time=?, venue=?, max_seats=?, status=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "sssssssisi", $title, $category, $description, $guidelines, $event_date, $event_time, $venue, $max_seats, $status, $eventId);
        mysqli_stmt_execute($stmt);
        $_SESSION['msg'] = "Event updated successfully!";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO events (title, category, description, guidelines, event_date, event_time, venue, max_seats, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssssssis", $title, $category, $description, $guidelines, $event_date, $event_time, $venue, $max_seats, $status);
        mysqli_stmt_execute($stmt);
        $_SESSION['msg'] = "New event added successfully!";
    }

    $_SESSION['msg_type'] = "success";
    header("Location: admin.php");
    exit;
}

// Summary counts
$totalEvents   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM events"))['c'];
$totalStudents = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM users WHERE role = 'student'"))['c'];
$totalRegs     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM registrations WHERE status != 'Cancelled'"))['c'];

// Fetch all events
$eventsResult = mysqli_query($conn, "
    SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id AND r.status != 'Cancelled') AS reg_count
    FROM events e
    ORDER BY e.event_date DESC
");
?>

<h1 style="margin-top:24px;">Admin Dashboard</h1>

<div class="stats-row">
    <div class="stat-box">
        <h2><?php echo (int)$totalEvents; ?></h2>
        <p>Total Events</p>
    </div>
    <div class="stat-box">
        <h2><?php echo (int)$totalStudents; ?></h2>
        <p>Registered Students</p>
    </div>
    <div class="stat-box">
        <h2><?php echo (int)$totalRegs; ?></h2>
        <p>Event Registrations</p>
    </div>
</div>

<!-- Add / Edit Event Form -->
<div class="card" style="margin-bottom:28px;">
    <h2 style="margin-bottom:14px;"><?php echo $editEvent ? "Edit Event" : "Add New Event"; ?></h2>
    <form method="post" action="admin.php">
        <?php if ($editEvent): ?>
            <input type="hidden" name="event_id" value="<?php echo (int)$editEvent['id']; ?>">
        <?php endif; ?>

        <div class="grid" style="margin-bottom:0;">
            <div class="form-group">
                <label>Event Title *</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($editEvent['title'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label>Category *</label>
                <select name="category" required>
                    <?php foreach (['Academic', 'Technical', 'Cultural', 'Extracurricular'] as $cat): ?>
                        <option value="<?php echo $cat; ?>" <?php echo (($editEvent['category'] ?? '') === $cat) ? 'selected' : ''; ?>>
                            <?php echo $cat; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Event Date *</label>
                <input type="date" name="event_date" value="<?php echo htmlspecialchars($editEvent['event_date'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label>Time *</label>
                <input type="text" name="event_time" placeholder="e.g., 10:00 AM - 04:00 PM" value="<?php echo htmlspecialchars($editEvent['event_time'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label>Venue *</label>
                <input type="text" name="venue" placeholder="e.g., Main Auditorium" value="<?php echo htmlspecialchars($editEvent['venue'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label>Maximum Seats *</label>
                <input type="number" name="max_seats" min="1" value="<?php echo htmlspecialchars((string)($editEvent['max_seats'] ?? '100')); ?>" required>
            </div>

            <div class="form-group">
                <label>Status *</label>
                <select name="status" required>
                    <?php foreach (['Upcoming', 'Ongoing', 'Completed', 'Cancelled'] as $st): ?>
                        <option value="<?php echo $st; ?>" <?php echo (($editEvent['status'] ?? 'Upcoming') === $st) ? 'selected' : ''; ?>>
                            <?php echo $st; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Description *</label>
            <textarea name="description" required><?php echo htmlspecialchars($editEvent['description'] ?? ''); ?></textarea>
        </div>

        <div class="form-group">
            <label>Participation Guidelines *</label>
            <textarea name="guidelines" required><?php echo htmlspecialchars($editEvent['guidelines'] ?? "1. Bring your college ID card.\n2. Arrive 15 minutes before the event."); ?></textarea>
        </div>

        <button type="submit" class="btn btn-success"><?php echo $editEvent ? "Update Event" : "Add Event"; ?></button>
        <?php if ($editEvent): ?>
            <a href="admin.php" class="btn btn-secondary">Cancel Edit</a>
        <?php endif; ?>
    </form>
</div>

<!-- Events Table -->
<h2 style="margin-bottom:12px;">All College Events</h2>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Date &amp; Venue</th>
                <th>Registrations</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($ev = mysqli_fetch_assoc($eventsResult)): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($ev['title']); ?></strong></td>
                    <td><span class="badge"><?php echo htmlspecialchars($ev['category']); ?></span></td>
                    <td>
                        <?php echo htmlspecialchars($ev['event_date']); ?><br>
                        <small style="color:#64748b;"><?php echo htmlspecialchars($ev['venue']); ?></small>
                    </td>
                    <td>
                        <?php echo (int)$ev['reg_count']; ?> / <?php echo (int)$ev['max_seats']; ?><br>
                        <a href="admin_registrations.php?event_id=<?php echo (int)$ev['id']; ?>" style="font-size:12px;">View List</a>
                    </td>
                    <td><?php echo htmlspecialchars($ev['status']); ?></td>
                    <td>
                        <a href="admin.php?edit_id=<?php echo (int)$ev['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                        <a href="admin.php?delete_id=<?php echo (int)$ev['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this event?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include "footer.php"; ?>
