<?php

session_start();

if(isset($_POST['product_id'])) {

    $product_id = $_POST['product_id'];

    $quantity = $_POST['quantity'];

    /*
    CREATE CART SESSION
    */
    if(!isset($_SESSION['cart'])) {

        $_SESSION['cart'] = array();
    }

    /*
    IF PRODUCT EXISTS
    */
    if(isset($_SESSION['cart'][$product_id])) {

        $_SESSION['cart'][$product_id] += $quantity;

    } else {

        $_SESSION['cart'][$product_id] = $quantity;
    }
}

header("Location: cart.php");
exit();
?>