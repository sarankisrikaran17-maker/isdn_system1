<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php"); 
    exit;
}

// DB connection
$conn = new mysqli("localhost","root","","isdn_db");
if($conn->connect_error) die("DB Error: ".$conn->connect_error);

$track_status = '';
if(isset($_POST['track_number'])){
    $tracking_number = $_POST['track_number'];

    // JOIN with products to get product name
    $stmt = $conn->prepare("
        SELECT o.customer_name, p.name AS product_name, o.order_status, o.created_at
        FROM orders o
        JOIN products p ON o.product_id = p.product_id
        WHERE o.tracking_number=?
    ");
    $stmt->bind_param("s",$tracking_number);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows>0){
        $row = $res->fetch_assoc();
        $track_status = "Order for <b>".$row['customer_name']."</b> (<i>".$row['product_name']."</i>) is currently <b>".$row['order_status']."</b>.<br>Order Date: ".$row['created_at'];
    } else {
        $track_status = "No order found with this tracking number.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Track Delivery</title>
<style>
body{font-family:Arial;background:#f0f2f5;padding:30px;}
.track-status{margin-top:20px;padding:15px;background:#fff;border-radius:10px;box-shadow:0 0 10px #ccc;}
form input[type=text]{padding:10px;width:250px;}
form input[type=submit]{padding:10px 15px;background:#28a745;color:#fff;border:none;border-radius:5px;cursor:pointer;}
form input[type=submit]:hover{background:#218838;}
</style>
</head>
<body>

<h2>Track Delivery</h2>
<form method="post">
<input type="text" name="track_number" placeholder="Enter Tracking Number" required>
<input type="submit" value="Track">
</form>

<?php if($track_status != ''): ?>
<div class="track-status"><?= $track_status ?></div>
<?php endif; ?>

</body>
</html>
