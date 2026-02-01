<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 5) {
    header("Location: index.php");
    exit;
}

$conn = new mysqli("localhost","root","","isdn_db");
if ($conn->connect_error) die("DB Error");

/* UPDATE STATUS */
if(isset($_POST['update'])) {
    $delivery_id = $_POST['delivery_id'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("
        UPDATE delivery SET status=?
        WHERE delivery_id=? AND driver_id=?
    ");
    $stmt->bind_param("sii",$status,$delivery_id,$_SESSION['user_id']);
    $stmt->execute();
}

/* FETCH ASSIGNED DELIVERIES */
$result = $conn->query("
    SELECT d.delivery_id, d.status,
           o.order_id, o.customer_name, o.total_amount
    FROM delivery d
    JOIN orders o ON d.order_id = o.order_id
    WHERE d.driver_id = ".$_SESSION['user_id']."
");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Deliveries</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
    <h2>Driver</h2>
    <p><?= $_SESSION['name'] ?></p>
    <a href="driver_deliveries.php">My Deliveries</a>
    <a href="logout.php" class="logout">Logout</a>
</div>

<div class="main-content">
<h2>My Assigned Deliveries</h2>

<table>
<tr>
<th>Delivery ID</th>
<th>Order ID</th>
<th>Customer</th>
<th>Amount</th>
<th>Status</th>
<th>Update</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
<form method="POST">
<td><?= $row['delivery_id'] ?></td>
<td><?= $row['order_id'] ?></td>
<td><?= $row['customer_name'] ?></td>
<td><?= number_format($row['total_amount'],2) ?></td>
<td>
<select name="status">
<option <?= $row['status']=="Pending"?"selected":"" ?>>Pending</option>
<option <?= $row['status']=="Shipped"?"selected":"" ?>>Shipped</option>
<option <?= $row['status']=="Delivered"?"selected":"" ?>>Delivered</option>
</select>
</td>
<td>
<input type="hidden" name="delivery_id" value="<?= $row['delivery_id'] ?>">
<button name="update">Update</button>
</td>
</form>
</tr>
<?php endwhile; ?>
</table>

</div>
</body>
</html>
