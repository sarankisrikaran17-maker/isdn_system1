<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1){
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
<title>Admin Dashboard</title>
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
    text-align: center;
    color: #2c3e50;
    margin-bottom: 30px;
}

/* Cards */
.cards {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
}

.card {
    background-color: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.1);
    flex: 1;
    min-width: 200px;
    max-width: 250px;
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
        align-items: center;
    }
}
</style>
</head>
<body>

<div class="sidebar">
    <h2>ISDN Admin</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="add_product.php">Products</a>
    <a href="view_orders.php">Orders</a>
    <a href="inventory.php">Inventory</a>
    <a href="driver_dashboard.php">Driver</a>
    <a href="driver_deliveries.php">Delivery</a>
    <a href="report.php">Reports</a>
    <a href="notification.php">Notifications</a>
    <a class="logout" href="logout.php">Logout</a>
</div>

<div class="main-content">
    <h2>Welcome, <?= htmlspecialchars($_SESSION['name']) ?></h2>
    <div class="cards">
        <div class="card">
            <h3>Total Products</h3>
            <p><?php 
            $res = $conn->query("SELECT COUNT(*) as total FROM products");
            $row = $res->fetch_assoc();
            echo $row['total'];
            ?></p>
        </div>
        <div class="card">
            <h3>Total Orders</h3>
            <p><?php 
            $res = $conn->query("SELECT COUNT(*) as total FROM orders");
            $row = $res->fetch_assoc();
            echo $row['total'];
            ?></p>
        </div>
        <div class="card">
            <h3>Total Users</h3>
            <p><?php 
            $res = $conn->query("SELECT COUNT(*) as total FROM users");
            $row = $res->fetch_assoc();
            echo $row['total'];
            ?></p>
        </div>
    </div>
</div>

</body>
</html>
