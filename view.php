<?php
// b. Display the records of the table “record” in proper order

include "dbconnect.php";
$result = mysqli_query($conn, "SELECT * FROM Record order by id asc");
mysqli_close($conn);
?>
<!DOCTYPE html>
<html>
    <body>
        <h2> View Customer Details</h2>
        <table border="1" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
            </tr>
            <?php
             while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
                    <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure to delete this record?')">Delete</a>
            </tr>
            <?php } ?>
        </table>
        <br>
        <a href="insert.php"><button>Insert New Record</button></a>
    </body>
</html>