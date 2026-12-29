<?php
include 'config/db.php';
include 'includes/header.php';

if($_SESSION['role'] != 'admin') {
    die("Access Denied");
}

if(isset($_POST['update_status'])) {

    $order_id = $_POST['order_id'];
    $status = $_POST['status'];

    $sql = "UPDATE orders
            SET status='$status'
            WHERE order_id=$order_id";

    mysqli_query($conn, $sql);
}

$orders = mysqli_query($conn, "SELECT * FROM orders");
?>

<h2>Manage Orders</h2>

<table border="1">
<tr>
    <th>Order ID</th>
    <th>Total</th>
    <th>Status</th>
    <th>Update</th>
</tr>

<?php while($row = mysqli_fetch_assoc($orders)) { ?>
<tr>
    <td><?php echo $row['order_id']; ?></td>
    <td>$<?php echo $row['total_price']; ?></td>
    <td><?php echo $row['status']; ?></td>
    <td>

<form method="POST">

<input type="hidden" name="order_id"
value="<?php echo $row['order_id']; ?>">

<select name="status">
    <option>Pending</option>
    <option>Shipped</option>
    <option>Delivered</option>
</select>

<button type="submit" name="update_status">
Update
</button>

</form>

    </td>
</tr>
<?php } ?>

</table>

<?php include 'includes/footer.php'; ?>