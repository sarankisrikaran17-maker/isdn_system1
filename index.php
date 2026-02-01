<?php
session_start();
$host="localhost";$user="root";$pass="";$db="isdn_db";
$conn = new mysqli($host,$user,$pass,$db);
if($conn->connect_error) die("DB Error: ".$conn->connect_error);

$error = '';
if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT user_id,name,password,role_id FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows===1){
        $user = $res->fetch_assoc();
        if(password_verify($password,$user['password'])){
            $_SESSION['user_id']=$user['user_id'];
            $_SESSION['name']=$user['name'];
            $_SESSION['role_id']=$user['role_id'];
            // Role-based redirect
            switch($user['role_id']){
                case 1: header("Location: admin_dashboard.php"); break;
                case 2: header("Location: sales_dashboard.php"); break;
                case 3: header("Location: rdc_dashboard.php"); break;
                case 4: header("Location: logistics_dashboard.php"); break;
                case 5: header("Location: driver_dashboard.php"); break;
                case 6: header("Location: accounts_dashboard.php"); break;
                case 7: header("Location: customer_dashboard.php"); break;
            }
            exit;
        } else $error="Invalid password!";
    } else $error="User not found!";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>ISDN Login</title>
<style>
/* same CSS as register page for consistency */
body{margin:0;font-family:Arial,sans-serif;background:linear-gradient(135deg,#3498db,#2ecc71);
    display:flex;justify-content:center;align-items:center;height:100vh;}
.main-content{background:#fff;padding:40px 30px;border-radius:12px;box-shadow:0 8px 20px rgba(0,0,0,0.2);
    width:100%;max-width:400px;text-align:center;}
.main-content h2{margin-bottom:25px;color:#2c3e50;}
form{display:flex;flex-direction:column;gap:15px;}
input{padding:12px;font-size:16px;border:1px solid #ccc;border-radius:8px;transition:0.3s;}
input:focus{border-color:#3498db;outline:none;}
button{padding:12px;background:#3498db;color:#fff;font-size:16px;font-weight:bold;border:none;
    border-radius:8px;cursor:pointer;transition:0.3s;}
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
<h2>Login to ISDN System</h2>
<?php if($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="login">Login</button>
</form>
<p>Don't have an account? <a href="register.php">Register here</a></p>
</div>
</body>
</html>
