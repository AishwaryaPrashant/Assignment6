<?php

// a. Create Insert form to insert details of a customer and insert the records in database. (assume database name “PU”, table name “record” and fields are required)

include "dbconnect.php";
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO Record (name, email, phone) VALUES ('$name', '$email', '$phone')";
    mysqli_query($conn, $sql);
    header("Location: view.php");
}
?>
<!DOCTYPE html>
<html>

<body>
    <h2>Insert Customer Details</h2>
    <form method="POST" action="">
        Name: <input type="text" name="name" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Phone: <input type="text" name="phone" required><br><br>
        <input type="submit" value="Insert">
    </form>
</body>
</html>