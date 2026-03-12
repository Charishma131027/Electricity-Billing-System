<?php
include 'db.php';
session_start();
$user = $_SESSION['username'];
$r = $conn->query("SELECT * FROM bills 
WHERE username='$user'
ORDER BY id DESC LIMIT 1");


$row=$r->fetch_assoc();
?>

<div style="width:600px;margin:auto;
border:2px solid black;padding:20px;">

<h2 align="center">
ELECTRICITY BILL
</h2>

<hr>

<p><b>User:</b>
<?php echo $row['username']; ?></p>

<p><b>Date:</b>
<?php echo $row['bill_date']; ?></p>

<p><b>Units:</b>
<?php echo $row['units']; ?></p>

<p><b>Amount:</b>
₹<?php echo $row['amount']; ?></p>

<p><b>Status:</b>
<?php echo $row['status']; ?></p>

<hr>

<button onclick="window.print()">
Print
</button>

</div>