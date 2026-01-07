<?php
include 'dbconnect.php';
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = $_POST['email'];
    $password = $_POST['password'];
    //Hash the password before storing (for security)
    $hashedpassword = password_hash($password, PASSWORD_DEFAULT);


    // Check if user already exists
    $checkUserQuery = "SELECT * FROM Users WHERE email = '$email'";
    $checkResult = mysqli_query($conn,$checkUserQuery);

    if(mysqli_num_rows($checkResult) > 0){
        echo "<p>Email already registered. Please <a href='Login.php'>login</a> or use a different email.</p>";
    } else {
        // Insert new user
        $insertQuery = "INSERT INTO Users (email, password) VALUES ('$email', '$hashedpassword')";
        $insertResult = mysqli_query($conn, $insertQuery);
        if(mysqli_query($conn, $insertQuery)){
            echo "Registration successful. You can now <a href='Login.php'>login</a>.";
        } else {
            echo "Error: " . $insertQuery . "<br>" . $conn->error;
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> User Registeration</title>
    
</head>
<body>
    <h2>Register New User</h2>
    <form method ="post" action="">
        
        
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br><br>
        
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>
        
        <input type="submit" name = "login" value="Register">
    </form>
    <br>
    Already user exists? <a href="login.php">Login here</a>
</body>
</html>
