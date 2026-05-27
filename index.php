<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Employee Dashboard</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<style>

*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body{
    background: #0f172a;
    color: white;
}

/* Navbar */

.navbar{
    width: 100%;
    background:#1b1e1fc7;

    display: flex;
    justify-content: space-between;
    align-items: center;

    padding: 15px 8%;

    position: sticky;
    top: 0;

    z-index: 1000;
}

.logo{
    font-size: 28px;
    font-weight: bold;
    color: #38bdf8;
}

.nav-links{
    display: flex;
    list-style: none;
}

.nav-links li{
    margin-left: 25px;
}

.nav-links li a{
    text-decoration: none;
    color: white;
    font-size: 17px;
    transition: 0.3s;
}

.nav-links li a:hover{
    color: #38bdf8;
}

/* Mobile Menu */

.menu-icon{
    display: none;
    font-size: 28px;
    cursor: pointer;
}

/* Hero Section */

.hero{
    min-height: 90vh;

    display: flex;
    justify-content: center;
    align-items: center;

    padding: 20px;
}

/* Welcome Box */

.dashboard-box{

    width: 100%;
    max-width: 900px;

    padding: 80px 40px;

    border-radius: 25px;

    text-align: center;

    background:
    linear-gradient(
        135deg,
        rgba(56,189,248,0.15),
        rgba(139,92,246,0.15)
    );

    border: 1px solid rgba(255,255,255,0.1);

    box-shadow:
    0px 10px 40px rgba(0,0,0,0.4);
}

/* Heading */

.dashboard-box h1{

    font-size: 60px;
    font-weight: bold;

    line-height: 1.3;

    background:
    linear-gradient(
        90deg,
        #38bdf8,
        #8b5cf6,
        #ec4899
    );

    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;

    margin-bottom: 20px;
}

/* Subtitle */

.dashboard-box p{

    font-size: 20px;

    color: #cbd5e1;

    letter-spacing: 1px;
}

/* Responsive */

@media(max-width:768px){

    .menu-icon{
        display: block;
    }

    .nav-links{

        position: absolute;

        top: 70px;
        left: -100%;

        width: 100%;

        background: #111827;

        flex-direction: column;

        text-align: center;

        transition: 0.4s;

        padding: 20px 0;
    }

    .nav-links.active{
        left: 0;
    }

    .nav-links li{
        margin: 18px 0;
    }

    .dashboard-box{
        padding: 60px 25px;
    }

    .dashboard-box h1{
        font-size: 38px;
    }

    .dashboard-box p{
        font-size: 16px;
    }
}
</style>
</head>

<body>

<!-- Navbar -->

<nav class="navbar">

    <div class="logo">
        EmployeeMS
    </div>

    <ul class="nav-links" id="navLinks">

        <li>
            <a href="index.php">Home</a>
        </li>

        <li>
            <a href="register_employee.php">
                Register Employee
            </a>
        </li>

        <li>
            <a href="display_employee.php">
                View Employees
            </a>
        </li>

        <li>
            <a href="logout.php">
                Logout
            </a>
        </li>

    </ul>

    <div class="menu-icon" id="menuIcon">
        <i class="fas fa-bars"></i>
    </div>

</nav>

<!-- Hero Section -->

<section class="hero">

    <div class="dashboard-box">

        <h1>
            Welcome,
            <?php echo $_SESSION['username']; ?>
            👋
        </h1>

        <p>
            Employee Management System Dashboard
        </p>

    </div>

</section>
<script>

const menuIcon = document.getElementById("menuIcon");

const navLinks = document.getElementById("navLinks");

menuIcon.addEventListener("click", () => {

    navLinks.classList.toggle("active");

});

</script>

</body>
</html>