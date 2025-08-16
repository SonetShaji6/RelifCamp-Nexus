<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Patient Details</title>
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
        <h1>Update Patient Details</h1>
        <h2>Enter details to update</h2>
        <?php
        include 'db_config.php'; // include your database configuration file

        if (isset($_GET['patientId'])) {
            $patientId = $_GET['patientId'];

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                if (isset($_POST['update'])) {
                    $name = $_POST['name'];
                    $age = $_POST['age'];
                    $gender = $_POST['gender'];
                    $medicalCondition = $_POST['medical_condition'];
                    $treatment = $_POST['treatment'];

                    $stmt = $conn->prepare("UPDATE `patients` SET name=?, age=?, gender=?, medical_condition=?, treatment=? WHERE patient_id=?");
                    $stmt->bind_param("sisssi", $name, $age, $gender, $medicalCondition, $treatment, $patientId);

                    if ($stmt->execute()) {
                        echo "<script>alert('Patient updated successfully!');</script>";
                    } else {
                        echo "<p class='message'>Error: " . $stmt->error . "</p>";
                    }

                    $stmt->close();
                } elseif (isset($_POST['delete'])) {
                    $stmt = $conn->prepare("DELETE FROM `patients` WHERE patient_id=?");
                    $stmt->bind_param("i", $patientId);

                    if ($stmt->execute()) {
                        echo "<script>alert('Patient deleted successfully!');window.history.back();</script>";
                    } else {
                        echo "<p class='message'>Error: " . $stmt->error . "</p>";
                    }

                    $stmt->close();
                }
            }

            $stmt = $conn->prepare("SELECT * FROM `patients` WHERE patient_id=?");
            $stmt->bind_param("i", $patientId);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $patient = $result->fetch_assoc();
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
                <label for="name">Patient Name:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($patient['name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="age">Age:</label>
                <input type="number" id="age" name="age" value="<?php echo htmlspecialchars($patient['age']); ?>" required>
            </div>
            <div class="form-group">
                <label for="gender">Gender:</label>
                <select id="gender" name="gender" required>
                    <option value="Male" <?php if ($patient['gender'] == 'Male') echo 'selected'; ?>>Male</option>
                    <option value="Female" <?php if ($patient['gender'] == 'Female') echo 'selected'; ?>>Female</option>
                    <option value="Other" <?php if ($patient['gender'] == 'Other') echo 'selected'; ?>>Other</option>
                </select>
            </div>
            <div class="form-group">
                <label for="medical_condition">Medical Condition:</label>
                <input type="text" id="medical_condition" name="medical_condition" value="<?php echo htmlspecialchars($patient['medical_condition']); ?>" required>
            </div>
            <div class="form-group">
                <label for="treatment">Treatment:</label>
                <input type="text" id="treatment" name="treatment" value="<?php echo htmlspecialchars($patient['treatment']); ?>" required>
            </div>
            <div class="form-group" style="display: flex;">
                <input type="submit" name="update" value="Update" style="margin-right: 10px;">
                <input type="submit" name="delete" value="Delete " class="delete-btn">
            </div>
        </form>
    </div>
</body>
</html>