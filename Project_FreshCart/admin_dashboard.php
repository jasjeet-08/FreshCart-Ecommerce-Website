<?php
include 'includes/header.php';

if($_SESSION['role'] != 'admin') {
    die("Access Denied");
}
?>

<h1>Admin Dashboard</h1>

<div class="admin-buttons">

    <a href="manage_products.php">
        <button>
            Manage Products
        </button>
    </a>

    <a href="manage_orders.php">
        <button>
            Manage Orders
        </button>
    </a>

</div>

<?php include 'includes/footer.php'; ?>