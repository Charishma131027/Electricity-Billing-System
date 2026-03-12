<?php
session_start();
include("db.php");

if($_SESSION['role']!="admin"){
    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Bills</title>

<style>

body{
    margin:0;
    font-family:Segoe UI;
    background:linear-gradient(to right,#082b4d,#0a3d62);
}

/* Sidebar */
.sidebar{
    width:220px;
    height:100vh;
    background:#061f36;
    position:fixed;
    padding:20px;
}

.sidebar h2{
    color:white;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:10px 0;
}

.sidebar a:hover{
    color:#00c3ff;
}

/* Content */
.content{
    margin-left:240px;
    padding:30px;
    color:white;
}

/* Table */
table{
    width:100%;
    border-collapse:collapse;
    background:white;
    color:black;
    border-radius:8px;
    overflow:hidden;
}

th, td{
    padding:12px;
    text-align:center;
}

th{
    background:#0a3d62;
    color:white;
}

tr:nth-child(even){
    background:#f2f2f2;
}

button{
    padding:8px 16px;
    border:none;
    border-radius:6px;
    background:linear-gradient(45deg,#0a3d62,#074173);
    color:white;
    font-size:14px;
    cursor:pointer;
    transition:0.3s ease;
}

button:hover{
    background:linear-gradient(45deg,#00c3ff,#0072ff);
    transform:scale(1.05);
}

/* Card (Update Box) */
.card{
    background:white;
    color:black;
    padding:25px;
    border-radius:12px;
    width:450px;
    margin-top:30px;
    box-shadow:0 12px 30px rgba(0,0,0,0.4);
    animation:fadeIn 0.4s ease-in-out;
}

.card h3{
    text-align:center;
    margin-bottom:15px;
    color:#0a3d62;
}

.card label{
    font-weight:600;
    font-size:14px;
}

.card input,
.card select{
    width:100%;
    padding:10px;
    margin:6px 0 12px 0;
    border-radius:6px;
    border:1px solid #ccc;
}

.card input:focus,
.card select:focus{
    border-color:#0a3d62;
    outline:none;
    box-shadow:0 0 5px rgba(10,61,98,0.4);
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(10px);}
    to{opacity:1; transform:translateY(0);}
}

.edit-btn{
    display:inline-block;
    padding:6px 14px;
    background:#28a745;
    color:white;
    border-radius:5px;
    text-decoration:none;
    font-size:13px;
    transition:0.3s;
}

.edit-btn:hover{
    background:#1e7e34;
    transform:scale(1.05);
}

</style>

</head>
<body>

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

<h2>Customer Bills</h2>

<?php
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

$statusColor = ($row['status']=="Paid") ? "green" : "red";

echo "<tr>
<td>{$row['id']}</td>
<td>{$row['username']}</td>
<td>{$row['units']}</td>
<td>₹ {$row['amount']}</td>
<td style='color:$statusColor;font-weight:bold;'>{$row['status']}</td>
<td>{$row['bill_date']}</td>
<td>
<a href='update.php?edit={$row['id']}'class='edit-btn'>Edit</a>
</td>
</tr>";
}
echo "</table>";
?>

<?php
if(isset($_GET['edit'])){

$id=$_GET['edit'];
$res=$conn->query("SELECT * FROM bills WHERE id='$id'");
$data=$res->fetch_assoc();
?>

<div class="card">

<h3>Update Bill Details</h3>

<form method="post">

<input type="hidden" name="id" value="<?php echo $data['id']; ?>">

<label>Username</label>
<input type="text" name="username"
value="<?php echo $data['username']; ?>" required>

<label>Units</label>
<input type="number" id="units" name="units"
value="<?php echo $data['units']; ?>" required>

<label>Amount</label>
<input type="number" id="amount" name="amount"
value="<?php echo $data['amount']; ?>" required>

<label>Status</label>
<select name="status" required>
<option value="Unpaid" <?php if($data['status']=="Unpaid") echo "selected"; ?>>Unpaid</option>
<option value="Paid" <?php if($data['status']=="Paid") echo "selected"; ?>>Paid</option>
</select>

<label>Bill Date</label>
<input type="date" name="bill_date"
value="<?php echo $data['bill_date']; ?>" required>

<button name="update">Update Bill</button>

</form>

</div>

<?php } ?>

<?php
if(isset($_POST['update'])){

$id=$_POST['id'];
$username=$_POST['username'];
$units=$_POST['units'];
$amount=$_POST['amount'];
$status=$_POST['status'];
$bill_date=$_POST['bill_date'];

$conn->query("UPDATE bills SET 
username='$username',
units='$units',
amount='$amount',
status='$status',
bill_date='$bill_date'
WHERE id='$id'");

echo "<script>alert('Bill Updated Successfully');window.location='update.php';</script>";
}
?>

</div>

<script>
document.addEventListener("input", function(){
    var units=document.getElementById("units");
    var amount=document.getElementById("amount");
    if(units && amount){
        amount.value = units.value * 8;
    }
});
</script>

</body>
</html>