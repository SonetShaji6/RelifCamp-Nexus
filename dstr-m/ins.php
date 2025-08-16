<?php
include 'db_config.php';
try{

$pass=password_hash('babu@2020', PASSWORD_DEFAULT);
$sql="UPDATE users SET password = '$pass' WHERE user_id = 301;";
mysqli_query($conn,$sql);
}catch(Exception $e){
    echo 'Caught exception: ' . $e->getMessage() . "\n";
}

?>