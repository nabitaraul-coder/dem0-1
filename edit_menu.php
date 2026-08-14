<?php
include("config/config.php");

$id=$_GET['id'];

$data=mysqli_query($conn,"SELECT * FROM menu_items WHERE id=$id");

$row=mysqli_fetch_assoc($data);

$cat=mysqli_query($conn,"SELECT * FROM categories");

if(isset($_POST['update']))
{

$category=$_POST['category'];

$title=$_POST['title'];

$description=$_POST['description'];

$price=$_POST['price'];

$status=$_POST['status'];

mysqli_query($conn,"UPDATE menu_items
SET
category_id='$category',
title='$title',
description='$description',
price='$price',
status='$status'
WHERE id=$id");

header("Location: menu.php");
exit();

}
?>

<!DOCTYPE html>

<html>

<head>

<title>Edit Menu</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Edit Menu</h2>

<form method="POST">

<label>Category</label>

<select name="category" class="form-control">

<?php

while($c=mysqli_fetch_assoc($cat))
{

?>

<option value="<?php echo $c['id']; ?>"
<?php if($c['id']==$row['category_id']) echo "selected"; ?>>

<?php echo $c['title']; ?>

</option>

<?php

}

?>

</select>

<br>

<label>Food Name</label>

<input type="text"
name="title"
class="form-control"
value="<?php echo $row['title']; ?>">

<br>

<label>Description</label>

<textarea
name="description"
class="form-control"><?php echo $row['description']; ?></textarea>

<br>

<label>Price</label>

<input type="number"
name="price"
class="form-control"
value="<?php echo $row['price']; ?>">

<br>

<label>Status</label>

<select name="status" class="form-control">

<option <?php if($row['status']=="Available") echo "selected"; ?>>Available</option>

<option <?php if($row['status']=="Unavailable") echo "selected"; ?>>Unavailable</option>

</select>

<br>

<button class="btn btn-primary" name="update">

Update

</button>

</form>

</div>

</body>

</html>