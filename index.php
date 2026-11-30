<?php
$pageTitle = "Home";
include "header.php";

// Get selected category and search query
$category = isset($_GET['category']) ? trim($_GET['category']) : 'All';
$search   = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build simple SQL query
$sql = "SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id AND r.status != 'Cancelled') AS total_reg FROM events e WHERE 1=1";
$params = [];
$types  = "";

if ($category !== 'All' && $category !== '') {
    $sql .= " AND e.category = ?";
    $params[] = $category;
    $types .= "s";
}

if ($search !== '') {
    $sql .= " AND (e.title LIKE ? OR e.venue LIKE ? OR e.description LIKE ?)";
    $like = "%" . $search . "%";
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $types .= "sss";
}

$sql .= " ORDER BY e.event_date ASC";

$stmt = mysqli_prepare($conn, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<div class="hero">
    <h1>Welcome to the College Event Management System</h1>
    <p>Discover academic seminars, technical hackathons, cultural festivals, and extracurricular activities happening on campus.</p>
    <?php if (!isset($_SESSION['user_id'])): ?>
        <a href="register.php" class="btn btn-success">Register as Student</a>
        <a href="login.php" class="btn btn-secondary">Login</a>
    <?php elseif ($_SESSION['role'] === 'student'): ?>
        <a href="dashboard.php" class="btn btn-success">Go to My Dashboard</a>
    <?php else: ?>
        <a href="admin.php" class="btn btn-success">Open Admin Panel</a>
    <?php endif; ?>
</div>

<div class="filter-bar">
    <div class="category-tabs">
        <?php
        $categories = ['All', 'Academic', 'Technical', 'Cultural', 'Extracurricular'];
        foreach ($categories as $cat):
            $isActive = ($category === $cat) ? 'active' : '';
        ?>
            <a href="index.php?category=<?php echo urlencode($cat); ?>" class="<?php echo $isActive; ?>">
                <?php echo htmlspecialchars($cat); ?>
            </a>
        <?php endforeach; ?>
    </div>

    <form method="get" action="index.php" class="search-form">
        <?php if ($category !== 'All'): ?>
            <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
        <?php endif; ?>
        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search events or venues...">
        <button type="submit" class="btn">Search</button>
    </form>
</div>

<div class="grid">
    <?php if (mysqli_num_rows($result) === 0): ?>
        <div class="card" style="grid-column:1 / -1; text-align:center;">
            <p>No events found matching your selection.</p>
            <a href="index.php" class="btn btn-secondary btn-sm">Show All Events</a>
        </div>
    <?php else: ?>
        <?php while ($event = mysqli_fetch_assoc($result)): ?>
            <div class="card event-card">
                <div>
                    <span class="badge"><?php echo htmlspecialchars($event['category']); ?></span>
                    <span class="badge badge-success"><?php echo htmlspecialchars($event['status']); ?></span>
                    <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                    <p><?php echo htmlspecialchars(substr($event['description'], 0, 110)) . "..."; ?></p>
                </div>

                <div>
                    <div class="event-info">
                        <strong>Date:</strong> <?php echo htmlspecialchars($event['event_date']); ?><br>
                        <strong>Time:</strong> <?php echo htmlspecialchars($event['event_time']); ?><br>
                        <strong>Venue:</strong> <?php echo htmlspecialchars($event['venue']); ?><br>
                        <strong>Seats:</strong> <?php echo (int)$event['total_reg']; ?> / <?php echo (int)$event['max_seats']; ?> registered
                    </div>
                    <a href="event_details.php?id=<?php echo (int)$event['id']; ?>" class="btn">View Details &amp; Register</a>
                </div>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>
</div>

<?php include "footer.php"; ?>
