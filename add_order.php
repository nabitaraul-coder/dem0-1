<?php
include("config/config.php");

if(isset($_POST['save']))
{
    $customer = $_POST['customer'];
    $item = $_POST['item'];
    $quantity = $_POST['quantity'];
    $staff = 1; // Admin

    $food = mysqli_query($conn,"SELECT * FROM menu_items WHERE id=$item");
    $foodrow = mysqli_fetch_assoc($food);

    $price = $foodrow['price'];
    $total = $price * $quantity;

    mysqli_query($conn,"INSERT INTO orders(customer_name,staff_id,order_date,total_amount)
    VALUES('$customer','$staff',NOW(),'$total')");

    $order_id = mysqli_insert_id($conn);

    mysqli_query($conn,"INSERT INTO order_items(order_id,item_id,quantity,price,subtotal)
    VALUES('$order_id','$item','$quantity','$price','$total')");

    header("Location: order.php");
}

$menu = mysqli_query($conn,"SELECT * FROM menu_items");
?>

<!DOCTYPE html>
<html>
<head>

<title>New Order</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>New Order</h2>

<form method="POST">

<label>Customer Name</label>

<input type="text" name="customer" class="form-control" required>

<br>

<label>Food Item</label>

<select name="item" class="form-control">

<?php while($m=mysqli_fetch_assoc($menu)){ ?>

<option value="<?php echo $m['id']; ?>">

<?php echo $m['title']; ?> (Rs.<?php echo $m['price']; ?>)

</option>

<?php } ?>

</select>

<br>

<label>Quantity</label>

<input type="number" name="quantity" class="form-control" required>

<br>

<button class="btn btn-success" name="save">Place Order</button>

<a href="order.php" class="btn btn-secondary">Back</a>

</form>

</div>

</body>

</html>