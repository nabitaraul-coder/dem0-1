<?php

include("config/config.php");

if(isset($_POST['save']))
{

$title=$_POST['title'];

$description=$_POST['description'];

mysqli_query($conn,"INSERT INTO categories(title,description)
VALUES('$title','$description')");

header("Location: category.php");

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Add Category</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Add Category</h2>

<form method="POST">

<label>Category Name</label>

<input type="text" name="title" class="form-control" required>

<br>

<label>Description</label>

<textarea name="description" class="form-control"></textarea>

<br>

<button class="btn btn-success" name="save">Save</button>

<a href="category.php" class="btn btn-secondary">Back</a>

</form>

</div>

</body>

</html>