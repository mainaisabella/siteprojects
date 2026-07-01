<?php
include "db.php";

if (isset($_POST['register'])) {

    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    if ($pass != $confirm) {
        die("Passwords do not match!");
    }

    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");

    if (mysqli_num_rows($check) > 0) {
        die("Email already exists!");
    }

    $sql = "INSERT INTO users (fullname, email, phone, password)
            VALUES ('$fullname', '$email', '$phone', '$pass')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Registration successful!');
                window.location='login.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>