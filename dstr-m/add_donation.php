<?php
include 'db_config.php'; // Include your database configuration file

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $donor_name = $_POST['donor_name'];
    $amount = $_POST['amount'];
    $item_description = $_POST['item_description'];
    $received_at = $_POST['received_at'];

    $stmt = $conn->prepare("INSERT INTO donations (donor_name, amount, item_description, received_at) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdss", $donor_name, $amount, $item_description, $received_at);

    if ($stmt->execute()) {
        echo "<script>alert('Donation record added successfully!');</script>";
    } else {
        echo "<p>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Donation Record</title>
    <link rel="stylesheet" href="css/style2.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">

    
</head>
<body>
    <div class="container" style="width: 50vw;">
        <h1>Add New Donation Record</h1>
        <h2>Enter Details of Record</h2>
        <form action="" method="POST">
            <div class="form-group">
                <label for="donor_name">Donor Name:</label>
                <input type="text" id="donor_name" name="donor_name" required>
            </div>
            <div class="form-group">
                <label for="amount">Amount:</label>
                <input type="number" step="0.01" id="amount" name="amount" required>
            </div>
            <div class="form-group">
                <label for="item_description">Item Description:</label>
                <textarea id="item_description" name="item_description" style="width: 100%;" required></textarea>
            </div>
            <div class="form-group">
                <label for="received_at">Received At:</label>
                <input type="date" id="received_at" name="received_at" required>
            </div>
            <div class="form-group">
                <input type="submit" value="Add Donation">
            </div>
        </form>
    </div>
</body>
</html>
