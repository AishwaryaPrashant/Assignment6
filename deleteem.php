<?php
//  c. Delete an employee record based on Employee ID.

include 'dbconnect.php';
$id=1;
$sql = "DELETE FROM employees WHERE emp_id=$id";
if (mysqli_query($conn, $sql)) {    
    echo "Record deleted successfully";
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
$id = $_GET['id'];

mysqli_close($conn);
header("Location: displayem.php");
?>