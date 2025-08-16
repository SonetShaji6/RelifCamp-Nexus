<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Item Details</title>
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
        <h1>Update Item Details</h1>
        <h2>Enter details to update</h2>
        <?php
        include 'db_config.php'; // include your database configuration file

        if (isset($_GET['itemId'])) {
            $itemId = $_GET['itemId'];

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                if (isset($_POST['update'])) {
                    $itemName = $_POST['itemName'];
                    $quantity = $_POST['quantity'];
                   
                    $stmt = $conn->prepare("UPDATE `inventory`  SET item_name=?, unused=? WHERE item_id=?");
                    $stmt->bind_param("sii", $itemName, $quantity, $itemId);

                    if ($stmt->execute()) {
                        echo "<script>alert('User updated successfully!');</script>";
                    } else {
                        echo "<p class='message'>Error: " . $stmt->error . "</p>";
                    }

                    $stmt->close();
                } elseif (isset($_POST['delete'])) {
                    $stmt = $conn->prepare("DELETE FROM `inventory` WHERE item_id=?");
                    $stmt->bind_param("i", $itemId);

                    if ($stmt->execute()) {
                        echo "<script>alert('User deleted successfully!');window.history.back();</script>";
                    } else {
                        echo "<p class='message'>Error: " . $stmt->error . "</p>";
                    }

                    $stmt->close();
                }
            }

            $stmt = $conn->prepare("SELECT * FROM `inventory` WHERE item_id=?");
            $stmt->bind_param("i", $itemId);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $item = $result->fetch_assoc();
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
                <label for="itemName">Item Name:</label>
                <input type="text" id="itemName" name="itemName" value="<?php echo htmlspecialchars($item['item_name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="quantity">Unused:</label>
                <input type="text" id="quantity" name="quantity" value="<?php echo htmlspecialchars($item['unused']); ?>" required>
            </div>
           
            <div class="form-group" style="display: flex;">
                <input type="submit" name="update" value="Update Item" style="margin-right: 10px;">
                <input type="submit" name="delete" value="Delete Item" class="delete-btn">
            </div>
        </form>
    </div>
</body>
</html>
