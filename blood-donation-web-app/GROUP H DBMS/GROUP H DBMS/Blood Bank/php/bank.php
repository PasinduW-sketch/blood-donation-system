<?php
require('connection.php');

// Check if the form is submitted
if (isset($_POST['reg'])) {
    // Escape the reserved keyword 'order' by using backticks in the query
    $sql = "INSERT INTO bank (name, blood_type, `order`, issue) VALUES (?, ?, ?, ?)";

    // Prepare the statement to prevent SQL injection
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        // Bind parameters (s = string, adjust if your columns are of different types)
        mysqli_stmt_bind_param($stmt, "ssss", $_POST["name"], $_POST["blood_type"], $_POST["order"], $_POST["issue"]);
        
        // Execute the query
        $result = mysqli_stmt_execute($stmt);

        // Close the statement
        mysqli_stmt_close($stmt);

        // Check if the query was successful
        if ($result) {
            echo "<script>alert('Blood Bank Details Successfully Added'); window.location.href='../html/home.html';</script>";
        } else {
            echo "<script>alert('Unsuccessful: Failed to add details'); window.location.href='../html/home.html';</script>";
        }
    } else {
        // Handle preparation failure
        echo "<script>alert('Error preparing query'); window.location.href='../html/home.html';</script>";
    }
}

// Close the database connection
mysqli_close($conn);
?>