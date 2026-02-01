<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 6){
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Accounts Dashboard</title>
<style>
/* General Styles */
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #f8f9fa;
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
    margin-top: 0;
    font-size: 24px;
    margin-bottom: 30px;
    text-align: center;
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
    margin-top: 0;
    font-size: 28px;
}

/* Cards */
.cards {
    display: flex;
    gap: 20px;
    margin-top: 20px;
}

.card {
    background-color: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    flex: 1;
    text-align: center;
    transition: transform 0.2s;
}

.card:hover {
    transform: translateY(-5px);
}

.card h3 {
    margin: 0;
    font-size: 20px;
    color: #555;
}

.card p {
    font-size: 28px;
    margin-top: 10px;
    color: #2c3e50;
}

/* Table (optional for future use) */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background-color: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

th, td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #2c3e50;
    color: #fff;
}

tr:hover {
    background-color: #f1f1f1;
}

/* Badge for status (if needed) */
.badge {
    padding: 5px 10px;
    border-radius: 5px;
    color: #fff;
    font-weight: bold;
}

.Pending { background-color: orange; }
.Confirmed { background-color: blue; }
.Shipped { background-color: purple; }
.Delivered { background-color: green; }
.Cancelled { background-color: red; }

/* Responsive Design */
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
    .cards {
        flex-direction: column;
    }
}
</style>
</head>
<body>

<div class="sidebar">
    <h2>Accounts</h2>
    <a href="accounts_dashboard.php">Dashboard</a>
    <a href="view_orders.php">Orders</a>
    <a href="report.php">Reports</a>
    <a class="logout" href="logout.php">Logout</a>
</div>

<div class="main-content">
    <h2>Welcome, <?= htmlspecialchars($_SESSION['name']) ?></h2>

    <div class="cards">
        <div class="card">
            <h3>Total Orders</h3>
            <p>
                <?php 
                $res = $conn->query("SELECT COUNT(*) as total FROM orders");
                $row = $res->fetch_assoc();
                echo $row['total'];
                ?>
            </p>
        </div>

        <div class="card">
            <h3>Total Revenue</h3>
            <p>
                <?php 
                $res = $conn->query("SELECT SUM(total_amount) as total FROM orders");
                $row = $res->fetch_assoc();
                echo number_format($row['total'],2);
                ?>
            </p>
        </div>
    </div>
</div>

</body>
</html>
