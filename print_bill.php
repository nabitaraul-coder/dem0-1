<?php
session_start();
include("config/config.php");

if(!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$order = mysqli_query($conn,"
    SELECT orders.*, users.name AS staff_name
    FROM orders
    LEFT JOIN users
    ON orders.staff_id = users.id
    WHERE orders.id='$id'
");

$orderData = mysqli_fetch_assoc($order);

if(!$orderData)
{
    die("Bill not found.");
}

$item = mysqli_query($conn,"
    SELECT order_items.*, menu_items.title
    FROM order_items
    LEFT JOIN menu_items
    ON order_items.item_id = menu_items.id
    WHERE order_items.order_id='$id'
");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cafe Nova | Bill #<?php echo $orderData['id']; ?></title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#f8f5f1;
    font-family:Arial, sans-serif;
    color:#3d2b1f;
}

.bill{
    max-width:700px;
    margin:40px auto;
    background:white;
    padding:35px;
    border-radius:18px;
    box-shadow:0 5px 20px rgba(0,0,0,.10);
}

.logo{
    text-align:center;
}

.logo-icon{
    font-size:45px;
}

.logo h1{
    font-size:30px;
    font-weight:bold;
    margin:5px 0;
}

.logo p{
    color:#8b7b70;
    margin-bottom:20px;
}

.bill-info{
    background:#f8f5f1;
    padding:18px;
    border-radius:12px;
    margin:20px 0;
}

.bill-info p{
    margin:5px 0;
}

.table th{
    background:#3b2418;
    color:white;
}

.table td,
.table th{
    padding:12px;
}

.total-box{
    text-align:right;
    margin-top:20px;
}

.total-box h2{
    color:#6f4530;
    font-weight:bold;
}

.thank-you{
    text-align:center;
    margin-top:25px;
    color:#6f4530;
    font-weight:bold;
}

.actions{
    text-align:center;
    margin-top:30px;
}


/* PRINT */

@media print{

    body{
        background:white;
    }

    .bill{
        max-width:100%;
        margin:0;
        padding:10px;
        box-shadow:none;
        border:none;
    }

    .actions{
        display:none;
    }

    .bill-info{
        background:white;
        border:1px solid #ddd;
    }

    .table th{
        background:#eee !important;
        color:#000 !important;
    }

}

</style>

</head>

<body>


<div class="bill">


    <!-- HEADER -->

    <div class="logo">

        <div class="logo-icon">
            ☕
        </div>

        <h1>
            Cafe Nova
        </h1>

        <p>
            Cafe Management System
        </p>

    </div>


    <hr>


    <!-- BILL INFORMATION -->

    <div class="bill-info">

        <p>
            <b>Bill No:</b>
            #<?php echo $orderData['id']; ?>
        </p>

        <p>
            <b>Customer:</b>
            <?php echo htmlspecialchars($orderData['customer_name']); ?>
        </p>

        <p>
            <b>Staff:</b>
            <?php echo htmlspecialchars($orderData['staff_name']); ?>
        </p>

        <p>
            <b>Date:</b>
            <?php echo $orderData['order_date']; ?>
        </p>

    </div>


    <!-- ITEMS -->

    <table class="table table-bordered">

        <thead>

            <tr>

                <th>Food</th>

                <th class="text-center">
                    Qty
                </th>

                <th class="text-end">
                    Price
                </th>

                <th class="text-end">
                    Subtotal
                </th>

            </tr>

        </thead>


        <tbody>

        <?php

        while($row = mysqli_fetch_assoc($item))
        {

        ?>

            <tr>

                <td>
                    <?php echo htmlspecialchars($row['title']); ?>
                </td>

                <td class="text-center">
                    <?php echo $row['quantity']; ?>
                </td>

                <td class="text-end">
                    Rs.
                    <?php echo number_format($row['price'],2); ?>
                </td>

                <td class="text-end">
                    Rs.
                    <?php echo number_format($row['subtotal'],2); ?>
                </td>

            </tr>

        <?php

        }

        ?>

        </tbody>

    </table>


    <!-- TOTAL -->

    <div class="total-box">

        <h2>

            Total:
            Rs.
            <?php
            echo number_format(
                $orderData['total_amount'],
                2
            );
            ?>

        </h2>

    </div>


    <hr>


    <!-- THANK YOU -->

    <div class="thank-you">

        ❤️ Thank You for Visiting Cafe Nova! ❤️

        <br>

        <small>
            We hope to see you again.
        </small>

    </div>


    <!-- BUTTONS -->

    <div class="actions">

        <button
            onclick="window.print()"
            class="btn btn-success"
        >
            🖨 Print Bill
        </button>

        <a
            href="bill.php"
            class="btn btn-secondary"
        >
            ← Back
        </a>

    </div>


</div>


</body>

</html>