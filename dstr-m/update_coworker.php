<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Worker Details</title>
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
        <h1>Update Worker Details</h1>
        <h2>Enter details to update</h2>
        <?php
        include 'db_config.php'; // include your database configuration file

        if (isset($_GET['uid'])) {
            $user_id = $_GET['uid'];

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                if (isset($_POST['update'])) {
                    $username = $_POST['username'];
                    $email = $_POST['email'];
                    $role = $_POST['role'];
                    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : NULL;

                    if ($password) {
                        $stmt = $conn->prepare("UPDATE coworkers SET name=?, email=?, role=?,  password=? WHERE coworker_id=?");
                        $stmt->bind_param("ssssi", $username, $email, $role,  $password, $user_id);
                    } else {
                        $stmt = $conn->prepare("UPDATE coworkers SET name=?, email=?, role=? WHERE coworker_id=?");
                        $stmt->bind_param("sssi", $username, $email, $role, $user_id);
                    }

                    if ($stmt->execute()) {
                        echo "<script>alert('User updated successfully!');</script>";
                    } else {
                        echo "<p class='message'>Error: " . $stmt->error . "</p>";
                    }

                    $stmt->close();
                } elseif (isset($_POST['delete'])) {
                    $stmt = $conn->prepare("DELETE FROM coworkers WHERE coworker_id=?");
                    $stmt->bind_param("i", $user_id);

                    if ($stmt->execute()) {
                        echo "<script>alert('User deleted successfully!');</script>";
                    } else {
                        echo "<p class='message'>Error: " . $stmt->error . "</p>";
                    }

                    $stmt->close();
                }
            }

            $stmt = $conn->prepare("SELECT * FROM coworkers WHERE coworker_id=?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
            } else {
                echo "<p class='message'>No user found with the given ID.</p>";
                exit;
            }

            $stmt->close();
        } else {
            echo "<p class='message'>User ID not provided.</p>";
            exit;
        }

        $conn->close();
        ?>
        <form action="" method="POST">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            <div class="form-group">
                <label for="role">Role:</label>
                <select id="role" name="role" required>
                    <option value="Camp Officer" <?php if ($user['role'] == 'Camp Officer') echo 'selected'; ?>>Camp Officer</option>
                    <option value="Medical Officer" <?php if ($user['role'] == 'Medical Officer') echo 'selected'; ?>>Medical Officer</option>
                </select>
            </div>

            <div class="form-group">
                <label for="password">Password (leave blank to keep current):</label>
                <input type="password" id="password" name="password">
            </div>
            <div class="form-group" style="display: flex;">
                <input type="submit" name="update" value="Update User" style="margin-right: 10px;">
                <input type="submit" name="delete" value="Delete User" class="delete-btn">
            </div>
        </form>
    </div>
</body>
</html>
