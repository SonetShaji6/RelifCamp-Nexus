<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Volunteer Details</title>
    <link rel="stylesheet" href="css/style2.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    </style>
</head>
<body>
    <div class="container" style="width: 50vw;">
        <h1>Add Volunteer Details</h1>
        <h2>Enter details to add</h2>
        <?php
        include 'db_config.php'; // include your database configuration file

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                if (isset($_POST['submit'])) {
                    $name = $_POST['name'];
                    $email = $_POST['email'];
                    $phone=$_POST['phone'];
                    $skill=$_POST['skills'];
                    $availability=$_POST['availability'];
                   
                    $campId=$_SESSION['camp_id'];     

                    $stmt = $conn->prepare("INSERT INTO volunteers (camp_id ,name,email,phone,skills,availability) VALUES( ?, ?, ?,?,?,? )");
                    $stmt->bind_param("isssss", $campId, $name,$email, $phone,$skill,$availability);
    
                    if ($stmt->execute()) {
                        echo "<script>alert('User added successfully!');</script>";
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
                <label for="name">Volunteer Name:</label>
                <input type="text" id="name" name="name"  required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone No:</label>
                <input type="text" id="phone" name="phone" required>
            </div>
            <div class="form-group">
                <label for="skills">Skills:</label>
                <input type="text" id="skills" name="skills" required>
            </div>
            <div class="form-group">

            <label for="availability">Availability:</label>

                <select id="availability" name="availability" required>
                    <option value="Full-Time" >Full-Time</option>
                    <option value="Part-Time" >Part-Time</option>
                </select>

            </div>
           
            <div class="form-group" style="display: flex;">
                <input type="submit" name="submit" value="Submit" style="margin-right: 10px;">
            </div>
        </form>
        </div>
</body>
</html>
