<?php 
session_start(); 
include 'db.php'; 

if(!isset($_SESSION['username'])){
    header("Location:index.php");
    exit();
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html>
<head>
<title>View Bills</title>

<style>

<style>

body{
margin:0;
font-family:Segoe UI;
background:#f1f4f9;
}

.content{
width:100%;
padding:20px;
box-sizing:border-box;
}

.bill-box{
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
width:100%;
max-width:1200px;
margin:auto;   /* ✅ This centers table */
}

h2{
color:#003366;
text-align:center;
}

table{
width:100%;
border-collapse:collapse;
}

th, td{
padding:12px;
text-align:center;
border:1px solid #ddd;
}

th{
background:#003366;
color:white;
}

tr:nth-child(even){
background:#f9f9f9;
}

</style>
</style>
</head>

<body>

<div class="content">

<div class="bill-box">

<h2>Electricity Bill Details</h2>

<table>
<tr>
<th>Bill No</th>
<th>Meter No</th>
<th>Units</th>
<th>Amount</th>
<th>Status</th>
<th>Date</th>
</tr>

<?php
$r = $conn->query("SELECT * FROM bills WHERE username='$username'");
while($row = $r->fetch_assoc()){
echo "<tr>
<td>{$row['bill_no']}</td>
<td>{$row['meter_no']}</td>
<td>{$row['units']}</td>
<td>₹ {$row['amount']}</td>
<td>{$row['status']}</td>
<td>{$row['bill_date']}</td>
</tr>";
}
?>

</table>

</div>

</div>

</body>
</html>