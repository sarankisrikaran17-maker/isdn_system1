<?php
session_start();

/* ADMIN ONLY */
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: index.php");
    exit;
}

/* DB CONNECTION */
$conn = new mysqli("localhost", "root", "", "isdn_db");
if ($conn->connect_error) {
    die("Database Connection Failed");
}

$msg = "";

/* ADD DRIVER */
if (isset($_POST['add_driver'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
        INSERT INTO users (name, email, password, role_id)
        VALUES (?, ?, ?, 5)
    ");
    $stmt->bind_param("sss", $name, $email, $pass);

    if ($stmt->execute()) {
        $msg = "Driver added successfully!";
    } else {
        $msg = "Error: Email already exists!";
    }
}

/* FETCH DRIVERS */
$drivers = $conn->query("
    SELECT user_id, name, email
    FROM users
    WHERE role_id = 5
    ORDER BY user_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin - Driver Management</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", Tahoma, sans-serif;
}

body {
    background: #f4f6f9;
}

.main-content {
    max-width: 900px;
    margin: 40px auto;
    padding: 30px;
}

h2 {
    color: #1e3a8a;
    margin-bottom: 20px;
}

h3 {
    margin-bottom: 10px;
    color: #1e40af;
}

.message {
    color: green;
    font-weight: bold;
    margin-bottom: 15px;
}

/* FORM */
form {
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 8px 18px rgba(0,0,0,0.08);
    max-width: 400px;
}

input {
    width: 100%;
    padding: 10px;
    margin-bottom: 12px;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
}

button {
    width: 100%;
    padding: 10px;
    background: #1e3a8a;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 15px;
    cursor: pointer;
}

button:hover {
    background: #1e40af;
}

/* TABLE */
table {
    width: 100%;
    margin-top: 25px;
    border-collapse: collapse;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 18px rgba(0,0,0,0.08);
}

th {
    background: #1e3a8a;
    color: #fff;
    padding: 14px;
    text-align: left;
}

td {
    padding: 14px;
    border-bottom: 1px solid #e5e7eb;
}

tr:hover {
    background: #f1f5ff;
}
</style>

</head>
<body>

<div class="main-content">
    <h2>Driver Management </h2>

    <?php if($msg): ?>
        <div class="message"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <h3>Add Driver</h3>
    <form method="POST">
        <input type="text" name="name" placeholder="Driver Name" required>
        <input type="email" name="email" placeholder="Driver Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="add_driver">Add Driver</button>
    </form>

    <br><br>

    <h3>Drivers List</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
        </tr>

        <?php while($d = $drivers->fetch_assoc()): ?>
        <tr>
            <td><?= $d['user_id'] ?></td>
            <td><?= htmlspecialchars($d['name']) ?></td>
            <td><?= htmlspecialchars($d['email']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
