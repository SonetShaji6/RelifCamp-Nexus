<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Camp Details</title>
    <link rel="stylesheet" href="css/style2.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <div class="container" style="width: 50vw;">
        <h1>Edit Camp Details</h1>
        <h2>Enter details to update</h2>
        <?php
        include 'db_config.php'; // include your database configuration file

        if (isset($_GET['campId'])) {
            $campId = $_GET['campId'];

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                if (isset($_POST['update'])) {
                    $name = $_POST['name'];
                    $location = $_POST['location'];
                    $capacity = $_POST['capacity'];
                    $currentOccupancy = $_POST['current_occupancy'];

                    $stmt = $conn->prepare("UPDATE `campdetails` SET name=?, location=?, capacity=?, current_occupancy=?,  WHERE camp_id=?");
                    $stmt->bind_param("ssisi", $name, $location, $capacity, $currentOccupancy, $campId);

                    if ($stmt->execute()) {
                        echo "<script>alert('Camp details updated successfully!');</script>";
                    } else {
                        echo "<p class='message'>Error: " . $stmt->error . "</p>";
                    }

                    $stmt->close();
                }
            }

            $stmt = $conn->prepare("SELECT name, location, capacity, current_occupancy, status FROM `campdetails` WHERE camp_id=?");
            $stmt->bind_param("i", $campId);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $camp = $result->fetch_assoc();
            } else {
                echo "<p class='message'>No camp found with the given ID.</p>";
                exit;
            }

            $stmt->close();
        } else {
            echo "<p class='message'>Camp ID not provided.</p>";
            exit;
        }

        $conn->close();
        ?>
        <form action="" method="POST">
            <div class="form-group">
                <label for="name">Camp Name:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($camp['name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="location">Location:</label>
                <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($camp['location']); ?>" required>
            </div>
            <div class="form-group">
                <label for="capacity">Capacity:</label>
                <input type="number" id="capacity" name="capacity" value="<?php echo htmlspecialchars($camp['capacity']); ?>" required>
            </div>
            <div class="form-group">
                <label for="current_occupancy">Current Occupancy:</label>
                <input type="number" id="current_occupancy" name="current_occupancy" value="<?php echo htmlspecialchars($camp['current_occupancy']); ?>" required>
            </div>
           
            <div class="form-group" style="display: flex;">
                <input type="submit" name="update" value="Update" style="margin-right: 10px;">
            </div>
        </form>
    </div>
</body>
</html>