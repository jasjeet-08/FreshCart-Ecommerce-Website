<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>

    <title>FreshCart</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<nav>

    <a href="index.php">Home</a>

<?php if(isset($_SESSION['user_id'])) { ?>

    <a href="cart.php">Cart</a>

    <a href="orders.php">Orders</a>

<?php if($_SESSION['role'] == 'admin') { ?>

    <a href="admin_dashboard.php">Admin</a>

<?php } ?>

    <a href="logout.php">Logout</a>

<?php } else { ?>

    <a href="login.php">Login</a>

    <a href="register.php">Register</a>

<?php } ?>

</nav>

<hr>