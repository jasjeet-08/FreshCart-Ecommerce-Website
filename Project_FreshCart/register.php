<?php
include 'config/db.php';

$message = "";

if(isset($_POST['register'])) {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(username, email, password)
            VALUES('$username', '$email', '$password')";

    if(mysqli_query($conn, $sql)) {
        $message = "Registration successful";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<?php include 'includes/header.php'; ?>

<h2>Register</h2>

<form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="register">Register</button>
</form>

<p><?php echo $message; ?></p>

<?php include 'includes/footer.php'; ?>