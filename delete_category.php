<?php

include("config/config.php");

$id=$_GET['id'];

mysqli_query($conn,"DELETE FROM categories WHERE id=$id");

header("Location: category.php");

?>