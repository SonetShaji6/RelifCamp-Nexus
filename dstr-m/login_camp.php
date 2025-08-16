<?php
include 'db_config.php'; // include your database configuration file

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $campId = $_POST['campId'];

    $csql="SELECT status from campdetails WHERE camp_id ='$campId'";
    $cres=mysqli_query($conn,$csql);
    $row = mysqli_fetch_assoc($cres);
    if($row['status']=="Active"){


    if($role=='Camp Officer' || $role=='Medical Officer'){
    // Prepare and bind
        $sql = "SELECT * FROM users WHERE username = '$username' AND role = '$role'";
        $res = mysqli_query($conn,$sql);


        // Check if the user exists and validate the password
        if (mysqli_num_rows($res) > 0) {
            $row=mysqli_fetch_assoc($res);

            if($row['camp_id']==$campId)
            {


                if (password_verify($password, $row['password'])) {
                    // Password is correct, set the session
                    if($role=='Camp Officer'){
                        $_SESSION['loggedin'] = true;
                        $_SESSION['username'] = $username;
                        $_SESSION['role'] = $role;
                        $_SESSION['camp_id']=$campId;
                        $_SESSION['user_id']=$row['user_id'];
                        header("Location: c_officer_dashboard.php");
                    }
                    else{
                        $_SESSION['loggedin'] = true;
                        $_SESSION['username'] = $username;
                        $_SESSION['role'] = $role;
                        $_SESSION['camp_id']=$campId;
                        header("Location: m_officer_dashboard.php");
                    }
                } else {
                 echo "<script>alert('Invalid password');window.history.back();</script>";
                }
            }else{
                echo "<script>alert('Invalid camp id');window.history.back();</script>";
         }
        } else {
            echo "<script>alert('Invalid username');window.history.back();</script>";
        }
    }else{
        $role=substr($role,3);
        $sql = "SELECT * FROM coworkers WHERE name = '$username' AND role='$role'";
        $res = mysqli_query($conn,$sql);


        // Check if the user exists and validate the password
        if (mysqli_num_rows($res) > 0) {
            $row=mysqli_fetch_assoc($res);

            if($row['camp_id']==$campId)
            {


                if (password_verify($password, $row['password'])) {
                    // Password is correct, set the session
                    if($role=='Camp Officer'){
                        $_SESSION['user_id'] =$row['coworker_id'];
                        $_SESSION['loggedin'] = true;
                        $_SESSION['username'] = $username;
                        $_SESSION['role'] = 'Co-Camp Officer';
                        $_SESSION['camp_id']=$campId;
                        header("Location: co-c_officer_dashboard.php");
                    }
                    else{
                        $_SESSION['loggedin'] = true;
                        $_SESSION['username'] = $username;
                        $_SESSION['role'] = 'Co-Medical Officer';
                        $_SESSION['camp_id']=$campId;
                        header("Location: m_officer_dashboard.php");
                    }
                } else {
                 echo "<script>alert('Invalid password');window.history.back();</script>";
                }
            }else{
                echo "<script>alert('Invalid camp id');window.history.back();</script>";
         }
        } else {
            echo "<script>alert('Invalid username');window.history.back();</script>";
        }
    }

    } else{
        echo "<script>alert('Camp is not active');window.history.back();</script>";
    }
    $conn->close();
}

?>

