<?php
session_start();
include("db.php");

if($_SESSION['role']!="admin"){
header("Location:index.php");
}
?>

<link rel="stylesheet" href="style.css">

<!-- SIDEBAR -->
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

<!-- CONTENT -->
<div class="content">

<h2>🔍 Search Electricity Bill</h2>

<div class="card" style="width:450px;">

<form method="post">

<input type="text" name="username" placeholder="Enter Customer Username" required>

<button name="search">Search Bill</button>

</form>

</div>

<br>

<?php
if(isset($_POST['search'])){

$username=$_POST['username'];

$result=$conn->query("SELECT * FROM bills WHERE username='$username'");

if($result->num_rows>0){

echo "<table>
<tr>
<th>ID</th>
<th>Username</th>
<th>Units</th>
<th>Amount</th>
<th>Status</th>
<th>Date</th>
</tr>";

while($row=$result->fetch_assoc()){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['username']}</td>
<td>{$row['units']}</td>
<td>₹ {$row['amount']}</td>
<td>{$row['status']}</td>
<td>{$row['bill_date']}</td>
</tr>";
}

echo "</table>";

}
else{
echo "<div class='card'><h3>No Bills Found</h3></div>";
}

}
?>

</div>