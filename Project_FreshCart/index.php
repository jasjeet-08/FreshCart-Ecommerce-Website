<?php

include 'config/db.php';
include 'includes/header.php';

$search = "";

$sql = "SELECT * FROM products";

if(isset($_GET['search']) && !empty($_GET['search'])) {

    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $sql = "SELECT * FROM products
            WHERE name LIKE '%$search%'
            OR category LIKE '%$search%'";
}

$result = mysqli_query($conn, $sql);

?>

<h1>FreshCart Grocery Store</h1>

<form method="GET">

    <input
        type="text"
        name="search"
        placeholder="Search products"
        value="<?php echo $search; ?>"
    >

    <button type="submit">
        Search
    </button>

</form>

<div class="products">

<?php

if(mysqli_num_rows($result) > 0) {

    while($row = mysqli_fetch_assoc($result)) {

?>

<div class="product-card">

    <img
        src="uploads/<?php echo $row['image']; ?>"
        width="150"
        height="150"
    >

    <h3><?php echo $row['name']; ?></h3>

    <p><?php echo $row['description']; ?></p>

    <p>
        Price: $<?php echo $row['price']; ?>
    </p>

    <p>
        Category: <?php echo $row['category']; ?>
    </p>

    <p>
        Stock: <?php echo $row['stock']; ?>
    </p>

    <form action="add_to_cart.php" method="POST">

        <input
            type="hidden"
            name="product_id"
            value="<?php echo $row['product_id']; ?>"
        >

        <input
            type="number"
            name="quantity"
            value="1"
            min="1"
        >

        <button type="submit">
            Add to Cart
        </button>

    </form>

</div>

<?php

    }

} else {

    echo "<h3>No products found</h3>";
}

?>

</div>

<?php include 'includes/footer.php'; ?> 