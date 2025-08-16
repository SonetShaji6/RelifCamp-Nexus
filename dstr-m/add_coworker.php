<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Worker</title>
    <link rel="stylesheet" href="css/style2.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">


</head>
<body>
    <div class="container" style="width: 50vw  ">
        <h1>Add New Worker</h1>
        <h2>Enter Details Of New Worker</h2>
        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            include 'db_config.php'; // include your database configuration file

            $name = $_POST['name'];
            $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
            $email = $_POST['email'];
            $role = $_POST['role'];
            $camp_id = $_SESSION['camp_id'];

            // Prepare and bind
            $stmt = $conn->prepare("INSERT INTO `coworkers` (`camp_id`, `name`, `role`, `email`, `password`)  VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("issss", $camp_id, $name, $role, $email, $password);

            if ($stmt->execute()) {
                echo "<script>alert('User Added successfully!');</script>";
            } else {
                echo "<p class='message'>Error: " . $stmt->error . "</p>";
            }

            $stmt->close();
            $conn->close();
        }
        ?>
        <form action="" method="POST">
            <div class="form-group">
                <label for="username">Name:</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="role">Role:</label>
                <select id="role" name="role" required>
                    <option value="Camp Officer">Camp Officer</option>
                    <option value="Medical Officer">Medical Officer</option>
                </select>
            </div>
            <div class="form-group">
                <input type="submit" value="Add User">
            </div>
        </form>
    </div>
</body>
</html>
