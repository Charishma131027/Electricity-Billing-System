<?php
session_start();
include('db.php'); // Make sure this file defines $conn as your mysqli connection

$message = "";

if (isset($_POST['login'])) {
    $username = trim($_POST['username']); // remove spaces
    $password = trim($_POST['password']);

    $check = $conn->query("SELECT * FROM users WHERE username='$username' AND password='$password'");

    if($check && $check->num_rows > 0){
        $row = $check->fetch_assoc();
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];

        if($row['role'] === 'admin'){
            header("Location: admin_dashboard.php");
            exit();
        } else if($row['role'] === 'customer'){
            header("Location: customer_dashboard.php");
            exit();
        } else {
            $message = "Unknown role!";
        }
    } else {
        $message = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | Andhra Pradesh Electricity Board</title>
<style>
body {
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(to right, #1e3c72, #2a5298);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.title {
    position: absolute;
    top: 30px;
    width: 100%;
    text-align: center;
    font-size: 24px;
    font-weight: bold;
    color: #ffffff;
}

.login-box {
    background: #ffffff;
    padding: 40px;
    width: 360px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    text-align: center;
}

.login-box h2 {
    margin-bottom: 20px;
    color: #1e3c72;
}

.form-header {
    font-weight: bold;
    color: #1e3c72;
    margin-bottom: 15px;
    font-size: 16px;
}

.input-field {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
}

.input-field:focus {
    border-color: #2a5298;
    outline: none;
}

.btn {
    width: 100%;
    padding: 12px;
    margin-top: 15px;
    border-radius: 8px;
    border: none;
    font-size: 15px;
    cursor: pointer;
    transition: 0.3s;
}

.login-btn {
    background-color: #1e3c72;
    color: white;
}

.login-btn:hover {
    background-color: #16325c;
}

.register-btn {
    background-color: #f0f0f0;
    color: #1e3c72;
    border: 1px solid #1e3c72;
}

.register-btn:hover {
    background-color: #1e3c72;
    color: white;
}

.error {
    color: red;
    font-size: 14px;
    margin-top: 10px;
}
</style>
</head>
<body>

<div class="title">ANDHRA PRADESH ELECTRICITY BOARD</div>

<form class="login-box" method="POST" action="">
    <div class="form-header">Electricity Billing Login</div>

    <input type="text" name="username" class="input-field" placeholder="Enter Username" required>
    <input type="password" name="password" class="input-field" placeholder="Enter Password" required>

    <button type="submit" class="btn login-btn" name="login">Login</button>
    <button type="button" class="btn register-btn" onclick="window.location.href='register.php'">Register</button>

    <?php if($message != "") { ?>
        <div class="error"><?php echo $message; ?></div>
    <?php } ?>
</form>

</body>
</html>