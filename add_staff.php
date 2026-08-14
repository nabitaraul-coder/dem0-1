<?php

include("config/config.php");

if(isset($_POST['save']))
{

$name=$_POST['name'];
$address=$_POST['address'];
$phone=$_POST['phone'];
$email=$_POST['email'];
$username=$_POST['username'];
$password=$_POST['password'];

mysqli_query($conn,"INSERT INTO users(name,address,phone,email,username,password,role_id)

VALUES('$name','$address','$phone','$email','$username','$password',2)");

header("Location: staff.php");
exit();

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Add Staff</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Add Staff</h2>

<form method="POST">

<label>Name</label>

<input type="text" name="name" class="form-control" required>

<br>

<label>Address</label>

<input type="text" name="address" class="form-control">

<br>

<label>Phone</label>

<input type="text" name="phone" class="form-control">

<br>

<label>Email</label>

<input type="email" name="email" class="form-control">

<br>

<label>Username</label>

<input type="text" name="username" class="form-control" required>

<br>

<label>Password</label>

<input type="password" name="password" class="form-control" required>

<br>

<button class="btn btn-success" name="save">Save</button>

<a href="staff.php" class="btn btn-secondary">Back</a>

</form>

</div>

</body>

</html>