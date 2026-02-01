<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3){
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
<title>RDC Dashboard</title>
<style>
/* General Styles */
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #f4f6f8;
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
    color: #2c3e50;
    margin-bottom: 30px;
}

/* Cards */
.cards {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.card {
    flex: 1;
    min-width: 250px;
    background-color: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    text-align: center;
    transition: transform 0.2s, box-shadow 0.2s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}

.card h3 {
    margin-bottom: 15px;
    color: #34495e;
}

.card p {
    font-size: 24px;
    font-weight: bold;
    color: #2ecc71;
}

/* Responsive */
@media (max-width: 768px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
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
    <h2>RDC</h2>
    <a href="rdc_dashboard.php">Dashboard</a>
    <a href="inventory.php">Inventory</a>
    <a href="view_orders.php">Orders</a>
    <a class="logout" href="logout.php">Logout</a>
</div>

<div class="main-content">
    <h2>Welcome, <?= htmlspecialchars($_SESSION['name']) ?></h2>
    <div class="cards">
        <div class="card">
            <h3>Total Inventory Items</h3>
            <p><?php 
            $res = $conn->query("SELECT COUNT(*) as total FROM inventory");
            $row = $res->fetch_assoc();
            echo $row['total'];
            ?></p>
        </div>
        <div class="card">
            <h3>Pending Orders</h3>
            <p><?php 
            
            ?></p>
        </div>
    </div>
</div>

</body>
</html>
