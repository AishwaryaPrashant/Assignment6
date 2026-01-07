<?php

// 3. Write a PHP code for a user registration system that stores user details (name, email, password) in a MySQL database and allows users to log in to the system.
include 'dbconnect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $email = $_POST['email'];
    $password = $_POST['password'];

    $checkUserQuery = "SELECT * FROM Users WHERE email = '$email'";
    $checkResult = mysqli_query($conn, $checkUserQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        $user = mysqli_fetch_assoc($checkResult);
        if (password_verify($password, $user['password'])) {
            $_SESSION['email'] = $email;
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<p>Invalid email or password.</p>";
        }
    } else {
        echo "<p>No user found with that email.</p>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    
</head> 
<body>
    <div class="container">
        <h2>Login</h2>
        <form  method="POST" >
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" value ="Login">Login</button>
        </form>
        <p>New User? <a href="Register.php">Register here</a></p>
    </div>
</body>
</html>