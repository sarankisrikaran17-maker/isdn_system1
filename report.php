<?php
session_start();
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
<title>Reports</title>
<style>
/* General Styles */
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #f4f6f8;
}

/* Main Content */
.main-content {
    max-width: 900px;
    margin: 50px auto;
    padding: 30px;
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    text-align: center;
}

.main-content h2 {
    margin-bottom: 30px;
    color: #2c3e50;
}

/* Cards Container */
.cards {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    justify-content: center;
}

/* Card Styles */
.card {
    flex: 1;
    min-width: 220px;
    background-color: #3498db;
    color: #fff;
    padding: 25px 15px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: transform 0.2s, box-shadow 0.2s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.2);
}

.card h3 {
    margin-bottom: 15px;
    font-size: 18px;
}

.card p {
    font-size: 28px;
    font-weight: bold;
}

/* Responsive */
@media (max-width: 768px) {
    .cards {
        flex-direction: column;
    }
    .card {
        min-width: 100%;
    }
}
</style>
</head>
<body>

<div class="main-content">
    <h2>Reports</h2>
    <div class="cards">
        <div class="card">
            <h3>Total Orders</h3>
            <p><?php 
            $res = $conn->query("SELECT COUNT(*) as total FROM orders");
            $row = $res->fetch_assoc();
            echo $row['total'];
            ?></p>
        </div>
        <div class="card">
            <h3>Total Revenue</h3>
            <p><?php 
            $res = $conn->query("SELECT SUM(total_amount) as total FROM orders");
            $row = $res->fetch_assoc();
            echo number_format($row['total'],2);
            ?></p>
        </div>
        <div class="card">
            <h3>Total Products</h3>
            <p><?php 
            $res = $conn->query("SELECT COUNT(*) as total FROM products");
            $row = $res->fetch_assoc();
            echo $row['total'];
            ?></p>
        </div>
    </div>
</div>

</body>
</html>
