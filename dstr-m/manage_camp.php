<?php
include 'db_config.php'; // Include your database configuration file

$campId = $_GET['camp-id'];

if (empty($campId)) {
    echo "Camp ID is required.";
    exit;
}

// Fetch inventory
$inventorySql = "SELECT * FROM inventory WHERE camp_id = ?";
$inventoryStmt = $conn->prepare($inventorySql);
$inventoryStmt->bind_param("i", $campId);
$inventoryStmt->execute();
$inventoryResult = $inventoryStmt->get_result();

// Fetch medicines
$medicinesSql = "SELECT * FROM medicines WHERE camp_id = ?";
$medicinesStmt = $conn->prepare($medicinesSql);
$medicinesStmt->bind_param("i", $campId);
$medicinesStmt->execute();
$medicinesResult = $medicinesStmt->get_result();

$victimsSql = "SELECT * FROM victims WHERE camp_id = ?";
$victimsStmt = $conn->prepare($victimsSql);
$victimsStmt->bind_param("i", $campId);
$victimsStmt->execute();
$victimsResult = $victimsStmt->get_result();

$voluSql = "SELECT * FROM volunteers WHERE camp_id = ?";
$voluStmt = $conn->prepare($voluSql);
$voluStmt->bind_param("i", $campId);
$voluStmt->execute();
$voluResult = $voluStmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Camp Inventory and Medicines</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <script>
    function printSection(sectionId) {
        var campId = <?php echo json_encode($campId); ?>;
        var printContent = document.getElementById(sectionId).innerHTML;
        var originalContent = document.body.innerHTML;

        var printHeader = `<h1>For Camp ID: ${campId}</h1>`;
        document.body.innerHTML = printHeader + printContent;
        window.print();
        document.body.innerHTML = originalContent;
    }
    </script>
    <style>
        @media (min-width:300px){.navbar-expand-lg{flex-wrap:nowrap;justify-content:flex-start}.navbar-expand-lg .navbar-nav{flex-direction:row}.navbar-expand-lg .navbar-nav .dropdown-menu{position:absolute}.navbar-expand-lg .navbar-nav .nav-link{padding-right:var(--bs-navbar-nav-link-padding-x);padding-left:var(--bs-navbar-nav-link-padding-x)}.navbar-expand-lg .navbar-nav-scroll{overflow:visible}.navbar-expand-lg .navbar-collapse{display:flex!important;flex-basis:auto}.navbar-expand-lg .navbar-toggler{display:none}.navbar-expand-lg .offcanvas{position:static;z-index:auto;flex-grow:1;width:auto!important;height:auto!important;visibility:visible!important;background-color:transparent!important;border:0!important;transform:none!important;transition:none}.navbar-expand-lg .offcanvas .offcanvas-header{display:none}.navbar-expand-lg .offcanvas .offcanvas-body{display:flex;flex-grow:0;padding:0;overflow-y:visible}}
    </style>
</head>
<body>

    <div id="header"><script src="js/camp_head.js"></script></div>

    <div class="container"><br><br><br><br><br>
        <h1>Camp Inventory and Medicines for Camp ID- <?php echo htmlspecialchars($campId); ?></h1>
        <!-- Inventory Section -->
        <div id="inventory"></div><br><br><br>
        <h2>Inventory</h2>
        <button class="print-button" onclick="printSection('inventorySection')">Print Inventory</button>
        <div id="inventorySection">
            <table class="table">
                <thead>
                    <tr>
                        <th>Item ID</th>
                        <th>Item Name</th>
                        <th>Quantity</th>
                        <th>Updated At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $inventoryResult->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['item_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['item_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['quantity']); ?></td>
                        <td><?php echo htmlspecialchars($row['updated_at']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Medicines Section -->
        <div id="medicines"></div><br><br><br>
        <h2>Medicines</h2>
        <button class="print-button" onclick="printSection('medicinesSection')">Print Medicines</button>
        <div id="medicinesSection">
            <table class="table">
                <thead>
                    <tr>
                        <th>Medicine ID</th>
                        <th>Name</th>
                        <th>Quantity</th>
                        <th>Expiry Date</th>
                        <th>Updated At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $medicinesResult->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['medicine_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['quantity']); ?></td>
                        <td><?php echo htmlspecialchars($row['expiry_date']); ?></td>
                        <td><?php echo htmlspecialchars($row['updated_at']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Victims Section -->
        <div id="victims"></div><br><br><br>
        <h2>Victims</h2>
        <button class="print-button" onclick="printSection('victimsSection')">Print Victims</button>
        <div id="victimsSection">
            <table class="table">
                <thead>
                    <tr>
                        <th>Victims ID</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Registered At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $victimsResult->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['victim_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['age']); ?></td>
                        <td><?php echo htmlspecialchars($row['gender']); ?></td>
                        <td><?php echo htmlspecialchars($row['registered_at']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Volunteers Section -->
        <div id="volunters"></div><br><br><br>
        <h2>Volunteers</h2>
        <button class="print-button" onclick="printSection('volunteersSection')">Print Volunteers</button>
        <div id="volunteersSection">
            <table class="table">
                <thead>
                    <tr>
                        <th>Volunteer ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Skills</th>
                        <th>Availability</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $voluResult->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['volunteer_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['skills']); ?></td>
                        <td><?php echo htmlspecialchars($row['availability']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

<?php
$inventoryStmt->close();
$medicinesStmt->close();
$victimsStmt->close();
$voluStmt->close();
$conn->close();
?>
