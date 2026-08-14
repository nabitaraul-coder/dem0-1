<?php
session_start();
include("config/config.php");

if(!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}

/* Dashboard Counts */

$category_count = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM categories")
);

$menu_count = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM menu_items")
);

$staff_count = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM users WHERE role_id=2")
);

$order_count = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM orders")
);


/* Total Sales */

$sales_result = mysqli_query(
    $conn,
    "SELECT SUM(total_amount) AS total_sales FROM orders"
);

$sales_row = mysqli_fetch_assoc($sales_result);

$total_sales = $sales_row['total_sales'];

if($total_sales == NULL)
{
    $total_sales = 0;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cafe Nova | Dashboard</title>


<!-- Google Fonts -->

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link
href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@400;500;600&display=swap"
rel="stylesheet">


<!-- Bootstrap -->

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">


<style>

/* =========================
   GENERAL
========================= */

body{

    margin:0;

    font-family:'Poppins', sans-serif;

    background:#f8f5f0;

    color:#403630;

}


/* =========================
   SIDEBAR
========================= */

.sidebar{

    width:245px;

    height:100vh;

    position:fixed;

    left:0;

    top:0;

    background:#fffaf7;

    border-right:1px solid #eadfd8;

    padding:28px 18px;

    color:#403630;

}


/* =========================
   LOGO
========================= */

.logo{

    text-align:center;

    margin-bottom:35px;

}


.logo-icon{

    font-size:42px;

    margin-bottom:5px;

}


.logo h2{

    font-family:'Playfair Display', serif;

    font-size:27px;

    font-weight:700;

    color:#403029;

    margin:0;

}


.logo p{

    font-size:11px;

    font-weight:500;

    letter-spacing:1px;

    color:#8a766b;

    margin-top:5px;

}


/* =========================
   NAVIGATION
========================= */

.nav-link{

    color:#62554d;

    padding:12px 15px;

    border-radius:12px;

    margin-bottom:7px;

    text-decoration:none;

    display:block;

    font-size:14px;

    font-weight:500;

    transition:0.3s;

}


.nav-link:hover{

    background:#f5e5df;

    color:#684d41;

}


.nav-link.active{

    background:#e9c7ba;

    color:#403029;

    font-weight:600;

}


.sidebar hr{

    border:0;

    border-top:1px solid #e5d9d2;

    margin:25px 5px;

}


/* =========================
   MAIN CONTENT
========================= */

.main{

    margin-left:245px;

    padding:35px 40px;

}


/* =========================
   TOP BAR
========================= */

.topbar{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:35px;

}


.welcome h1{

    font-family:'Playfair Display', serif;

    font-size:32px;

    font-weight:700;

    color:#403029;

    margin-bottom:6px;

}


.welcome p{

    color:#6f625b;

    font-size:14px;

    margin:0;

}


/* =========================
   USER BOX
========================= */

.user-box{

    background:#ffffff;

    padding:10px 18px;

    border-radius:30px;

    border:1px solid #eee3dc;

    box-shadow:0 4px 15px rgba(80,60,45,.06);

    color:#4e433d;

    font-size:14px;

    font-weight:500;

}


/* =========================
   STAT CARDS
========================= */

.stat-card{

    background:#ffffff;

    border:none;

    border-radius:20px;

    padding:23px;

    box-shadow:0 5px 18px rgba(80,60,45,.07);

    transition:.3s;

    height:100%;

}


.stat-card:hover{

    transform:translateY(-5px);

    box-shadow:0 10px 25px rgba(80,60,45,.11);

}


/* =========================
   STAT ICON
========================= */

.stat-icon{

    width:52px;

    height:52px;

    border-radius:15px;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:25px;

    margin-bottom:15px;

}


/* Different soft colors */

.category-icon{

    background:#e5f0e2;

}


.menu-icon{

    background:#e4edf8;

}


.staff-icon{

    background:#f9ead9;

}


.order-icon{

    background:#e4f2f3;

}


/* =========================
   STAT TEXT
========================= */

.stat-title{

    color:#756960;

    font-size:13px;

    font-weight:500;

}


.stat-number{

    font-family:'Playfair Display', serif;

    color:#403029;

    font-size:32px;

    font-weight:700;

    margin:3px 0 15px;

}


/* =========================
   MANAGE BUTTONS
========================= */

.manage-btn{

    border-radius:9px;

    font-size:12px;

    font-weight:500;

    padding:6px 14px;

}


/* =========================
   SECTION TITLE
========================= */

.section-title{

    margin-top:40px;

    margin-bottom:18px;

    font-family:'Playfair Display', serif;

    font-size:22px;

    font-weight:700;

    color:#403029;

}


/* =========================
   QUICK ACTIONS
========================= */

.action-card{

    background:#ffffff;

    border:none;

    border-radius:18px;

    padding:22px;

    text-decoration:none;

    color:#403630;

    display:block;

    box-shadow:0 5px 18px rgba(80,60,45,.06);

    transition:.3s;

    height:100%;

}


.action-card:hover{

    transform:translateY(-5px);

    color:#684d41;

    box-shadow:0 10px 25px rgba(80,60,45,.10);

}


.action-icon{

    width:48px;

    height:48px;

    border-radius:14px;

    background:#f5e5df;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:24px;

    margin-bottom:13px;

}


.action-card h5{

    font-family:'Playfair Display', serif;

    font-size:18px;

    font-weight:700;

    margin-bottom:6px;

}


.action-card p{

    color:#766960;

    font-size:13px;

    margin:0;

}


/* =========================
   SALES CARD
========================= */

.sales-card{

    background:

        linear-gradient(
            135deg,
            #82977f,
            #71876e
        );

    color:white;

    border-radius:20px;

    padding:27px;

    box-shadow:0 7px 20px rgba(80,100,75,.15);

}


.sales-card p{

    color:#edf3eb;

    font-size:14px;

    margin-bottom:5px;

}


.sales-card h2{

    font-family:'Playfair Display', serif;

    font-size:34px;

    font-weight:700;

    margin:0;

}


.sales-card .btn{

    border-radius:10px;

    font-size:13px;

    font-weight:500;

}


/* =========================
   FOOTER
========================= */

footer{

    text-align:center;

    margin-top:50px;

    padding:20px;

    color:#82766e;

    font-size:12px;

}


footer hr{

    border-color:#e4d9d2;

    margin-bottom:20px;

}


/* =========================
   MOBILE
========================= */

@media(max-width:768px){

    .sidebar{

        width:100%;

        height:auto;

        position:relative;

        padding:20px;

    }


    .main{

        margin-left:0;

        padding:25px 20px;

    }


    .topbar{

        display:block;

    }


    .user-box{

        display:inline-block;

        margin-top:15px;

    }

}

</style>

</head>


<body>


<!-- =========================
     SIDEBAR
========================= -->

<div class="sidebar">


    <div class="logo">

        <div class="logo-icon">
            ☕
        </div>

        <h2>
            Cafe Nova
        </h2>

        <p>
            MANAGEMENT SYSTEM
        </p>

    </div>


    <a href="dashboard.php"
       class="nav-link active">

        🏠 Dashboard

    </a>


    <a href="category.php"
       class="nav-link">

        📂 Categories

    </a>


    <a href="menu.php"
       class="nav-link">

        🍔 Menu

    </a>


    <a href="staff.php"
       class="nav-link">

        👨‍🍳 Staff

    </a>


    <a href="order.php"
       class="nav-link">

        🧾 Orders

    </a>


    <a href="bill.php"
       class="nav-link">

        💵 Bills

    </a>


    <hr>


    <a href="logout.php"
       class="nav-link">

        🚪 Logout

    </a>


</div>



<!-- =========================
     MAIN CONTENT
========================= -->

<div class="main">


    <!-- TOP BAR -->

    <div class="topbar">


        <div class="welcome">

            <h1>
                Good Day! 👋
            </h1>

            <p>
                Welcome to your Cafe Nova dashboard.
            </p>

        </div>


        <div class="user-box">

            👤

            <?php echo $_SESSION['user']; ?>

        </div>


    </div>



    <!-- =========================
         STATISTICS
    ========================= -->

    <div class="row g-4">


        <!-- CATEGORY -->

        <div class="col-lg-3 col-md-6">

            <div class="stat-card">


                <div class="stat-icon category-icon">

                    📂

                </div>


                <div class="stat-title">

                    Total Categories

                </div>


                <div class="stat-number">

                    <?php echo $category_count; ?>

                </div>


                <a href="category.php"
                   class="btn btn-sm btn-outline-success manage-btn">

                    Manage

                </a>


            </div>

        </div>



        <!-- MENU -->

        <div class="col-lg-3 col-md-6">

            <div class="stat-card">


                <div class="stat-icon menu-icon">

                    🍔

                </div>


                <div class="stat-title">

                    Menu Items

                </div>


                <div class="stat-number">

                    <?php echo $menu_count; ?>

                </div>


                <a href="menu.php"
                   class="btn btn-sm btn-outline-primary manage-btn">

                    Manage

                </a>


            </div>

        </div>



        <!-- STAFF -->

        <div class="col-lg-3 col-md-6">

            <div class="stat-card">


                <div class="stat-icon staff-icon">

                    👨‍🍳

                </div>


                <div class="stat-title">

                    Staff Members

                </div>


                <div class="stat-number">

                    <?php echo $staff_count; ?>

                </div>


                <a href="staff.php"
                   class="btn btn-sm btn-outline-warning manage-btn">

                    Manage

                </a>


            </div>

        </div>



        <!-- ORDERS -->

        <div class="col-lg-3 col-md-6">

            <div class="stat-card">


                <div class="stat-icon order-icon">

                    🧾

                </div>


                <div class="stat-title">

                    Total Orders

                </div>


                <div class="stat-number">

                    <?php echo $order_count; ?>

                </div>


                <a href="order.php"
                   class="btn btn-sm btn-outline-info manage-btn">

                    Manage

                </a>


            </div>

        </div>


    </div>



    <!-- =========================
         QUICK ACTIONS
    ========================= -->

    <div class="section-title">

        Quick Actions

    </div>


    <div class="row g-4">


        <div class="col-md-4">


            <a href="add_category.php"
               class="action-card">


                <div class="action-icon">

                    📂

                </div>


                <h5>

                    Add Category

                </h5>


                <p>

                    Create a new food category.

                </p>


            </a>


        </div>



        <div class="col-md-4">


            <a href="add_menu.php"
               class="action-card">


                <div class="action-icon">

                    🍔

                </div>


                <h5>

                    Add Menu Item

                </h5>


                <p>

                    Add a new food or beverage.

                </p>


            </a>


        </div>



        <div class="col-md-4">


            <a href="order.php"
               class="action-card">


                <div class="action-icon">

                    🧾

                </div>


                <h5>

                    Manage Orders

                </h5>


                <p>

                    View and manage customer orders.

                </p>


            </a>


        </div>


    </div>



    <!-- =========================
         SALES
    ========================= -->

    <div class="section-title">

        Sales Overview

    </div>


    <div class="sales-card">


        <p>

            Total Sales

        </p>


        <h2>

            Rs.
            <?php echo number_format($total_sales, 2); ?>

        </h2>


        <a href="bill.php"
           class="btn btn-light btn-sm mt-3">

            View Bills →

        </a>


    </div>



    <!-- =========================
         FOOTER
    ========================= -->

    <footer>

        <hr>

        <p>

            © 2026 Cafe Nova Management System

        </p>

        <p>
            BCA 4th Semester Project
        </p>
    </footer>
</div>
</body>

</html>