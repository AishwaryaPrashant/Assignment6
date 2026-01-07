<?php
//  c. Delete the records from database and display in proper format.

include "dbconnect.php";

$id=1;
$sql = "DELETE FROM Record WHERE id=$id";
if (mysqli_query($conn, $sql)) {    
    echo "Record deleted successfully";
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
$id = $_GET['id'];
// mysqli_query($conn, "DELETE FROM employees WHERE emp_id=$id");

mysqli_close($conn);
header("Location: view.php");
?>
