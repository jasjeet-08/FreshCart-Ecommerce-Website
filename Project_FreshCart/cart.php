<?php

include 'includes/header.php';
include 'config/db.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$total = 0;

?>

<h2>Your Cart</h2>

<?php

if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {

    foreach($_SESSION['cart'] as $product_id => $quantity) {

        $sql = "SELECT * FROM products WHERE product_id='$product_id'";

        $result = mysqli_query($conn, $sql);

        $product = mysqli_fetch_assoc($result);

        $subtotal = $product['price'] * $quantity;

        $total += $subtotal;

?>

<div class="product-card">

    <img
        src="uploads/<?php echo $product['image']; ?>"
        width="120"
    >

    <h3><?php echo $product['name']; ?></h3>

    <p>Price: $<?php echo $product['price']; ?></p>

    <p>Quantity: <?php echo $quantity; ?></p>

    <p>Subtotal: $<?php echo $subtotal; ?></p>

</div>

<hr>

<?php

    }

?>

<h2>Total: $<?php echo number_format($total,2); ?></h2>

<a href="checkout.php">

    <button>
        Proceed To Checkout
    </button>

</a>

<?php

} else {

    echo "<h3>Your cart is empty.</h3>";
}

?>

<?php include 'includes/footer.php'; ?>