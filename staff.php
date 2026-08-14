<?php
session_start();
include("config/config.php");

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

/* Search Staff */

$search = isset($_GET['search'])
    ? mysqli_real_escape_string($conn, $_GET['search'])
    : '';

$sql = "SELECT * FROM users
        WHERE role_id=2";

if($search != ''){
    $sql .= " AND name LIKE '%$search%'";
}

$sql .= " ORDER BY id DESC";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cafe Nova | Staff</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    background:#f8f5f0;
    color:#403630;
    font-family:'Poppins',sans-serif;
}

/* SIDEBAR */

.sidebar{
    width:235px;
    height:100vh;
    position:fixed;
    background:#fffaf7;
    border-right:1px solid #eadfd8;
    padding:25px 15px;
}

.logo{
    text-align:center;
    margin-bottom:30px;
}

.logo-icon{
    font-size:38px;
}

.logo h2{
    font-family:'Playfair Display',serif;
    color:#403029;
    margin:5px 0;
}

.logo p{
    font-size:11px;
    letter-spacing:1px;
    color:#8a766b;
}

.nav-link{
    display:block;
    text-decoration:none;
    color:#62554d;
    padding:12px 14px;
    border-radius:11px;
    margin-bottom:6px;
    font-size:14px;
}

.nav-link:hover,
.nav-link.active{
    background:#e9c7ba;
    color:#403029;
    font-weight:600;
}

/* MAIN */

.main{
    margin-left:235px;
    padding:35px;
}

/* HEADER */

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.header h1{
    font-family:'Playfair Display',serif;
    font-weight:700;
    color:#403029;
}

.header p{
    color:#81736b;
    margin:0;
    font-size:14px;
}

.btn{
    border-radius:9px;
}

.add-btn{
    background:#82977f;
    color:white;
    border:0;
}

.add-btn:hover{
    background:#6f866c;
    color:white;
}

/* CONTENT */

.box{
    background:white;
    padding:25px;
    border-radius:18px;
    box-shadow:0 5px 18px rgba(80,60,45,.07);
}

/* SEARCH */

.form-control{
    border:1px solid #ddd4cd;
    padding:11px;
    border-radius:9px;
}

.search-btn{
    background:#82977f;
    color:white;
    border:0;
}

.reset-btn{
    background:#f1ebe7;
    color:#62554d;
    border:0;
}

/* TABLE */

.table{
    margin-top:20px;
    vertical-align:middle;
}

.table thead th{
    background:#f5e5df;
    color:#403630;
    border:0;
    padding:14px;
}

.table tbody td{
    padding:14px;
    border-color:#eee5df;
}

.table tbody tr:hover{
    background:#fcf8f5;
}

/* STAFF NAME */

.staff-name{
    font-weight:600;
    color:#403630;
}

/* ACTION BUTTONS */

.edit-btn{
    background:#f8ead8;
    color:#87643f;
    border:0;
}

.delete-btn{
    background:#f8e1df;
    color:#9a514b;
    border:0;
}

/* EMPTY */

.empty{
    text-align:center;
    padding:40px !important;
    color:#8a7b73;
}

/* FOOTER */

footer{
    text-align:center;
    margin-top:40px;
    color:#82766e;
    font-size:12px;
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

    .header{
        display:block;
    }

    .header .btn{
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

        <p>MANAGEMENT SYSTEM</p>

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

    <a href="staff.php" class="nav-link active">
        👨‍🍳 Staff
    </a>

    <a href="order.php" class="nav-link">
        🧾 Orders
    </a>

    <a href="bill.php" class="nav-link">
        💵 Bills
    </a>

    <hr>

    <a href="logout.php" class="nav-link">
        🚪 Logout
    </a>

</div>


<!-- MAIN -->

<div class="main">

    <div class="header">

        <div>

            <h1>👨‍🍳 Staff Management</h1>

            <p>
                Manage Cafe Nova staff members.
            </p>

        </div>

        <div>

            <a href="dashboard.php" class="btn btn-light">
                ← Dashboard
            </a>

            <a href="add_staff.php" class="btn add-btn">
                + Add Staff
            </a>

        </div>

    </div>


    <div class="box">

        <!-- SEARCH -->

        <form method="GET">

            <div class="input-group">

                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search staff by name..."
                    value="<?php echo htmlspecialchars($search); ?>"
                >

                <button class="btn search-btn">
                    🔍 Search
                </button>

                <a href="staff.php" class="btn reset-btn">
                    Reset
                </a>

            </div>

        </form>


        <!-- TABLE -->

        <div class="table-responsive">

            <table class="table">

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Username</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                <?php if(mysqli_num_rows($result) > 0){ ?>

                    <?php while($row=mysqli_fetch_assoc($result)){ ?>

                    <tr>

                        <td>
                            #<?php echo $row['id']; ?>
                        </td>

                        <td class="staff-name">
                            <?php echo htmlspecialchars($row['name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['phone']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['email']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['username']); ?>
                        </td>

                        <td>

                            <a
                                href="edit_staff.php?id=<?php echo $row['id']; ?>"
                                class="btn btn-sm edit-btn">
                                ✏ Edit
                            </a>

                            <a
                                href="delete_staff.php?id=<?php echo $row['id']; ?>"
                                class="btn btn-sm delete-btn"
                                onclick="return confirm('Are you sure you want to delete this staff member?');">
                                🗑 Delete
                            </a>

                        </td>

                    </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>

                        <td colspan="6" class="empty">
                            👨‍🍳 No staff members found.
                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>


    <footer>

        <hr>

        © 2026 Cafe Nova Management System
        <br>
        BCA 4th Semester Project

    </footer>

</div>

</body>
</html>