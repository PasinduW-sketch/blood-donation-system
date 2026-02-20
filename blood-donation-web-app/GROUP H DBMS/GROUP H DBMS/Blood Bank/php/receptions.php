<?php

require('connection.php');

if (isset($_POST['reg'])) {
    $stmt = $conn->prepare("INSERT INTO receptions (emp_no, name, gender, phone, address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $_POST["empNo"], $_POST["name"], $_POST["gender"], $_POST["phone"], $_POST["address"]);

    if ($stmt->execute()) {
        echo "<script> alert('Reception Details Successfully Added'); window.location.href='../html/home.html'; </script>";
    } else {
        echo "<script> alert('Unsuccessful'); window.location.href='../html/home.html'; </script>";
    }

    $stmt->close();
    mysqli_close($conn);
}
?>
