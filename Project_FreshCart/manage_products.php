<?php
include 'config/db.php';
include 'includes/header.php';

if($_SESSION['role'] != 'admin') {
    die("Access Denied");
}

if(isset($_POST['add_product'])) {

    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];

    $image = $_FILES['image']['name'];
    $temp = $_FILES['image']['tmp_name'];

    move_uploaded_file($temp, "uploads/$image");

    $sql = "INSERT INTO products(name, description, price, image, category, stock)
            VALUES('$name','$description','$price','$image','$category','$stock')";

    mysqli_query($conn, $sql);
}

$products = mysqli_query($conn, "SELECT * FROM products");
?>

<h2>Manage Products</h2>

<form method="POST" enctype="multipart/form-data">

    <input type="text" name="name" placeholder="Product Name" required>

    <textarea name="description" placeholder="Description"></textarea>

    <input type="number" step="0.01" name="price" placeholder="Price" required>

    <input type="text" name="category" placeholder="Category">

    <input type="number" name="stock" placeholder="Stock">

    <input type="file" name="image" required>

    <button type="submit" name="add_product">Add Product</button>

</form>

<hr>

<table border="1">
<tr>
    <th>Name</th>
    <th>Price</th>
    <th>Stock</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($products)) { ?>
<tr>
    <td><?php echo $row['name']; ?></td>
    <td>$<?php echo $row['price']; ?></td>
    <td><?php echo $row['stock']; ?></td>
    <td>
        <a href="delete_product.php?id=<?php echo $row['product_id']; ?>">
            Delete
        </a>
    </td>
</tr>
<?php } ?>

</table>

<?php include 'includes/footer.php'; ?>