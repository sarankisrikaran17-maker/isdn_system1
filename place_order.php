<?php
session_start();

// Login check
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

// DB connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "isdn_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("DB Error: ".$conn->connect_error);

$message = '';

// Fetch products
$products_res = $conn->query("SELECT * FROM products");

// Fetch drivers (role_id = 5)
$drivers_res = $conn->query("SELECT user_id, name FROM users WHERE role_id=5");
$drivers = [];
while($d = $drivers_res->fetch_assoc()){
    $drivers[] = $d;
}

if(isset($_POST['place_order'])){
    $product_id = (int)$_POST['product_id'];
    $quantity   = (int)$_POST['quantity'];
    $customer_name  = trim($_POST['customer_name']);
    $customer_email = trim($_POST['customer_email']);

    // Check product exists
    $stmt = $conn->prepare("SELECT name, stock, price FROM products WHERE product_id=?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if(!$product){
        $message = "Product not found!";
    } elseif($quantity > $product['stock']){
        $message = "Cannot place order. Only {$product['stock']} units available.";
    } elseif(count($drivers) == 0){
        $message = "No drivers available to assign!";
    } else {
        $total_amount = $product['price'] * $quantity;
        $tracking_number = strtoupper("TRK".time().rand(100,999));

        // Insert order
        $stmt2 = $conn->prepare("
            INSERT INTO orders 
            (customer_name, customer_email, product_id, total_amount, order_status, tracking_number) 
            VALUES (?, ?, ?, ?, 'Pending', ?)
        ");
        $stmt2->bind_param("ssids", $customer_name, $customer_email, $product_id, $total_amount, $tracking_number);
        $stmt2->execute();
        $order_id = $stmt2->insert_id;

        // Update product stock
        $new_stock = $product['stock'] - $quantity;
        $stmt3 = $conn->prepare("UPDATE products SET stock=? WHERE product_id=?");
        $stmt3->bind_param("ii", $new_stock, $product_id);
        $stmt3->execute();

        // Assign driver (round-robin)
        $driver_index = $order_id % count($drivers);
        $driver_id = $drivers[$driver_index]['user_id'];

        // Insert delivery record
        $stmt4 = $conn->prepare("INSERT INTO delivery (order_id, driver_id, status) VALUES (?, ?, 'Pending')");
        $stmt4->bind_param("ii", $order_id, $driver_id);
        $stmt4->execute();

        $message = "Order placed successfully! Assigned to driver: ".$drivers[$driver_index]['name']."<br>Tracking Number: ".$tracking_number;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Place Order</title>
<style>
body { margin:0; font-family:Arial,sans-serif; background:linear-gradient(135deg,#3498db,#2ecc71); display:flex; justify-content:center; align-items:center; height:100vh; }
.main-content { background:#fff; padding:40px 30px; border-radius:12px; box-shadow:0 8px 20px rgba(0,0,0,0.2); width:100%; max-width:450px; text-align:center; }
.main-content h2 { margin-bottom:25px; color:#2c3e50; }
form { display:flex; flex-direction:column; gap:15px; }
input, select { padding:12px; font-size:16px; border:1px solid #ccc; border-radius:8px; transition:0.3s; }
input:focus, select:focus { border-color:#3498db; outline:none; }
button { padding:12px; background:#3498db; color:#fff; font-size:16px; font-weight:bold; border:none; border-radius:8px; cursor:pointer; transition:0.3s; }
button:hover { background:#2980b9; }
.alert { padding:12px; margin-bottom:15px; border-radius:8px; color:#fff; }
.alert-info { background-color:#27ae60; }
</style>
</head>
<body>
<div class="main-content">
    <h2>Place Order</h2>
    <?php if($message): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>
    <form method="POST">
        <input type="text" name="customer_name" placeholder="Customer Name" value="<?= htmlspecialchars($_SESSION['name'] ?? '') ?>" required>
        <input type="email" name="customer_email" placeholder="Customer Email" value="<?= htmlspecialchars($_SESSION['email'] ?? '') ?>" required>
        <select name="product_id" required>
            <option value="">Select Product</option>
            <?php while($row = $products_res->fetch_assoc()): ?>
                <option value="<?= $row['product_id'] ?>"><?= htmlspecialchars($row['name']) ?> (Available: <?= $row['stock'] ?>)</option>
            <?php endwhile; ?>
        </select>
        <input type="number" name="quantity" placeholder="Quantity" min="1" required>
        <button type="submit" name="place_order">Place Order</button>
    </form>
</div>
</body>
</html>
