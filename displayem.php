<?php
// b. Display all employee records in proper format.

include 'dbconnect.php';
$result = mysqli_query($conn, "SELECT * FROM employees order by emp_id asc");
mysqli_close($conn);
?>
<!DOCTYPE html>
<html>
    <body>
        <h2> View Employee Details</h2>
        <table border="1" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Position</th>
                <th>Salary</th>
            </tr>
            <?php
             while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['emp_id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['position']; ?></td>
                <td><?php echo $row['salary']; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $row['emp_id']; ?>">Edit</a> |
                    <a href="delete.php?id=<?php echo $row['emp_id']; ?>" onclick="return confirm('Are you sure to delete this employee record?')">Delete</a>
             </td>    
            </tr>
            <?php } ?>
        </table>
        <br>
        <a href="insertem.php"><button>Insert New Employee</button></a>
    </body>
</html>