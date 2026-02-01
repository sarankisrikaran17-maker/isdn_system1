<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php"); exit;
}

// DB
$conn = new mysqli("localhost","root","","isdn_db");
if($conn->connect_error) die("DB Error: ".$conn->connect_error);

// Fetch orders
if($_SESSION['role_id'] == 2){ // Customer
    $orders_sql = "
        SELECT o.order_id, o.customer_name, o.customer_email, o.total_amount, o.order_status, o.tracking_number, o.created_at,
               p.name AS product_name
        FROM orders o
        JOIN products p ON o.product_id = p.product_id
        WHERE o.customer_email = ?
        ORDER BY o.order_id DESC
    ";
    $stmt = $conn->prepare($orders_sql);
    $stmt->bind_param("s", $_SESSION['email']);
} else { // Admin
    $orders_sql = "
        SELECT o.order_id, o.customer_name, o.customer_email, o.total_amount, o.order_status, o.tracking_number, o.created_at,
               p.name AS product_name
        FROM orders o
        JOIN products p ON o.product_id = p.product_id
        ORDER BY o.order_id DESC
    ";
    $stmt = $conn->prepare($orders_sql);
}

$stmt->execute();
$orders_res = $stmt->get_result();

// Track delivery
$track_status = '';
if(isset($_POST['track_number'])){
    $tracking_number = $_POST['track_number'];
    $stmt2 = $conn->prepare("
        SELECT o.customer_name, p.name AS product_name, o.order_status, o.created_at
        FROM orders o
        JOIN products p ON o.product_id = p.product_id
        WHERE o.tracking_number=?
    ");
    $stmt2->bind_param("s",$tracking_number);
    $stmt2->execute();
    $res = $stmt2->get_result();
    if($res->num_rows>0){
        $row = $res->fetch_assoc();
        $track_status = "Order for <b>".$row['customer_name']."</b> (<i>".$row['product_name']."</i>) is currently <b>".$row['order_status']."</b>.<br>Order Date: ".$row['created_at'];
    } else { $track_status="No order found with this tracking number."; }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Orders</title>
<style>
body{margin:0;font-family:Arial;background:#f0f2f5;}
.sidebar{position:fixed;left:0;top:0;width:220px;height:100%;background:#007bff;color:#fff;padding:20px;}
.sidebar h2{text-align:center;margin-bottom:30px;}
.sidebar p{text-align:center;margin-bottom:20px;}
.sidebar a{display:block;color:#fff;text-decoration:none;padding:10px;margin:5px 0;border-radius:5px;transition:0.3s;}
.sidebar a:hover{background:#0056b3;}
.sidebar a.logout{margin-top:20px;background:#dc3545;}
.sidebar a.logout:hover{background:#c82333;}
.main-content{margin-left:240px;padding:30px;}
.main-content h2{margin-bottom:20px;}
table{width:100%;border-collapse: collapse;background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 0 10px #ccc;}
table th, table td{padding:12px 15px;border-bottom:1px solid #ddd;}
table th{background:#007bff;color:#fff;}
table tr:hover{background:#f1f1f1;}
.badge{padding:5px 10px;border-radius:20px;color:#fff;font-weight:bold;font-size:13px;text-transform:capitalize;}
.badge.Pending{background:#ffc107;}
.badge.Shipped{background:#17a2b8;}
.badge.Delivered{background:#28a745;}
form input[type="submit"]{padding:6px 12px;border:none;border-radius:5px;background:#28a745;color:#fff;cursor:pointer;font-size:14px;transition:0.3s;}
form input[type="submit"]:hover{background:#218838;}
.track-status{margin:20px 0;padding:15px;background:#fff;border-radius:10px;box-shadow:0 0 10px #ccc;}
</style>
</head>
<body>
<div class="sidebar">
<h2>Orders</h2>
<p><?= $_SESSION['name'] ?? '' ?></p>
<a href="admin_dashboard.php">Dashboard</a>
<a href="notification.php">🔔 Notifications</a>
<a class="logout" href="../logout.php">Logout</a>
</div>
<div class="main-content">
<h2>Order List</h2>
<table>
<tr>
<th>Order ID</th>
<th>Customer</th>
<th>Email</th>
<th>Product</th>
<th>Total</th>
<th>Status</th>
<th>Tracking</th>
<th>Track</th>
</tr>
<?php if($orders_res->num_rows>0): while($row=$orders_res->fetch_assoc()): ?>
<tr>
<td><?= $row['order_id'] ?></td>
<td><?= $row['customer_name'] ?></td>
<td><?= $row['customer_email'] ?></td>
<td><?= $row['product_name'] ?></td>
<td><?= number_format($row['total_amount'],2) ?></td>
<td><span class="badge <?= $row['order_status'] ?>"><?= $row['order_status'] ?></span></td>
<td><?= $row['tracking_number'] ?></td>
<td>
<form method="post">
<input type="hidden" name="track_number" value="<?= $row['tracking_number'] ?>">
<input type="submit" value="Track">
</form>
</td>
</tr>
<?php endwhile; else: ?>
<tr><td colspan="8" style="text-align:center;">No orders found</td></tr>
<?php endif; ?>
</table>

<?php if($track_status != ''): ?>
<div class="track-status"><?= $track_status ?></div>
<?php endif; ?>

</div>
</body>
</html>
