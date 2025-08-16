<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Patient Details</title>
    <link rel="stylesheet" href="css/style2.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <div class="container" style="width: 50vw;">
        <h1>Add Patient Details</h1>
        <h2>Enter details to add</h2>
        <?php
        include 'db_config.php'; // include your database configuration file

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (isset($_POST['submit'])) {
                $name = $_POST['name'];
                $age = $_POST['age'];
                $gender = $_POST['gender'];
                $medicalCondition = $_POST['medical_condition'];
                $treatment = $_POST['treatment'];

                $campId = $_SESSION['camp_id']; // Assuming camp_id is stored in a session variable

                $stmt = $conn->prepare("INSERT INTO `patients` (`camp_id`, `name`, `age`, `gender`, `medical_condition`, `treatment`) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("isisss", $campId, $name, $age, $gender, $medicalCondition, $treatment);

                if ($stmt->execute()) {
                    echo "<script>alert('Patient added successfully!');</script>";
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
                <label for="name">Patient Name:</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="age">Age:</label>
                <input type="number" id="age" name="age" required>
            </div>
            <div class="form-group">
                <label for="gender">Gender:</label>
                <select id="gender" name="gender" required>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="form-group">
                <label for="medical_condition">Medical Condition:</label>
                <input type="text" id="medical_condition" name="medical_condition" required>
            </div>
            <div class="form-group">
                <label for="treatment">Treatment:</label>
                <input type="text" id="treatment" name="treatment" required>
            </div>
            <div class="form-group" style="display: flex;">
                <input type="submit" name="submit" value="Submit" style="margin-right: 10px;">
            </div>
        </form>
    </div>
</body>
</html>