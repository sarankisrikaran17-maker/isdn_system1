<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$db   = "isdn_db";

$conn = new mysqli($host,$user,$pass,$db);
if($conn->connect_error) die("DB Error: ".$conn->connect_error);

$message = '';
if(isset($_POST['register'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role_id = $_POST['role_id'];

    // Check duplicate email
    $check = $conn->prepare("SELECT user_id FROM users WHERE email=?");
    $check->bind_param("s",$email);
    $check->execute();
    $check->store_result();
    if($check->num_rows > 0){
        $message = "Email already registered!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name,email,password,role_id) VALUES (?,?,?,?)");
        $stmt->bind_param("sssi",$name,$email,$password,$role_id);
        if($stmt->execute()){
            $message = "Registered successfully!";
            header("Location: index.php");
            exit;
        } else {
            $message = "Error: ".$conn->error;
        }
    }
}

// Roles list
$roles = [1=>'Admin',2=>'Sales',3=>'RDC',4=>'Logistics',5=>'Driver',6=>'Accounts',7=>'Customer'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - ISDN</title>
<style>
/* CSS same as before (card style, input, button) */
body{margin:0;font-family:Arial,sans-serif;background:linear-gradient(135deg,#3498db,#2ecc71);display:flex;justify-content:center;
    align-items:center;height:100vh;}
.main-content{background:#fff;padding:40px 30px;border-radius:12px;box-shadow:0 8px 20px rgba(0,0,0,0.2);
    width:100%;max-width:400px;text-align:center;}
.main-content h2{margin-bottom:25px;color:#2c3e50;}
form{display:flex;flex-direction:column;gap:15px;}
input,select{padding:12px;font-size:16px;border:1px solid #ccc;border-radius:8px;transition:0.3s;}
input:focus,select:focus{border-color:#3498db;outline:none;}
button{padding:12px;background:#3498db;color:#fff;font-size:16px;font-weight:bold;border:none;border-radius:8px;
    cursor:pointer;transition:0.3s;}
button:hover{background:#2980b9;}
.alert{padding:12px;margin-bottom:15px;border-radius:8px;color:#fff;}
.alert-error{background:#e74c3c;}
p{margin-top:15px;}
p a{color:#3498db;text-decoration:none;font-weight:bold;}
p a:hover{text-decoration:underline;}
</style>
</head>
<body>
<div class="main-content">
    <h2>Create Account</h2>
    <?php if($message): ?>
        <div class="alert alert-error"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="role_id" required>
            <option value="">Select Role</option>
            <?php foreach($roles as $id=>$role): ?>
                <option value="<?= $id ?>"><?= $role ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" name="register">Register</button>
    </form>
    <p>Already have an account? <a href="index.php">Login here</a></p>
</div>
</body>
</html>
