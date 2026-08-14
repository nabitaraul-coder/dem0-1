<?php
session_start();
include("config/config.php");

if(isset($_POST['save']))
{

$category=$_POST['category'];

$title=$_POST['title'];

$description=$_POST['description'];

$price=$_POST['price'];

$status=$_POST['status'];

$sql="INSERT INTO menu_items(category_id,title,description,price,status)
VALUES('$category','$title','$description','$price','$status')";

mysqli_query($conn,$sql);

header("Location: menu.php");
exit();

}

$cat=mysqli_query($conn,"SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>

<head>

<title>Add Menu</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Add Menu Item</h2>

<form method="POST">

<label>Category</label>

<select name="category" class="form-control">

<?php

while($c=mysqli_fetch_assoc($cat))
{

?>

<option value="<?php echo $c['id']; ?>">

<?php echo $c['title']; ?>

</option>

<?php

}

?>

</select>

<br>

<label>Food Name</label>

<input type="text" name="title" class="form-control" required>

<br>

<label>Description</label>

<textarea name="description" class="form-control"></textarea>

<br>

<label>Price</label>

<input type="number" name="price" class="form-control" required>

<br>

<label>Status</label>

<select name="status" class="form-control">

<option>Available</option>

<option>Unavailable</option>

</select>

<br>

<button class="btn btn-success" name="save">

Save

</button>

<a href="menu.php" class="btn btn-secondary">

Back

</a>

</form>

</div>

</body>

</html>