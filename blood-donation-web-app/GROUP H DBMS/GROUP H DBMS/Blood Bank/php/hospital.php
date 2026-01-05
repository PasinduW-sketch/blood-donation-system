<?php
session_start();
require('connection.php');

if (isset($_POST['reg'])) {
    // Sanitize inputs to prevent SQL injection
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    // Prepare SQL query
    $sql = "INSERT INTO hospital (name, phone, address) VALUES ('$name', '$phone', '$address')";
    $result = mysqli_query($conn, $sql);

    // Check if the query was successful
    if ($result) {
        echo "<script>alert('Hospital Details Successfully Added'); window.location.href='../html/home.html';</script>";
    } else {
        echo "<script>alert('Unsuccessful: " . mysqli_error($conn) . "'); window.location.href='../html/home.html';</script>";
    }
}

// Close the database connection
mysqli_close($conn);
?>