<?php session_start(); 
if(!isset($_SESSION['username']) || $_SESSION['role'] != 'admin'){
    header("Location: index.php");
    exit();
}
?>
<link rel="stylesheet" href="style.css">

<div class="sidebar">
<h2>EB Admin</h2>
<a href="admin_dashboard.php">Dashboard</a>
<a href="generate_bill_admin.php">Generate Bill</a>
<a href="search.php">Search Bill</a>
<a href="update.php">Update Bill</a>
<a href="delete.php">Delete Bill</a>
<a href="total_report.php">Total Report</a>
<a href="logout.php">Logout</a>
</div>

<div class="content">
<h1>Admin Dashboard</h1>

<div class="card"><h3>Generate Bill</h3></div>
<div class="card"><h3>Search Bill</h3></div>
<div class="card"><h3>Reports</h3></div>
<div class="card"><h3>Total Revenue</h3></div>

</div>