<?php
include 'db_config.php'; // Include your database configuration file

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $camp_name = $_POST['camp_name'];
    $location = $_POST['location'];
    $current_occupancy = $_POST['current_occupancy'];
    $capacity = $_POST['capacity'];
    $status = $_POST['status'];
    $camp_officer_id = $_POST['camp_officer'];
    $medical_officer_id = $_POST['medical_officer'];

    // Insert the new camp into the campdetails table
    $sql = "INSERT INTO campdetails (name, location,capacity, current_occupancy,  status) VALUES ('$camp_name', '$location', $capacity,$current_occupancy,  '$status')";

    if (mysqli_query($conn, $sql)) {
        $camp_id = mysqli_insert_id($conn);

        // Update the camp_id in the users table for the selected officers
        $update_officer_sql = "UPDATE users SET camp_id = '$camp_id' WHERE user_id = '$camp_officer_id'";
        mysqli_query($conn, $update_officer_sql);

        $update_medical_officer_sql = "UPDATE users SET camp_id = '$camp_id' WHERE user_id = '$medical_officer_id'";
        mysqli_query($conn, $update_medical_officer_sql);

        echo "<script>alert('Camp created successfully!');</script>";
    } else {
        echo "<script>alert('Error creating camp: " . mysqli_error($conn) . "');</script>";
    }
}

// Fetch Camp Officers and Medical Officers from the users table
$camp_officers_sql = "SELECT user_id, username FROM users WHERE role = 'Camp Officer'";
$camp_officers = mysqli_query($conn, $camp_officers_sql);

$medical_officers_sql = "SELECT user_id, username FROM users WHERE role = 'Medical Officer'";
$medical_officers = mysqli_query($conn, $medical_officers_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Camp</title>
    <link rel="stylesheet" href="css/style2.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">


    <style>
      
    
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .form-group input[type="submit"] {
            background-color: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
        }
        .form-group input[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container" style="width: 50vw  ">
        <h1>Create New Camp</h1>
        <h2>Enter details of New Camp</h2>
        <form action="create_camp.php" method="POST" style="width: 50vw  ">
            <div class="form-group">
                <label for="camp_name">Camp Name:</label>
                <input type="text" id="camp_name" name="camp_name" required>
            </div>
            <div class="form-group">
                <label for="location">Location:</label>
                <input type="text" id="location" name="location" required>
            </div>
            <div class="form-group">
                <label for="current_occupancy">Current Occupancy:</label>
                <input type="number" id="current_occupancy" name="current_occupancy" required>
            </div>
            <div class="form-group">
                <label for="capacity">Capacity:</label>
                <input type="number" id="capacity" name="capacity" required>
            </div>
            <div class="form-group">
                <label for="status">Status:</label>
                <select id="status" name="status" required>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                    <option value="Closed">Closed</option>
                </select>
            </div>
            <div class="form-group">
                <label for="camp_officer">Camp Officer:</label>
                <select id="camp_officer" name="camp_officer" required>
                    <?php while($row = mysqli_fetch_assoc($camp_officers)) { ?>
                        <option value="<?php echo $row['user_id']; ?>"><?php echo $row['username']; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <label for="medical_officer">Medical Officer:</label>
                <select id="medical_officer" name="medical_officer" required>
                    <?php while($row = mysqli_fetch_assoc($medical_officers)) { ?>
                        <option value="<?php echo $row['user_id']; ?>"><?php echo $row['username']; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <input type="submit" value="Create Camp">
            </div>
        </form>
    </div>
</body>
</html>
