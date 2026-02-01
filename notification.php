<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
$host = "localhost";
$user = "root";
$pass = "";
$db   = "isdn_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

// Mark notifications as read
$conn->query("
    UPDATE notifications SET status='Read'
    WHERE user_id=$user_id
");

$result = $conn->query("
    SELECT * FROM notifications
    WHERE user_id=$user_id
    ORDER BY notification_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notifications</title>
    <style>
/* General Styles */
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #f4f6f8;
    color: #333;
}

/* Sidebar */
.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    width: 220px;
    height: 100vh;
    background-color: #2c3e50;
    padding: 20px;
    box-sizing: border-box;
    color: #fff;
}

.sidebar h2 {
    text-align: center;
    margin-top: 0;
    margin-bottom: 30px;
}

.sidebar a {
    display: block;
    color: #fff;
    text-decoration: none;
    padding: 12px 10px;
    border-radius: 5px;
    margin-bottom: 10px;
    transition: 0.3s;
}

.sidebar a:hover {
    background-color: #34495e;
}

.sidebar a.logout {
    background-color: #e74c3c;
    text-align: center;
}

.sidebar a.logout:hover {
    background-color: #c0392b;
}

/* Main Content */
.main-content {
    margin-left: 240px;
    padding: 30px;
}

.main-content h2 {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 25px;
}

/* Notification Cards */
.card {
    background-color: #fff;
    padding: 20px 15px;
    border-radius: 10px;
    margin-bottom: 15px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: transform 0.2s, box-shadow 0.2s;
}

.card:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.card p {
    margin: 0 0 8px 0;
    font-size: 16px;
}

.card small {
    color: #888;
}

/* Responsive */
@media (max-width: 768px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }
    .main-content {
        margin-left: 0;
        padding: 20px;
    }
}
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Notifications</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a class="logout" href="logout.php">Logout</a>
</div>

<div class="main-content">
    <h2>My Notifications</h2>

    <?php while($n = $result->fetch_assoc()): ?>
        <div class="card">
            <p><?= htmlspecialchars($n['message']) ?></p>
            <small><?= $n['created_at'] ?></small>
        </div>
    <?php endwhile; ?>

</div>

</body>
</html>
