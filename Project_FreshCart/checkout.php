<?php

include 'includes/header.php';
include 'config/db.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

/*
CHECK LOGIN
*/
if(!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();
}

/*
CHECK CART
*/
if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {

    die("Cart is empty.");
}

$total = 0;

/*
CALCULATE TOTAL
*/
foreach($_SESSION['cart'] as $product_id => $quantity) {

    $sql = "SELECT * FROM products WHERE product_id='$product_id'";

    $result = mysqli_query($conn, $sql);

    $product = mysqli_fetch_assoc($result);

    $subtotal = $product['price'] * $quantity;

    $total += $subtotal;
}

/*
INSERT ORDER
*/
$user_id = $_SESSION['user_id'];

$order_sql = "INSERT INTO orders(user_id, total_price)
              VALUES('$user_id', '$total')";

if(mysqli_query($conn, $order_sql)) {

    $order_id = mysqli_insert_id($conn);

    /*
    INSERT ORDER ITEMS
    */
    foreach($_SESSION['cart'] as $product_id => $quantity) {

        $sql = "SELECT * FROM products WHERE product_id='$product_id'";

        $result = mysqli_query($conn, $sql);

        $product = mysqli_fetch_assoc($result);

        $price = $product['price'];

        $item_sql = "INSERT INTO order_items
                    (order_id, product_id, quantity, price)

                    VALUES
                    ('$order_id', '$product_id', '$quantity', '$price')";

        mysqli_query($conn, $item_sql);
    }

    /*
    CLEAR CART
    */
    unset($_SESSION['cart']);

} else {

    die("Order failed: " . mysqli_error($conn));
}

?>

<h2>Order Placed Successfully!</h2>

<p>Your order has been submitted.</p>
<div class="admin-buttons">
<a href="orders.php">
    <button>
    View My Orders
    </button>
</a>
</div>
<?php include 'includes/footer.php'; ?>