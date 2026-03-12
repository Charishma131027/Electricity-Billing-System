<?php
session_start();
include("db.php");

if($_SESSION['role']!="admin"){
header("Location:index.php");
}

$cust=$conn->query("SELECT COUNT(*) as totalcust 
FROM users WHERE role='customer'");
$c=$cust->fetch_assoc();

$units=$conn->query("SELECT SUM(units) as totalunits 
FROM bills");
$u=$units->fetch_assoc();

$amount=$conn->query("SELECT SUM(amount) as totalamt 
FROM bills WHERE status='Paid'");
$a=$amount->fetch_assoc();
?>

<link rel="stylesheet" href="style.css">

<div class="sidebar">
<h2>⚡ EB Admin</h2>
<a href="admin_dashboard.php">Dashboard</a>
<a href="generate_bill_admin.php">Generate Bill</a>
<a href="search.php">Search Bill</a>
<a href="update.php">Update Bill</a>
<a href="delete.php">Delete Bill</a>
<a href="total_report.php">Total Report</a>
<a href="logout.php">Logout</a>
</div>

<div class="content">

<h2>Total Payment Report</h2>

<div class="card">
<h3>Total Customers</h3>
<h1><?php echo $c['totalcust']; ?></h1>
</div>

<div class="card">
<h3>Total Units Consumed</h3>
<h1><?php echo $u['totalunits']; ?></h1>
</div>

<div class="card">
<h3>Total Amount Collected</h3>
<h1>₹ <?php echo $a['totalamt']; ?></h1>
</div>

</div>