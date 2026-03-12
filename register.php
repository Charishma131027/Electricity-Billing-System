<?php
include "db.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!empty($name) && !empty($username) && !empty($password)) {

        $sql = "INSERT INTO users (name, username, password, role)
                VALUES ('$name','$username','$password','customer')";

        if(mysqli_query($conn,$sql)){
            $message = "Registration Successful!";
        }
        else{
            $message = "Error: ".mysqli_error($conn);
        }

    } else {
        $message = "All fields are required!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Customer Registration</title>

<style>

/* Background */
body{
margin:0;
font-family:Arial, sans-serif;
background:#1e3c72;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

/* Registration Box */
.container{
background:white;
width:360px;
padding:40px;
border-radius:10px;
box-shadow:0 8px 20px rgba(0,0,0,0.4);
text-align:center;
}

/* Heading */
h2{
color:#1e3c72;
margin-bottom:25px;
}

/* Input Fields */
input{
width:100%;
padding:12px;
margin-bottom:18px;
border-radius:6px;
border:1px solid #ccc;
font-size:14px;
}

/* Input Focus */
input:focus{
border-color:#1e3c72;
outline:none;
}

/* Button */
button{
width:100%;
padding:12px;
background:#1e3c72;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
font-size:15px;
}

button:hover{
background:#1b263b;
}

/* Login Text */
.login-text{
margin-top:18px;
font-size:14px;
}

.login-text a{
color:#0d1b2a;
text-decoration:none;
font-weight:bold;
}

/* Message */
.message{
margin-bottom:15px;
font-size:14px;
color:green;
}

.error{
color:red;
}

</style>
</head>

<body>

<div class="container">

<h2>Customer Registration</h2>

<?php if($message != ""): ?>
<div class="message <?php echo ($message == 'All fields are required!') ? 'error' : ''; ?>">
<?php echo $message; ?>
</div>
<?php endif; ?>

<form method="POST">

<input type="text" name="name" placeholder="Name">

<input type="text" name="username" placeholder="Username">

<input type="password" name="password" placeholder="Password">

<button type="submit">Register</button>

</form>

<div class="login-text">
Already have an account? <a href="login.php">Login</a>
</div>

</div>

</body>
</html>