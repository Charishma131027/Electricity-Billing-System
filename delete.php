<?php
session_start();
include("db.php");

if($_SESSION['role']!="admin"){
header("Location:index.php");
}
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

<h2>Delete Customer Bills</h2>

<?php

if(isset($_GET['delete'])){
$id=$_GET['delete'];

$conn->query("DELETE FROM bills WHERE id='$id'");

echo "<script>alert('Bill Deleted Successfully');
window.location='delete.php';</script>";
}

$result=$conn->query("SELECT * FROM bills");

echo "<table>
<tr>
<th>ID</th>
<th>Username</th>
<th>Units</th>
<th>Amount</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>
</tr>";

while($row=$result->fetch_assoc()){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['username']}</td>
<td>{$row['units']}</td>
<td>₹ {$row['amount']}</td>
<td>{$row['status']}</td>
<td>{$row['bill_date']}</td>
<td>
<a href='delete.php?delete={$row['id']}'
onclick=\"return confirm('Are you sure to delete this bill?')\">
<button style='background:red;'>Delete</button>
</a>
</td>
</tr>";
}

echo "</table>";
?>

</div>