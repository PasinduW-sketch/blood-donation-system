<?php
session_start();
require('connection.php');

if (isset($_POST['reg'])) {
    // Sanitize inputs to prevent SQL injection
    $code = mysqli_real_escape_string($conn, $_POST['code']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);

    // Prepare SQL query
    $sql = "INSERT INTO blood_details (code, type) VALUES ('$code', '$type')";
    $result = mysqli_query($conn, $sql);

    // Check if the query was successful
    if ($result) {
        echo "<script>alert('Blood Details Successfully Added'); window.location.href='../html/home.html';</script>";
    } else {
        echo "<script>alert('Unsuccessful: " . mysqli_error($conn) . "'); window.location.href='../html/home.html';</script>";
    }
}

// Close the database connection
mysqli_close($conn);
?>