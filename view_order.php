<?php
session_start();
include("config/config.php");

if(!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM orders WHERE id='$id'");

$order = mysqli_fetch_assoc($result);

if(!$order)
{
    echo "Order not found.";
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>

<title>View Order - Cafe Nova</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5ede3;
}

.order-box{
    max-width:700px;
    margin:50px auto;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,0.15);
}

</style>

</head>

<body>

<div class="order-box">

<h2 class="text-center mb-4">
☕ Cafe Nova
</h2>

<h4 class="text-center mb-4">
Order Details
</h4>

<table class="table table-bordered">

<tr>
    <th>Order ID</th>
    <td><?php echo $order['id']; ?></td>
</tr>

<tr>
    <th>Customer</th>
    <td><?php echo $order['customer_name']; ?></td>
</tr>

<tr>
    <th>Staff</th>
    <td><?php echo $order['staff_id']; ?></td>
</tr>

<tr>
    <th>Date</th>
    <td><?php echo $order['order_date']; ?></td>
</tr>

<tr>
    <th>Total Amount</th>
    <td>
        Rs. <?php echo $order['total_amount']; ?>
    </td>
</tr>

</table>

<div class="text-center">

<a href="order.php" class="btn btn-secondary">
Back to Orders
</a>

<a href="print_bill.php?id=<?php echo $order['id']; ?>" 
   class="btn btn-success">
Print Bill
</a>

</div>

</div>

</body>

</html>