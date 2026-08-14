<?php
session_start();
include("config/config.php");

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users
            WHERE username='$username'
            AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0)
    {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['user'] = $row['username'];
        $_SESSION['role'] = $row['role_id'];

        header("Location: dashboard.php");
        exit();
    }
    else
    {
        $error = "Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cafe Nova | Login</title>

<!-- Google Fonts -->

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link
href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@400;500;600&display=swap"
rel="stylesheet">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">


<style>

/* =========================
   GENERAL
========================= */

body{

    margin:0;

    min-height:100vh;

    background:
        linear-gradient(
            135deg,
            #f8f5f0,
            #f5e9e2
        );

    font-family:'Poppins', sans-serif;

    color:#3f3935;

    display:flex;

    align-items:center;

    justify-content:center;

}


/* =========================
   LOGIN WRAPPER
========================= */

.login-wrapper{

    width:100%;

    max-width:1000px;

    padding:30px;

}


/* =========================
   LOGIN CARD
========================= */

.login-card{

    background:#ffffff;

    border-radius:28px;

    overflow:hidden;

    box-shadow:
        0 15px 40px rgba(80,60,45,0.12);

    display:flex;

    min-height:560px;

}


/* =========================
   LEFT CAFE SECTION
========================= */

.cafe-side{

    width:45%;

    background:
        linear-gradient(
            145deg,
            #e9c7ba,
            #d8a99a
        );

    padding:50px 40px;

    display:flex;

    flex-direction:column;

    align-items:center;

    justify-content:center;

    text-align:center;

    position:relative;

}


/* Decorative circles */

.cafe-side::before{

    content:"";

    position:absolute;

    width:180px;

    height:180px;

    border-radius:50%;

    background:rgba(255,255,255,0.18);

    top:-60px;

    left:-60px;

}

.cafe-side::after{

    content:"";

    position:absolute;

    width:140px;

    height:140px;

    border-radius:50%;

    background:rgba(255,255,255,0.15);

    bottom:-40px;

    right:-40px;

}


/* Coffee icon */

.coffee-icon{

    font-size:70px;

    margin-bottom:15px;

    position:relative;

    z-index:2;

}


/* Cafe name */

.cafe-name{

    font-family:'Playfair Display', serif;

    font-size:42px;

    font-weight:700;

    color:#403029;

    margin-bottom:5px;

    position:relative;

    z-index:2;

}


/* Tagline */

.cafe-tagline{

    font-size:14px;

    font-weight:500;

    color:#5c473c;

    letter-spacing:1.5px;

    position:relative;

    z-index:2;

}


/* Decorative line */

.decorative-line{

    width:55px;

    height:3px;

    background:#82977f;

    border-radius:10px;

    margin:20px auto;

}


/* =========================
   RIGHT SIDE
========================= */

.login-side{

    width:55%;

    padding:60px 65px;

    display:flex;

    flex-direction:column;

    justify-content:center;

}


/* Login heading */

.login-title{

    font-family:'Playfair Display', serif;

    font-size:34px;

    font-weight:700;

    color:#403029;

    margin-bottom:8px;

}


/* Subtitle */

.login-subtitle{

    color:#665950;

    font-size:14px;

    font-weight:400;

    margin-bottom:30px;

}


/* =========================
   FORM
========================= */

.form-label{

    font-size:14px;

    font-weight:600;

    color:#403630;

    margin-bottom:8px;

}


.form-control{

    border:1px solid #d8cec6;

    border-radius:12px;

    padding:12px 15px;

    font-family:'Poppins', sans-serif;

    font-size:14px;

    color:#403630;

    background:#fcfaf8;

}


.form-control::placeholder{

    color:#95877f;

}


.form-control:focus{

    border-color:#d8a99a;

    box-shadow:
        0 0 0 3px rgba(216,169,154,0.18);

    background:white;

}


/* =========================
   LOGIN BUTTON
========================= */

.login-btn{

    width:100%;

    border:none;

    border-radius:12px;

    padding:13px;

    margin-top:10px;

    background:#82977f;

    color:white;

    font-family:'Poppins', sans-serif;

    font-size:14px;

    font-weight:600;

    transition:0.3s;

}


.login-btn:hover{

    background:#6f866c;

    transform:translateY(-2px);

}


/* =========================
   ERROR
========================= */

.error-box{

    background:#f9e2df;

    color:#984b43;

    border:1px solid #efc6c1;

    border-radius:10px;

    padding:10px 14px;

    font-size:13px;

    font-weight:500;

    margin-bottom:20px;

}


/* =========================
   FOOTER
========================= */

.login-footer{

    text-align:center;

    margin-top:25px;

    font-size:12px;

    color:#74675f;

    font-weight:400;

    line-height:1.8;

}


/* =========================
   MOBILE
========================= */

@media(max-width:768px){

    .login-wrapper{

        padding:15px;

    }

    .login-card{

        flex-direction:column;

    }

    .cafe-side{

        width:100%;

        padding:40px 20px;

        min-height:300px;

    }

    .login-side{

        width:100%;

        padding:40px 30px;

    }

    .cafe-name{

        font-size:35px;

    }

}

</style>

</head>


<body>


<div class="login-wrapper">


    <div class="login-card">


        <!-- LEFT CAFE SECTION -->

        <div class="cafe-side">

            <div class="coffee-icon">
                ☕
            </div>

            <div class="cafe-name">
                Cafe Nova
            </div>

            <div class="decorative-line"></div>

            <div class="cafe-tagline">
                MANAGEMENT SYSTEM
            </div>

        </div>


        <!-- RIGHT LOGIN SECTION -->

        <div class="login-side">


            <h1 class="login-title">
                Welcome Back
            </h1>


            <p class="login-subtitle">
                Sign in to manage your Cafe Nova dashboard.
            </p>


            <?php

            if(isset($error))
            {

                echo '
                <div class="error-box">
                    ⚠️ '.$error.'
                </div>
                ';

            }

            ?>


            <form method="POST">


                <!-- USERNAME -->

                <div class="mb-3">

                    <label class="form-label">
                        Username
                    </label>

                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        placeholder="Enter your username"
                        required
                    >

                </div>


                <!-- PASSWORD -->

                <div class="mb-3">

                    <label class="form-label">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter your password"
                        required
                    >

                </div>


                <!-- LOGIN BUTTON -->

                <button
                    type="submit"
                    name="login"
                    class="login-btn">

                    ☕ Login to Cafe Nova

                </button>


            </form>


            <div class="login-footer">

                © 2026 Cafe Nova Management System

                <br>

                BCA 4th Semester Project

            </div>


        </div>


    </div>


</div>


</body>

</html>