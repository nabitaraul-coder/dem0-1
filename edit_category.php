<?php

include("config/config.php");

$id=$_GET['id'];

$data=mysqli_query($conn,"SELECT * FROM categories WHERE id=$id");

$row=mysqli_fetch_assoc($data);

if(isset($_POST['update']))
{

$title=$_POST['title'];

$description=$_POST['description'];

mysqli_query($conn,"UPDATE categories
SET title='$title',
description='$description'
WHERE id=$id");

header("Location: category.php");

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Edit Category</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Edit Category</h2>

<form method="POST">

<label>Category Name</label>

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

<button class="btn btn-primary" name="update">Update</button>

</form>

</div>

</body>

</html>