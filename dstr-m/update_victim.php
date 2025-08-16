<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Victim Details</title>
    <link rel="stylesheet" href="css/style2.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <style>
        .delete-btn {
            background-color: red;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container" style="width: 50vw;">
        <h1>Update Victim Details</h1>
        <h2>Enter details to update</h2>
        <?php
        include 'db_config.php'; // include your database configuration file
        $CampId=$_SESSION['camp_id'];
        $sql_off="SELECT coworker_id,name,role FROM `coworkers` WHERE camp_id=$CampId && role='Camp Officer'";
        $off_res=mysqli_query($conn,$sql_off);

        if (isset($_GET['victimId'])) {
            $victimId = $_GET['victimId'];

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                if (isset($_POST['update'])) {
                    $name = $_POST['name'];
                    $age = $_POST['age'];
                    $gender=$_POST['gender'];
                    $address=$_POST['address'];
                    $officer=$_POST['officer'];
                   
                    $stmt = $conn->prepare("UPDATE `victims`  SET name=?, age=?,gender=?,address=?,officer_id=? WHERE victim_id=?");
                    $stmt->bind_param("sissii", $name, $age, $gender,$address,$officer, $victimId);

                    if ($stmt->execute()) {
                        echo "<script>alert('User updated successfully!');</script>";
                    } else {
                        echo "<p class='message'>Error: " . $stmt->error . "</p>";
                    }

                    $stmt->close();
                } elseif (isset($_POST['delete'])) {
                    $stmt = $conn->prepare("DELETE FROM `victims` WHERE victim_id=?");
                    $stmt->bind_param("i", $victimId);

                    if ($stmt->execute()) {
                        echo "<script>alert('User deleted successfully!');window.history.back();</script>";
                    } else {
                        echo "<p class='message'>Error: " . $stmt->error . "</p>";
                    }

                    $stmt->close();
                }
            }

            $stmt = $conn->prepare("SELECT * FROM `victims` WHERE victim_id=?");
            $stmt->bind_param("i", $victimId);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $victim = $result->fetch_assoc();
            } else {
                echo "<p class='message'>No Item found with the given ID.</p>";
                exit;
            }

            $stmt->close();
        } else {
            echo "<p class='message'>Item ID not provided.</p>";
            exit;
        }

        $conn->close();
        ?>
        <form action="" method="POST">
            <div class="form-group">
                <label for="name">Victim Name:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($victim['name']);          ?>" required>
            </div>
            <div class="form-group">
                <label for="age">Age:</label>
                <input type="number" id="age" name="age" value="<?php echo htmlspecialchars($victim['age']);           ?>" required>
            </div>
            <div class="form-group">
            <label for="gender">Gender:</label>
                <select id="gender" name="gender" required>
                    <option value="Male" <?php if ($victim['gender'] == 'Male') echo 'selected'; ?>>Male</option>
                    <option value="Female" <?php if ($victim['gender'] == 'Female') echo 'selected'; ?>>Female</option>
                    <option value="Other" <?php if ($victim['gender'] == 'Other') echo 'selected'; ?>>Other</option>
                </select>

            </div>
            <div class="form-group">
                <label for="address">Address:</label>
                <input type="text" id="adsress" name="address" value="<?php echo htmlspecialchars($victim['address']);           ?>" required>
            </div>
            <div class="form-group">
                <label for="officer">Officer:</label>
                <select id="officer" name="officer" required>
                    <?php while($row = mysqli_fetch_assoc($off_res)) { ?>
                        <option value="<?php echo $row['coworker_id']; ?>" <?php if ($victim['officer_id'] == $row['coworker_id']) echo 'selected'; ?>><?php echo $row['name']; ?></option>
                    <?php } ?>
                </select>
            </div>
           
            <div class="form-group" style="display: flex;">
                <input type="submit" name="update" value="Update" style="margin-right: 10px;">
                <input type="submit" name="delete" value="Delete " class="delete-btn">
            </div>
        </form>
    </div>
</body>
</html>
