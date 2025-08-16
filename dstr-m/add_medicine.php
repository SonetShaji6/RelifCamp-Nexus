<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User Details</title>
    <link rel="stylesheet" href="css/style2.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <div class="container" style="width: 50vw;">
        <h1>Add Item Details</h1>
        <h2>Enter details to Submit</h2>
        <?php
        include 'db_config.php'; // include your database configuration file

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                if (isset($_POST['submit'])) {
                    $itemName = $_POST['itemName'];
                    $quantity = $_POST['quantity'];
                    $expiry_date=$_POST['expiry_date'];

                    $itemId=crc32($itemName);
                    $itemId%=200;
                    $campId=$_SESSION['camp_id'];   

                    $stmt = $conn->prepare("INSERT INTO medicines (medicine_id,camp_id,name,unused,expiry_date) VALUES (?,?,?,?,?)");
                    $stmt->bind_param("iisis", $itemId, $campId,$itemName, $quantity,$expiry_date);

                    if ($stmt->execute()) {
                        echo "<script>alert('Item Addedsuccessfully!');</script>";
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
                <label for="itemName">Medicine Name:</label>
                <input type="text" id="itemName" name="itemName" required>
            </div>
            <div class="form-group">
                <label for="quantity">Quantity:</label>
                <input type="text" id="quantity" name="quantity" required>
            </div>
            <div class="form-group">
                <label for="expiry_date">Expiry Date:</label>
                <input type="date" id="expiry_date" name="expiry_date"  required>
            </div>
            <div class="form-group" style="display: flex;">
                <input type="submit" name="submit" value="submit" style="margin-right: 10px;">
            </div>
        </form>
    </div>
</body>
</html>
