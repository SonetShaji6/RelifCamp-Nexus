<?php
include 'db_config.php'; // Include your database configuration file

if (isset($_GET['rid'])) {
    $donation_id = $_GET['rid'];

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (isset($_POST['update'])) {
            $donor_name = $_POST['donor_name'];
            $amount = $_POST['amount'];
            $item_description = $_POST['item_description'];
            $received_at = $_POST['received_at'];

            $stmt = $conn->prepare("UPDATE donations SET donor_name=?, amount=?, item_description=?, received_at=? WHERE donation_id=?");
            $stmt->bind_param("sdssi", $donor_name, $amount, $item_description, $received_at, $donation_id);

            if ($stmt->execute()) {
                echo "<script>alert('Donation record updated successfully!');</script>";
            } else {
                echo "<p class='message'>Error: " . $stmt->error . "</p>";
            }

            $stmt->close();
        } elseif (isset($_POST['delete'])) {
            $stmt = $conn->prepare("DELETE FROM donations WHERE donation_id=?");
            $stmt->bind_param("i", $donation_id);

            if ($stmt->execute()) {
                echo "<script>alert('Donation record deleted successfully!');</script>";
            } else {
                echo "<p class='message'>Error: " . $stmt->error . "</p>";
            }

            $stmt->close();
        }
    }

    $stmt = $conn->prepare("SELECT * FROM donations WHERE donation_id=?");
    $stmt->bind_param("i", $donation_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $donation = $result->fetch_assoc();
    } else {
        echo "<p class='message'>No donation found with the given ID.</p>";
        exit;
    }

    $stmt->close();
} else {
    echo "<p class='message'>Donation ID not provided.</p>";
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Donation Record</title>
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
        <h1>Update Donation Record</h1>
        <h2>Enter details to update</h2>
        <form action="" method="POST">
            <div class="form-group">
                <label for="donor_name">Donor Name:</label>
                <input type="text" id="donor_name" name="donor_name" value="<?php echo htmlspecialchars($donation['donor_name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="amount">Amount:</label>
                <input type="number" step="0.01" id="amount" name="amount" value="<?php echo htmlspecialchars($donation['amount']); ?>" required>
            </div>
            <div class="form-group">
                <label for="item_description">Item Description:</label>
                <textarea id="item_description" name="item_description" required><?php echo htmlspecialchars($donation['item_description']); ?></textarea>
            </div>
            <div class="form-group">
                <label for="received_at">Received At:</label>
                <input type="date" id="received_at" name="received_at" value="<?php echo htmlspecialchars($donation['received_at']); ?>" required>
            </div>
            <div class="form-group" style="display: flex;">
                <input type="submit" name="update" value="Update Donation" style="margin-right: 10px;">
                <input type="submit" name="delete" value="Delete Donation" class="delete-btn">
            </div>
        </form>
    </div>
</body>
</html>
