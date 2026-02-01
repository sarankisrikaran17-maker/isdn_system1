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
<title>Products - ISDN</title>
<style>
/* General Styles */
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #f4f6f8;
    color: #333;
}

/* Main Content */
.main-content {
    max-width: 900px;
    margin: 50px auto;
    padding: 30px;
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.main-content h2 {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 25px;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 10px;
    overflow: hidden;
    background-color: #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

th, td {
    padding: 12px 15px;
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

/* Responsive */
@media (max-width: 768px) {
    .main-content {
        margin: 20px;
        padding: 20px;
    }
    table, th, td {
        font-size: 14px;
    }
}
</style>
</head>
<body>

<div class="main-content">
    <h2>Products</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Stock</th>
        </tr>
        <?php
        $res = $conn->query("SELECT * FROM products");
        while($row = $res->fetch_assoc()){
            echo "<tr>
                    <td>".htmlspecialchars($row['product_id'])."</td>
                    <td>".htmlspecialchars($row['name'])."</td>
                    <td>".number_format($row['price'], 2)."</td>
                    <td>".htmlspecialchars($row['stock'])."</td>
                  </tr>";
        }
        ?>
    </table>
</div>

</body>
</html>
