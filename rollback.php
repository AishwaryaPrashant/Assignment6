<?php
// 4. Write a PHP program to demonstrate rollback when an error occurs during a multi-step database operation.
// Database connection

$servername = "localhost";
$username = "root";
$password = "";
$database = "Company";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);
// Check connection
if(!$conn){
    die("Connection failed: ". mysqli_connect_error());
}
echo "Connected successfully";




// Start transaction
$conn->begin_transaction();

try {
    // Step 1: Insert a new employee
    $sql1 = "INSERT INTO employees (name, email, position, salary) 
             VALUES ('John Doe', 'john@example.com', 'Developer', 50000)";
    if (!$conn->query($sql1)) {
        throw new Exception("Error in Step 1: " . $conn->error);
    }

    // Step 2: Insert another employee
    $sql2 = "INSERT INTO employees (name, email, position, salary) 
             VALUES ('Jane Smith', 'jane@example.com', 'Designer', 45000)";
    if (!$conn->query($sql2)) {
        throw new Exception("Error in Step 2: " . $conn->error);
    }

    // Step 3: Update an employee salary
    $sql3 = "UPDATE employees SET salary = salary + 5000 WHERE name='John Doe'";
    if (!$conn->query($sql3)) {
        throw new Exception("Error in Step 3: " . $conn->error);
    }

    // Commit transaction if all steps succeed
    $conn->commit();
    echo "Transaction completed successfully.";

} catch (Exception $e) {
    // Rollback transaction if any step fails
    $conn->rollback();
    echo "Transaction failed: " . $e->getMessage();
}

// Close connection
$conn->close();
?>
