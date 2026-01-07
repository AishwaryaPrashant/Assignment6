<?php
// d. Edit and update employee details using PHP and MySQL.

include 'dbconnect.php';
$id = 2;
$result = mysqli_query($conn, "SELECT * FROM employees WHERE emp_id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $position = $_POST['position'];
    $salary = $_POST['salary'];



    mysqli_query($conn, "UPDATE employees SET name='$name', email='$email', position='$position', salary='$salary' WHERE emp_id=$id");
    mysqli_close($conn);
    header("Location: displayem.php");
}
?>
<!DOCTYPE html>
<html>  
<body>
    <h2>Edit Customer Details</h2>
    <form method="POST" action="">
        Name: <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>
        Email: <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br><br>
        Position: <input type="text" name="position" value="<?php echo $row['position']; ?>" required><br><br>
        Salary: <input type="text" name="salary" value="<?php echo $row['salary']; ?>" required><br><br>
        <input type="submit" name="update" value="Update">
    </form>
</body>
</html>