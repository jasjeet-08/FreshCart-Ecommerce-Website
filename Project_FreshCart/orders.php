<?php
include 'config/db.php';
include 'includes/header.php';

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM orders WHERE user_id=$user_id ORDER BY order_date DESC";
$result = mysqli_query($conn, $sql);
?>

<h2>My Orders</h2>

<table border="1" >
<tr>
    <th>Order ID</th>
    <th>Total</th>
    <th>Status</th>
    <th>Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['order_id']; ?></td>
    <td>$<?php echo $row['total_price']; ?></td>
    <td><?php echo $row['status']; ?></td>
    <td><?php echo $row['order_date']; ?></td>
</tr>
<?php } ?>

</table>

<?php include 'includes/footer.php'; ?>