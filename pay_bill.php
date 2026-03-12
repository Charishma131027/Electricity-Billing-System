<?php
session_start();
include("db.php");

if(!isset($_SESSION['username'])){
    header("Location:index.php");
    exit();
}

$username = $_SESSION['username'];

/* Get latest unpaid bill */
$result = $conn->query("SELECT * FROM bills 
WHERE username='$username' AND status='Unpaid'
ORDER BY id DESC LIMIT 1");

$row = $result->fetch_assoc();

if(!$row){
    echo "<h2 style='text-align:center;color:red;margin-top:50px;'>
    No Unpaid Bills Available
    </h2>";
    exit();
}

/* Payment Process */
if(isset($_POST['pay'])){
    $bill_id = $row['id'];

    $conn->query("UPDATE bills 
    SET status='Paid' 
    WHERE id='$bill_id'");

    header("Location: receipt.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Pay Bill</title>

<style>
body{
margin:0;
font-family:Segoe UI;
background:#f1f4f9;
}

.payment-box{
width:500px;
margin:60px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 15px rgba(0,0,0,0.2);
}

h2{
text-align:center;
color:#003366;
margin-bottom:20px;
}

.row{
display:flex;
justify-content:space-between;
margin:10px 0;
font-size:18px;
}

button{
width:100%;
padding:12px;
margin-top:20px;
background:#28a745;
color:white;
border:none;
font-size:16px;
border-radius:5px;
cursor:pointer;
}

button:hover{
background:#218838;
}
</style>

</head>
<body>

<div class="payment-box">

<h2>Electricity Bill Payment</h2>
<div class="row">
<span>Bill Number:</span>
<span><?php echo $row['bill_no']; ?></span>
</div>

<div class="row">
<span>Meter Number:</span>
<span><?php echo $row['meter_no']; ?></span>
</div>

<div class="row">
<span>Units Consumed:</span>
<span><?php echo $row['units']; ?> Units</span>
</div>

<div class="row">
<span>Rate per Unit:</span>
<span>₹8</span>
</div>

<div class="row">
<span>Total Amount:</span>
<span><strong>₹<?php echo $row['amount']; ?></strong></span>
</div>

<hr>

<form method="POST">
<button name="pay">Pay Now</button>
</form>

</div>

</body>
</html>