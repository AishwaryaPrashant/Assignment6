<?php

// a. Create a form to insert employee details and store them in the database.
include 'dbconnect.php';
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $position = $_POST['position'];
    $salary = $_POST['salary'];

    $sql = "INSERT INTO employees (name, email, position, salary) VALUES ('$name', '$email', '$position', '$salary')";
    mysqli_query($conn, $sql);
    header("Location: displayem.php");
}
?>
<!DOCTYPE html>
<html>

<body>
    <h2>Insert Employee Details</h2>
    <form method="POST" action="">
        Name: <input type="text" name="name" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Position: <input type="text" name="position" required><br><br>
        Salary: <input type="text" name="salary" required><br><br>
        <input type="submit" value="Insert">
    </form>
</body>
</html>