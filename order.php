<?php
session_start();
include("config/config.php");

if(!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}

/* Search Orders */

if(isset($_GET['search']))
{
    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $sql = "SELECT orders.*, users.name AS staff_name
            FROM orders
            LEFT JOIN users ON orders.staff_id = users.id
            WHERE orders.customer_name LIKE '%$search%'
            OR users.name LIKE '%$search%'
            ORDER BY orders.id DESC";
}
else
{
    $sql = "SELECT orders.*, users.name AS staff_name
            FROM orders
            LEFT JOIN users ON orders.staff_id = users.id
            ORDER BY orders.id DESC";
}

$result = mysqli_query($conn,$sql);

if(!$result)
{
    die(mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cafe Nova | Orders</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background:#f8f5f0;
    color:#403630;
}

.sidebar{
    width:245px;
    height:100vh;
    position:fixed;
    left:0;
    top:0;
    background:#fffaf7;
    border-right:1px solid #eadfd8;
    padding:28px 18px;
}

.logo{
    text-align:center;
    margin-bottom:35px;
}

.logo-icon{
    font-size:42px;
}

.logo h2{
    font-family:'Playfair Display',serif;
    font-size:27px;
    font-weight:700;
}

.logo p{
    font-size:11px;
    color:#8a766b;
}

.nav-link{
    color:#62554d;
    padding:12px 15px;
    border-radius:12px;
    margin-bottom:7px;
    display:block;
    text-decoration:none;
}

.nav-link:hover{
    background:#f5e5df;
}

.nav-link.active{
    background:#e9c7ba;
    color:#403029;
}

.main{
    margin-left:245px;
    padding:35px 40px;
}

.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.page-header h1{
    font-family:'Playfair Display',serif;
    font-size:30px;
}

.order-box{
    background:#fff;
    border-radius:20px;
    padding:25px;
    box-shadow:0 5px 18px rgba(80,60,45,.08);
}

.table thead th{
    background:#3b2418;
    color:white;
    border:none;
    padding:15px;
}

.table tbody td{
    padding:15px;
}

.table tbody tr:hover{
    background:#faf5f0;
}

.total{
    font-weight:bold;
    color:#6f4530;
}

.empty{
    text-align:center;
    padding:40px;
}

footer{
    text-align:center;
    margin-top:40px;
    color:#82766e;
    font-size:13px;
}

@media(max-width:768px){

.sidebar{
width:100%;
height:auto;
position:relative;
}

.main{
margin-left:0;
padding:20px;
}

.page-header{
display:block;
}

}

</style>

</head>

<body>

<div class="sidebar">

<div class="logo">

<div class="logo-icon">☕</div>

<h2>Cafe Nova</h2>

<p>MANAGEMENT SYSTEM</p>

</div>

<a href="dashboard.php" class="nav-link">🏠 Dashboard</a>

<a href="category.php" class="nav-link">📂 Categories</a>

<a href="menu.php" class="nav-link">🍔 Menu</a>

<a href="staff.php" class="nav-link">👨‍🍳 Staff</a>

<a href="order.php" class="nav-link active">🧾 Orders</a>

<a href="bill.php" class="nav-link">💵 Bills</a>

<hr>

<a href="logout.php" class="nav-link">🚪 Logout</a>

</div>

<div class="main">

<div class="page-header">

<div>

<h1>🧾 Order Management</h1>

<p>Manage Cafe Nova customer orders.</p>

</div>

<div>

<a href="dashboard.php" class="btn btn-secondary">Dashboard</a>

<a href="add_order.php" class="btn btn-success">+ New Order</a>

</div>

</div>

<div class="order-box">

<form method="GET" class="mb-4">

<div class="input-group">

<input
type="text"
name="search"
class="form-control"
placeholder="Search customer or staff..."
value="<?php echo isset($_GET['search'])?htmlspecialchars($_GET['search']):''; ?>">

<button class="btn btn-primary">🔍 Search</button>

<a href="order.php" class="btn btn-secondary">Reset</a>

</div>

</form>

<div class="table-responsive">

<table class="table table-bordered">

<thead>

<tr>

<th>ID</th>

<th>Customer</th>

<th>Staff</th>

<th>Date</th>

<th>Total</th>

<th>Action</th>

</tr>

</thead>

<tbody>