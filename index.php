<!DOCTYPE html>
<html>
<head>
<title>AP Electricity Board Login</title>

<style>

/* Full Page */
body {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    background-color: #0a3d62; /* Blue background */
    height: 100vh;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

/* Header on Top */
.login-header{
position:absolute;
top:30px;

display:flex;
align-items:center;
gap:10px;

font-size:28px;
font-weight:bold;
color:white;
}
.header-logo{
width:90px;
height:90px;
}
/* Login Box */
.login-box {
    background-color: white;
    width: 350px;
    padding: 35px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    text-align: center;
}

/* Title */
.login-box h2 {
    margin-bottom: 20px;
    color: #0a3d62;
}

/* Input Fields */
.login-box input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 14px;
}

/* Button */
.login-box button {
    width: 100%;
    padding: 12px;
    background-color: #0a3d62;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
}

.login-box button:hover {
    background-color: #074173;
}

/* Register Link */
.login-box a {
    display: block;
    margin-top: 15px;
    text-decoration: none;
    color: #0a3d62;
}

.login-box a:hover {
    text-decoration: underline;
}

</style>

</head>

<body>

<div class="login-header">
<img src="logo.png" class="header-logo">
ANDHRA PRADESH ELECTRICITY BOARD
</div>

<div class="login-box">

<h2>Electricity Billing Login</h2>

<form action="login.php" method="post">

<input type="text" name="username" placeholder="Enter Username" required>

<input type="password" name="password" placeholder="Enter Password" required>

<button name="login">Login</button>

</form>

<a href="register.php">New Customer? Register Here</a>

</div>

</body>
</html>