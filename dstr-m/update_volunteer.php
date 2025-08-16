<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Volunteer Details</title>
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
        <h1>Update Volunteer Details</h1>
        <h2>Enter details to update</h2>
        <?php
        include 'db_config.php'; // include your database configuration file

        if (isset($_GET['victimId'])) {
            $victimId = $_GET['victimId'];

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                if (isset($_POST['update'])) {
                    $name = $_POST['name'];
                    $email = $_POST['email'];
                    $phone=$_POST['phone'];
                    $skill=$_POST['skills'];
                    $availability=$_POST['availability'];
                   
                    $stmt = $conn->prepare("UPDATE `volunteers`  SET name=?, email=?,phone=? ,skills=?,availability=? WHERE volunteer_id=?");
                    $stmt->bind_param("sssssi", $name, $email, $phone,$skill,$availability ,$victimId);

                    if ($stmt->execute()) {
                        echo "<script>alert('User updated successfully!');</script>";
                    } else {
                        echo "<p class='message'>Error: " . $stmt->error . "</p>";
                    }

                    $stmt->close();
                } elseif (isset($_POST['delete'])) {
                    $stmt = $conn->prepare("DELETE FROM `volunteers` WHERE volunteer_id=?");
                    $stmt->bind_param("i", $victimId);

                    if ($stmt->execute()) {
                        echo "<script>alert('User deleted successfully!');window.history.back();</script>";
                    } else {
                        echo "<p class='message'>Error: " . $stmt->error . "</p>";
                    }

                    $stmt->close();
                }
            }

            $stmt = $conn->prepare("SELECT * FROM `volunteers` WHERE volunteer_id=?");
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
                <label for="name">Volunteer Name:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($victim['name']);          ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($victim['email']);           ?>" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone No:</label>
                <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($victim['phone']);           ?>" required>
            </div>
            <div class="form-group">
                <label for="skills">Skills:</label>
                <input type="text" id="skills" name="skills" value="<?php echo htmlspecialchars($victim['skills']);           ?>" required>
            </div>
            <div class="form-group">

            <label for="availability">Availability:</label>

                <select id="availability" name="availability" required>
                    <option value="Full-Time" <?php if ($victim['availability'] == 'Full-Time') echo 'selected'; ?>>Full-Time</option>
                    <option value="Part-Time" <?php if ($victim['availability'] == 'Part-Time') echo 'selected'; ?>>Part-Time</option>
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
