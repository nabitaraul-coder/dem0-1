<?php

include("config/config.php");

$id=$_GET['id'];

mysqli_query($conn,"DELETE FROM order_items WHERE order_id=$id");

mysqli_query($conn,"DELETE FROM orders WHERE id=$id");

header("Location: order.php");

?>