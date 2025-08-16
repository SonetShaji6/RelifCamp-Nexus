<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Victim Details</title>
    <link rel="stylesheet" href="css/style2.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    </style>
</head>
<body>
    <div class="container" style="width: 50vw;">
        <h1>Add Victim Details</h1>
        <h2>Enter details to add</h2>
        <?php
        include 'db_config.php'; // include your database configuration file
        $CampId=$_SESSION['camp_id'];
        $sql_off="SELECT coworker_id,name,role FROM `coworkers` WHERE camp_id=$CampId && role='Camp Officer'";
        $off_res=mysqli_query($conn,$sql_off);

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                if (isset($_POST['submit'])) {
                    $name = $_POST['name'];
                    $age = $_POST['age'];
                    $gender=$_POST['gender'];
                    $address=$_POST['address'];
                    $officer=$_POST['officer'];
                   
                    $campId=$_SESSION['camp_id'];     

                    $stmt = $conn->prepare("INSERT INTO `victims` ( `camp_id`, `name`, `age`, `gender`,`address`,`officer_id`) VALUES ( ?, ?, ?,?,?,? )");
                    $stmt->bind_param("isissi", $campId, $name,$age, $gender,$address,$officer);
    
                    if ($stmt->execute()) {
                        echo "<script>alert('User added successfully!');</script>";
                    } else {
                        echo "<p class='message'>Error: " . $stmt->error . "</p>";
                    }
                    $stmt->close();
                }
            

            }

        $conn->close();
        ?>
        <form action="" method="POST">
            <div class="form-group">
                <label for="name">Victim Name:</label>
                <input type="text" id="name" name="name"  required>
            </div>
            <div class="form-group">
                <label for="age">Age:</label>
                <input type="number" id="age" name="age"  required>
            </div>
            <div class="form-group">
            <label for="gender">Gender:</label>
                <select id="gender" name="gender" required>
                    <option value="Male" >Male</option>
                    <option value="Female" >Female</option>
                    <option value="Other" >Other</option>
                </select>

            </div>
            <div class="form-group">
                <label for="address">Address:</label>
                <input type="text" id="adsress" name="address"  required>
            </div>
            <div class="form-group">
                <label for="officer">Officer:</label>
                <select id="officer" name="officer" required>
                    <?php while($row = mysqli_fetch_assoc($off_res)) { ?>
                        <option value="<?php echo $row['coworker_id']; ?>"><?php echo $row['name']; ?></option>
                    <?php } ?>
                </select>
            </div>
           
            <div class="form-group" style="display: flex;">
                <input type="submit" name="submit" value="submit" style="margin-right: 10px;">
            </div>
        </form>
    </div>
</body>
</html>
