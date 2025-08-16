<?php
include 'db_config.php'; // include your database configuration file

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];



    // Prepare and bind
    $sql = "SELECT password,user_id FROM users WHERE username = '$username' AND role = 'Administrator'";
    $res = mysqli_query($conn,$sql);


    // Check if the user exists and validate the password
    if (mysqli_num_rows($res) > 0) {
        $pass=mysqli_fetch_assoc($res);
     

        if (password_verify($password, $pass['password'])) {
            // Password is correct, set the session
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $username;
            $_SESSION['role'] = 'admin';
            $_SESSION['user_id']=$pass['user_id'];
            header("Location: admin_dashboard.php");
        } else {
            echo "<script>alert('Invalid password');window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Invalid username');window.history.back();</script>";
    }


    $conn->close();
}
?>

