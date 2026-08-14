<?php
session_start();
include("config/config.php");

if(!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}

/* Search Bills */

if(isset($_GET['search']))
{
    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $sql = "SELECT orders.*, users.name AS staff_name
            FROM orders
            LEFT JOIN users ON orders.staff_id = users.id
            WHERE orders.customer_name LIKE '%$search%'
            OR users.name LIKE '%$search%'
            ORDER BY orders.id DESC";
}
else
{
    $sql = "SELECT orders.*, users.name AS staff_name
            FROM orders
            LEFT JOIN users ON orders.staff_id = users.id
            ORDER BY orders.id DESC";
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cafe Nova | Bills</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    margin:0;
    background:#f8f5f1;
    font-family:Arial,sans-serif;
    color:#3d2b1f;
}

/* SIDEBAR */

.sidebar{
    width:240px;
    height:100vh;
    position:fixed;
    left:0;
    top:0;
    background:#3b2418;
    padding:25px 15px;
    color:white;
}

.logo{
    text-align:center;
    margin-bottom:35px;
}

.logo-icon{font-size:40px;}

.logo h2{
    font-size:24px;
    margin:8px 0 3px;
}

.logo p{
    font-size:12px;
    color:#d8c2b2;
}

.nav-link{
    color:#eadbd0;
    padding:13px 15px;
    border-radius:10px;
    margin-bottom:7px;
    text-decoration:none;
    display:block;
}

.nav-link:hover,
.nav-link.active{
    background:#6f4530;
    color:white;
}

/* MAIN */

.main{
    margin-left:240px;
    padding:35px;
}

/* HEADER */

.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.page-header h1{
    font-size:28px;
    font-weight:bold;
    margin-bottom:5px;
}

.page-header p{
    color:#8b7b70;
    margin:0;
}

/* BILL BOX */

.bill-box{
    background:white;
    padding:25px;
    border-radius:18px;
    box-shadow:0 4px 15px rgba(0,0,0,.07);
}

/* TABLE */

.table{
    vertical-align:middle;
}

.table thead th{
    background:#3b2418;
    color:white;
    border:none;
    padding:15px;
}

.table tbody td{
    padding:15px;
}

.table tbody tr:hover{
    background:#faf5f0;
}

.total{
    font-weight:bold;
    color:#6f4530;
}

.empty{
    text-align:center;
    padding:40px;
    color:#8b7b70;
}

/* FOOTER */

footer{
    text-align:center;
    margin-top:40px;
    padding:20px;
    color:#9a8a80;
    font-size:13px;
}

/* MOBILE */

@media(max-width:768px){

    .sidebar{
        width:100%;
        height:auto;
        position:relative;
    }

    .main{
        margin-left:0;
        padding:20px;
    }

    .page-header{
        display:block;
    }

    .page-header .btn{
        margin-top:15px;
    }
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <div class="logo">

        <div class="logo-icon">☕</div>

        <h2>Cafe Nova</h2>

        <p>Management System</p>

    </div>

    <a href="dashboard.php" class="nav-link">
        🏠 Dashboard
    </a>

    <a href="category.php" class="nav-link">
        📂 Categories
    </a>

    <a href="menu.php" class="nav-link">
        🍔 Menu
    </a>

    <a href="staff.php" class="nav-link">
        👨‍🍳 Staff
    </a>

    <a href="order.php" class="nav-link">
        🧾 Orders
    </a>

    <a href="bill.php" class="nav-link active">
        💵 Bills
    </a>

    <hr>

    <a href="logout.php" class="nav-link">
        🚪 Logout
    </a>

</div>


<!-- MAIN -->

<div class="main">

    <!-- HEADER -->

    <div class="page-header">

        <div>

            <h1>💵 Bill Management</h1>

            <p>
                View and print Cafe Nova customer bills.
            </p>

        </div>

        <div>

            <a href="dashboard.php"
               class="btn btn-secondary">

                Dashboard

            </a>

        </div>

    </div>


    <!-- BILL CONTENT -->

    <div class="bill-box">

        <!-- SEARCH -->

        <form method="GET" class="mb-4">

            <div class="input-group">

                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search customer or staff..."
                    value="<?php
                    echo isset($_GET['search'])
                    ? htmlspecialchars($_GET['search'])
                    : '';
                    ?>"
                >

                <button class="btn btn-primary">
                    🔍 Search
                </button>

                <a href="bill.php"
                   class="btn btn-secondary">

                    Reset

                </a>

            </div>

        </form>


        <!-- TABLE -->

        <div class="table-responsive">

            <table class="table table-bordered">

                <thead>

                    <tr>

                        <th>Bill No</th>
                        <th>Customer</th>
                        <th>Staff</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                if(mysqli_num_rows($result) > 0)
                {

                    while($row = mysqli_fetch_assoc($result))
                    {

                ?>

                    <tr>

                        <td>
                            #<?php echo $row['id']; ?>
                        </td>

                        <td>
                            <?php
                            echo htmlspecialchars(
                                $row['customer_name']
                            );
                            ?>
                        </td>

                        <td>
                            <?php
                            echo htmlspecialchars(
                                $row['staff_name']
                            );
                            ?>
                        </td>

                        <td>
                            <?php echo $row['order_date']; ?>
                        </td>

                        <td class="total">

                            Rs.
                            <?php
                            echo number_format(
                                $row['total_amount'],
                                2
                            );
                            ?>

                        </td>

                        <td>

                            <a
                                href="print_bill.php?id=<?php echo $row['id']; ?>"
                                class="btn btn-success btn-sm">

                                🖨 Print

                            </a>

                            <a
                                href="view_order.php?id=<?php echo $row['id']; ?>"
                                class="btn btn-primary btn-sm">

                                👁 View

                            </a>

                        </td>

                    </tr>

                <?php

                    }

                }
                else
                {

                ?>

                    <tr>

                        <td colspan="6"
                            class="empty">

                            💵 No bills found.

                        </td>

                    </tr>

                <?php

                }

                ?>

                </tbody>

            </table>

        </div>

    </div>


    <!-- FOOTER -->

    <footer>

        <hr>

        © 2026 Cafe Nova Management System

        <br>

        BCA 4th Semester Project

    </footer>

</div>

</body>

</html>