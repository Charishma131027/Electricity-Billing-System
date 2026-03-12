<?php
session_start();
include 'db.php';

$user=$_SESSION['username'];

$r=$conn->query("SELECT * FROM users WHERE username='$user'");
$row=$r->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Profile</title>

<style>

/* PAGE BACKGROUND */

body{
margin:0;
font-family:Segoe UI;
background:#0a3d62;
}

/* SIDEBAR */

.sidebar{
width:220px;
height:100vh;
background:#082b4d;
position:fixed;
padding-top:20px;
}

.sidebar h3{
color:white;
margin-bottom:30px;
}

.sidebar a{
display:block;
color:white;
text-decoration:none;
padding:12px 20px;
transition:0.3s;
}

.sidebar a:hover{
background:#0a3d62;
}

/* CONTENT */

.content{
margin-left:240px;
padding:40px;
}

/* PROFILE BOX */

.profile-box{
background:white;
width:420px;
padding:30px;
border-radius:10px;
box-shadow:0 8px 20px rgba(0,0,0,0.3);
}

.profile-box h2{
margin-top:0;
color:#0a3d62;
text-align:center;
}

/* INPUT */

.profile-box input{
width:100%;
padding:12px;
margin:10px 0;
border:1px solid #ccc;
border-radius:6px;
font-size:14px;
}

/* BUTTON */

.profile-box button{
width:100%;
padding:12px;
background:#0a3d62;
color:white;
border:none;
border-radius:6px;
font-size:15px;
cursor:pointer;
}

.profile-box button:hover{
background:#074173;
}

</style>

</head>

<body>

<div class="sidebar">
<h3 align="center">Customer</h3>
<a href="view_bill.php">View Bill</a>
<a href="pay_bill.php">Pay Bill</a>
<a href="receipt.php">Receipt</a>
<a href="profile.php">Profile</a>
<a href="logout.php">Logout</a>
</div>

<div class="content">

<div class="profile-box">
<h2>Edit Profile</h2>

<form method="post">

<input type="text" name="username"
value="<?php echo $row['username']; ?>" required>

<input type="password" name="password"
placeholder="New Password" required>

<button name="update">Update Profile</button>

</form>
</div>

</div>

</body>
</html>

<?php
if(isset($_POST['update'])){
$newuser=$_POST['username'];
$newpass=$_POST['password'];

$conn->query("UPDATE users
SET username='$newuser',
password='$newpass'
WHERE username='$user'");

$_SESSION['username']=$newuser;

echo "<script>
alert('Profile Updated');
window.location='customer_dashboard.php';
</script>";
}
?>