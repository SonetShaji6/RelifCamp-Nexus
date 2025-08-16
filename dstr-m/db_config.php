<?php
    // Connect to the database
    $conn = new mysqli('localhost', 'root','', 'dstr');
    mysqli_select_db($conn,'dstr');

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    session_start();
?>
