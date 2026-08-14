<?php

include("config/config.php");

$id=$_GET['id'];

$data=mysqli_query($conn,"SELECT * FROM users WHERE id=$id");

$row=mysqli_fetch_assoc($data);

if(isset($_POST['update']))
{

$name=$_POST['name'];
$address=$_POST['address'];
$phone=$_POST['phone'];
$email=$_POST['email'];
$username=$_POST['username'];

mysqli_query($conn,"UPDATE users SET

name='$name',
address='$address',
phone='$phone',
email='$email',
username='$username'

WHERE id=$id");

header("Location: staff.php");
exit();

}
?>

<!DOCTYPE html>

<html>

<head>

<title>Edit Staff</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Edit Staff</h2>

<form method="POST">

<label>Name</label>

<input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>">

<br>

<label>Address</label>

<input type="text" name="address" class="form-control" value="<?php echo $row['address']; ?>">

<br>

<label>Phone</label>

<input type="text" name="phone" class="form-control" value="<?php echo $row['phone']; ?>">

<br>

<label>Email</label>

<input type="email" name="email" class="form-control" value="<?php echo $row['email']; ?>">

<br>

<label>Username</label>

<input type="text" name="username" class="form-control" value="<?php echo $row['username']; ?>">

<br>

<button class="btn btn-primary" name="update">Update</button>

</form>

</div>

</body>

</html>