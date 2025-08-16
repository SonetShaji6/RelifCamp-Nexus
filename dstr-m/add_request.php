<?php
include 'db_config.php'; // Include your database configuration file

// Assuming the officer's ID and associated camp ID are stored in the session
$camp_id = $_SESSION['camp_id'];  // Example camp ID (if officer is tied to a camp)

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $request_type = $_POST['request_type'];
    $description = $_POST['description'];

    // Insert the request into the database
    $sql = "INSERT INTO Requests (camp_id, request_type, description, status)
            VALUES (?, ?, ?, 'Pending')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $camp_id,  $request_type, $description);

    if ($stmt->execute()) {
        echo "<script>alert('Request added successfully!');window.location.href='officer_dashboard.php';</script>";
    } else {
        echo "<p>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Camp Request</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        .container {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Add New Request for Camp</h1>
        <form action="" method="POST">
            <div class="form-group">
                <label for="request_type">Request Type:</label>
                <select class="form-control" id="request_type" name="request_type" required>
                    <option value="Medical Assistance">Medical Assistance</option>
                    <option value="Supplies">Supplies</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="form-group">
                <label for="description">Request Description:</label>
                <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
            </div>



            <button type="submit" name="submit" class="btn btn-primary">Submit Request</button>
        </form>
    </div>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
"