<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1){ // Admin only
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

$message = '';
if(isset($_POST['add_product'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $stmt = $conn->prepare("INSERT INTO products (name, price, stock) VALUES (?,?,?)");
    $stmt->bind_param("sdi", $name, $price, $stock);

    if($stmt->execute()){
        $message = "Product added successfully!";
    } else {
        $message = "Error: ".$conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Product - Admin</title>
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
    margin-bottom: 20px;
}

/* Form Card */
.form-card {
    max-width: 500px;
    margin: 0 auto;
    background-color: #fff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.1);
}

/* Form */
form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

form input {
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 16px;
}

form input:focus {
    border-color: #3498db;
    outline: none;
}

/* Button */
form button {
    padding: 12px;
    background-color: #3498db;
    color: #fff;
    font-size: 16px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: 0.3s;
}

form button:hover {
    background-color: #2980b9;
}

/* Alert */
.alert {
    padding: 12px;
    border-radius: 5px;
    text-align: center;
    margin-bottom: 15px;
}

.alert-success {
    background-color: #2ecc71;
    color: #fff;
}

.alert-error {
    background-color: #e74c3c;
    color: #fff;
}

/* Responsive */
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
}
</style>
</head>
<body>

<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="products.php">Products</a>
    <a href="add_product.php">Add Product</a>
    <a href="view_orders.php">Orders</a>
    <a class="logout" href="logout.php">Logout</a>
</div>

<div class="main-content">
    <h2>Add New Product</h2>

    <div class="form-card">
        <?php if($message): ?>
            <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="name" placeholder="Product Name" required>
            <input type="number" step="0.01" name="price" placeholder="Price" required>
            <input type="number" name="stock" placeholder="Stock Quantity" required>
            <button type="submit" name="add_product">Add Product</button>
        </form>
    </div>
</div>

</body>
</html>
