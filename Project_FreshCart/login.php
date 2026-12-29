<?php

session_start();

include 'config/db.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$message = "";

if(isset($_POST['login'])) {

    $email = $_POST['email'];

    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['user_id'];

            $_SESSION['username'] = $user['username'];

            $_SESSION['role'] = $user['role'];

            header("Location: index.php");

            exit();

        } else {

            $message = "Invalid password";
        }

    } else {

        $message = "User not found";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Login</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<h2>Login</h2>

<form method="POST">

    <input
        type="email"
        name="email"
        placeholder="Email"
        required
    >

    <input
        type="password"
        name="password"
        placeholder="Password"
        required
    >

    <button type="submit" name="login">
        Login
    </button>

</form>

<p><?php echo $message; ?></p>

</body>
</html>