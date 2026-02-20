<?php
session_start();
require('connection.php');

if (isset($_POST['reg'])) {
    // Sanitize input to prevent SQL injection
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    // Prepare SQL query
    $sql = "INSERT INTO donator (name, age, gender, phone, address) VALUES ('$name', '$age', '$gender', '$phone', '$address')";
    $result = mysqli_query($conn, $sql);

    // Check if the query was successful
    if ($result) {
        echo "<script>alert('Registration Successful'); window.location.href='../html/home.html';</script>";
    } else {
        echo "<script>alert('Registration Unsuccessful: " . mysqli_error($conn) . "'); window.location.href='../html/home.html';</script>";
    }
}

// Close the database connection
mysqli_close($conn);
?>