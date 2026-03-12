<?php
session_start();
include("db.php");

if($_SESSION['role']!="admin"){
    header("Location:index.php");
}

if(isset($_POST['generate'])){

    $username=$_POST['username'];
    $units=$_POST['units'];
$meter_no="MTR".rand(10000,99999);
    $amount=$units*8;
    $date=date("Y-m-d");
 $bill_no = "EB2026-".str_pad($num,4,"0",STR_PAD_LEFT);
    $conn->query("INSERT INTO bills
    (bill_no,meter_no,username,units,amount,status,bill_date)
    VALUES
    ('$bill_no','$meter_no','$username','$units','$amount','Unpaid','$date')");
}
?>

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

/* Form Card */
.card{
    background:white;
    padding:20px;
    border-radius:8px;
    color:black;
}

.card input{
    width:100%;
    padding:10px;
    margin:8px 0;
}

.card button{
    width:100%;
    padding:10px;
    background:#0a3d62;
    color:white;
    border:none;
    cursor:pointer;
}

/* Receipt Style Bill */
.bill-box{
    background:white;
    width:420px;
    padding:25px;
    margin-top:30px;
    border-radius:10px;
    box-shadow:0 10px 25px rgba(0,0,0,0.4);
    color:black;
}

.bill-box .header{
    text-align:center;
    border-bottom:2px dashed #ccc;
    padding-bottom:10px;
}

.bill-row{
    display:flex;
    justify-content:space-between;
    margin:10px 0;
}

.total{
    border-top:2px dashed #ccc;
    padding-top:10px;
    font-weight:bold;
    font-size:18px;
    color:#0a3d62;
}

.status{
    margin-top:10px;
    padding:6px;
    text-align:center;
    background:#ffcccc;
    color:#b30000;
    font-weight:bold;
    border-radius:5px;
}

.bill-box button{
    width:100%;
    margin-top:15px;
    padding:10px;
    background:#0a3d62;
    color:white;
    border:none;
    cursor:pointer;
}

@media print{
    .sidebar, .card, h2, .content > h2{
        display:none;
    }
    body{
        background:white;
    }
}

</style>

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

<h2>Generate Electricity Bill</h2>

<div class="card" >
<form method="post">
<label>Customer Username</label>
<input type="text" name="username" required>

<label>Units Consumed</label>
<input type="number" name="units" required>

<button name="generate">Generate Bill</button>
</form>
</div>

<?php if(isset($_POST['generate'])){ ?>

<!-- PROFESSIONAL RECEIPT -->

<div class="bill-box">

<div class="header">
<h2>ANDHRA PRADESH ELECTRICITY BOARD</h2>
<h3>Electricity Consumption Bill</h3>
</div>
<div class="bill-row">
<span>Bill Number:</span>
<span><?php echo $bill_no; ?></span>
</div>

<div class="bill-row">
<span>Meter Number:</span>
<span><?php echo $meter_no; ?></span>
</div>
<div class="bill-row">
<span>Customer Username:</span>
<span><?php echo $username; ?></span>
</div>

<div class="bill-row">
<span>Units Consumed:</span>
<span><?php echo $units; ?></span>
</div>

<div class="bill-row">
<span>Rate per Unit:</span>
<span>₹ 8</span>
</div>

<div class="bill-row total">
<span>Total Amount:</span>
<span>₹ <?php echo $amount; ?></span>
</div>

<div class="bill-row">
<span>Bill Date:</span>
<span><?php echo $date; ?></span>
</div>

<div class="status">
Status: UNPAID
</div>

<button onclick="window.print()">Print Bill</button>

</div>

<?php } ?>

</div>