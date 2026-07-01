<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM users
            WHERE email='$email' AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Database Error: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['fullname'] = $user['fullname'];
        $_SESSION['email'] = $user['email'];

        header("Location: index.html");
        exit();

    } else {

        echo "<script>
                alert('Invalid email or password.');
                window.location='login.php';
              </script>";
    }
}

mysqli_close($conn);
?>