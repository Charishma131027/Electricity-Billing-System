<?php
session_start();
include 'db.php';

$user = $_SESSION['username'];

$r = $conn->query("SELECT * FROM bills
WHERE username='$user'
ORDER BY id DESC LIMIT 1");

$row = $r->fetch_assoc();
if(!$row){
echo "<h2 style='text-align:center;color:red;'>
No Bill Generated Yet
</h2>";
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">

<style>
.bill-box{
width:600px;
margin:30px auto;
padding:20px;
border:2px solid #000;
background:#fff;
}

.header{
text-align:center;
font-size:20px;
font-weight:bold;
margin-bottom:10px;
}

.row{
display:flex;
justify-content:space-between;
margin:5px 0;
}

.print-btn{
margin-top:20px;
padding:10px;
background:#007bff;
color:white;
border:none;
}
</style>

</head>
<body>

<div class="bill-box">

<div class="header">
ELECTRICITY BILL RECEIPT
</div>

<hr>

<div class="row">
<span>Consumer Name:</span>
<span><?php echo $user; ?></span>
</div>

<div class="row">
<span>Bill Date:</span>
<span><?php echo $row['bill_date']; ?></span>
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
<span>₹<?php echo $row['amount']; ?></span>
</div>

<div class="row">
<span>Status:</span>
<span><?php echo $row['status']; ?></span>
</div>

<hr>

<div style="text-align:center;">
<button class="print-btn"
onclick="window.print()">Print Receipt</button>
</div>

</div>

</body>
</html>