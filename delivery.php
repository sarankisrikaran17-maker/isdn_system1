<?php
session_start();

/* LOGIN CHECK */
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

/* DB CONNECTION */
$conn = new mysqli("localhost","root","","isdn_db");
if($conn->connect_error){
    die("Database Error: ".$conn->connect_error);
}

/* FIXED QUERY */
$sql = "
SELECT 
    d.delivery_id,
    cu.name AS customer_name,
    du.name AS driver_name,
    d.status
FROM delivery d
JOIN orders o ON d.order_id = o.order_id
JOIN users cu ON o.user_id = cu.user_id     -- customer
JOIN users du ON d.driver_id = du.user_id   -- driver
ORDER BY d.delivery_id DESC
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Delivery Status</title>

<style>
body{
    margin:0;
    font-family:Arial, sans-serif;
    background:#f4f6f8;
}

.main-content{
    max-width:900px;
    margin:40px auto;
    background:#fff;
    padding:30px;
    border-radius:10px;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    margin-bottom:25px;
    color:#2c3e50;
}

table{
    width:100%;
    border-collapse:collapse;
}

th, td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

th{
    background:#2c3e50;
    color:#fff;
}

.status{
    padding:6px 12px;
    border-radius:6px;
    color:#fff;
    font-weight:bold;
}

.Pending{ background:orange; }
.Shipped{ background:#3498db; }
.Delivered{ background:#2ecc71; }
.Cancelled{ background:#e74c3c; }
</style>
</head>

<body>

<div class="main-content">
    <h2>Delivery Status</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Driver</th>
            <th>Status</th>
        </tr>

        <?php if($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['delivery_id'] ?></td>
                <td><?= htmlspecialchars($row['customer_name']) ?></td>
                <td><?= htmlspecialchars($row['driver_name']) ?></td>
                <td>
                    <span class="status <?= $row['status'] ?>">
                        <?= $row['status'] ?>
                    </span>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">No deliveries found</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
