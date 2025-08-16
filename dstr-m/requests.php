<?php
include 'db_config.php'; // Include your database configuration file

// Fetch distinct locations from the CampDetails table
$locations_query = "SELECT DISTINCT location FROM CampDetails";
$locations_result = mysqli_query($conn, $locations_query);

// If a location is selected, fetch the requests based on that location
$selected_location = '';
if (isset($_POST['location'])) {
    $selected_location = $_POST['location'];

    $sql = "
         SELECT c.camp_id, c.name, c.location, r.request_type, r.description, r.status, r.created_at 
        FROM CampDetails c
        LEFT JOIN Requests r ON c.camp_id = r.camp_id
        WHERE c.location = ? AND r.status='Pending'
        ORDER BY r.request_type ASC
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $selected_location);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = null;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Camp Requests by Location</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        .container {
            margin-top: 20px;
        }
        .camp-section {
            margin-bottom: 50px;
        }
        .table th, .table td {
            text-align: center;
        }
        .no-requests {
            color: #ff0000;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div id="header"><script src="js/public_header.js"></script></div><br><br><br>

    <div class="container">
        <h1>View Camp Requests by Location</h1>

        <!-- Location Selection Form -->
        <form action="" method="POST">
            <div class="form-group">
                <label for="location">Select Location:</label>
                <select class="form-control" id="location" name="location" required>
                    <option value="">-- Select a Location --</option>
                    <?php while ($row = mysqli_fetch_assoc($locations_result)): ?>
                        <option value="<?php echo $row['location']; ?>" 
                            <?php if ($row['location'] == $selected_location) echo 'selected'; ?>>
                            <?php echo $row['location']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div><br>
            <button type="submit" class="btn btn-primary">View Requests</button>
        </form>

        <hr>

        <!-- Display Requests for the Selected Location -->
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <h2>Requests for Location: <?php echo htmlspecialchars($selected_location); ?></h2>
            <table class="table table-striped table-dark">
                <thead>
                    <tr>
                        <th>Camp Name</th>
                        <th>Request Type</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Date Requested</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['request_type']); ?></td>
                            <td><?php echo htmlspecialchars($row['description']); ?></td>
                            <td><?php echo htmlspecialchars($row['status']); ?></td>
                            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php elseif (isset($_POST['location'])): ?>
            <p class="no-requests">No requests available for this location.</p>
        <?php endif; ?>

    </div>
</body>
</html>

<?php
// Close the database connection
mysqli_close($conn);
?>
