<?php
include 'db_config.php';

// Handle form submission to set account details
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ac_no = $_POST['ac_no'];
    $ac_name = $_POST['ac_name'];
    $ifsc = $_POST['ifsc'];
    $ph = $_POST['ph'];
    $upi = $_POST['upi'];
    $qr_code = '';

    // Handle file upload
    if (!empty($_FILES['qr']['name'])) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $qr_code = basename($_FILES["qr"]["name"]);
        $target_file = $target_dir . $qr_code;
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if image file is a actual image or fake image
        $check = getimagesize($_FILES["qr"]["tmp_name"]);
        if($check !== false) {
            $uploadOk = 1;
        } else {
            echo "File is not an image.";
            $uploadOk = 0;
        }

        // Check file size
        if ($_FILES["qr"]["size"] > 500000) {
            echo "Sorry, your file is too large.";
            $uploadOk = 0;
        }

        // Allow certain file formats
        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
            echo "Sorry, only JPG, JPEG, PNG files are allowed.";
            $uploadOk = 0;
        }

        // Check if $uploadOk is set to 0 by an error
        if ($uploadOk == 0) {
            echo "Sorry, your file was not uploaded.";
        // if everything is ok, try to upload file
        } else {
            if (move_uploaded_file($_FILES["qr"]["tmp_name"], $target_file)) {
                echo "The file ". htmlspecialchars(basename($_FILES["qr"]["name"])). " has been uploaded.";
            } else {
                echo "Sorry, there was an error uploading your file.";
            }
        }
    }

    // Check if an account already exists
    $check_sql = "SELECT * FROM ac LIMIT 1";
    $check_result = mysqli_query($conn, $check_sql);
    if (mysqli_num_rows($check_result) > 0) {
        // Update existing account
        $stmt = $conn->prepare("UPDATE ac SET ac_no=?, ac_name=?, ifsc=?, ph=?, upi=?, qr=?");
        $stmt->bind_param("isssss", $ac_no, $ac_name, $ifsc, $ph, $upi, $qr_code);
    } else {
        // Insert new account
        $stmt = $conn->prepare("INSERT INTO ac (ac_no, ac_name, ifsc, ph, upi, qr) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssss", $ac_no, $ac_name, $ifsc, $ph, $upi, $qr_code);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Account details set successfully!');</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

// Fetch current account details
$account_sql = "SELECT * FROM ac LIMIT 1";
$account_result = mysqli_query($conn, $account_sql);
$account_details = mysqli_fetch_assoc($account_result);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Account Details</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/bootstrap.min.css">

</head>
<body>
    <div class="container">
        <h2>Set Account Details</h2>
        <form action="set_payment.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="ac_no">Account Number</label>
                <input type="number" class="form-control" id="ac_no" name="ac_no" value="<?php echo htmlspecialchars($account_details['ac_no']); ?>" required>
            </div>
            <div class="form-group">
                <label for="ac_name">Account Name</label>
                <input type="text" class="form-control" id="ac_name" name="ac_name" value="<?php echo htmlspecialchars($account_details['ac_name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="ifsc">IFSC Code</label>
                <input type="text" class="form-control" id="ifsc" name="ifsc" value="<?php echo htmlspecialchars($account_details['ifsc']); ?>" required>
            </div>
            <div class="form-group">
                <label for="ph">Phone Number</label>
                <input type="text" class="form-control" id="ph" name="ph" value="<?php echo htmlspecialchars($account_details['ph']); ?>" required>
            </div>
            <div class="form-group">
                <label for="upi">UPI ID</label>
                <input type="text" class="form-control" id="upi" name="upi" value="<?php echo htmlspecialchars($account_details['upi']); ?>" required>
            </div>
            <div class="form-group">
                <label for="qr">UPI QR Code</label>
                <input type="file" class="form-control-file" id="qr" name="qr" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary">Set Account Details</button>
        </form>

        <h2 class="mt-5">Current Account Details</h2>
        <?php if ($account_details) { ?>
            <p><strong>Account Number:</strong> <?php echo htmlspecialchars($account_details['ac_no']); ?></p>
            <p><strong>Account Name:</strong> <?php echo htmlspecialchars($account_details['ac_name']); ?></p>
            <p><strong>IFSC Code:</strong> <?php echo htmlspecialchars($account_details['ifsc']); ?></p>
            <p><strong>Phone Number:</strong> <?php echo htmlspecialchars($account_details['ph']); ?></p>
            <p><strong>UPI ID:</strong> <?php echo htmlspecialchars($account_details['upi']); ?></p>
            <?php if (!empty($account_details['qr'])) { ?>
                <p><strong>UPI QR Code:</strong><br>
                    <img src="uploads/<?php echo htmlspecialchars($account_details['qr']); ?>" alt="QR Code" class="qr-code" style="width:60vw">
                </p>
            <?php } else { ?>
                <p><strong>UPI QR Code:</strong> No QR Code Uploaded</p>
            <?php } ?>
        <?php } else { ?>
            <p>No account details set.</p>
        <?php } ?>
    </div>
</body>
</html>





    