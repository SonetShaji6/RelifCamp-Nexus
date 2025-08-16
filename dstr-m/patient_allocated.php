<?php
include 'db_config.php';

$victim_id = $_GET['victim_id'];
$camp_id = $_SESSION['camp_id'];

$csql = "SELECT * FROM `usedmedicines` WHERE patient_id=$victim_id";
$cres = mysqli_query($conn, $csql);

$vsql = "SELECT * FROM patients WHERE patient_id=$victim_id";
$vres = mysqli_query($conn, $vsql);
$vrow = mysqli_fetch_assoc($vres);

$inventorySql = "SELECT * FROM medicines WHERE camp_id = $camp_id";
$inventoryResult = mysqli_query($conn, $inventorySql);

// Store inventory details for JavaScript usage
$inventoryData = [];
while ($row = mysqli_fetch_assoc($inventoryResult)) {
    $inventoryData[] = $row;
}




if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $item_id = $_POST['itemName'];
    $quantity = $_POST['quantity'];

    // Retrieve item name based on item_id
    $itemSql = "SELECT name FROM medicines WHERE medicine_id = $item_id";
    $itemResult = mysqli_query($conn, $itemSql);
    $itemRow = mysqli_fetch_assoc($itemResult);
    $item_name = $itemRow['name'];


    $updateSql="UPDATE medicines SET unused=unused-$quantity,used=used+$quantity where medicine_id=$item_id && camp_id=$camp_id";

    // Insert into usedinventory table
    $insertSql = "INSERT INTO usedmedicines (patient_id, medicine_id, quantity, name) 
                  VALUES ('$victim_id', '$item_id', '$quantity', '$item_name')";
    if (mysqli_query($conn, $insertSql) && mysqli_query($conn,$updateSql)) {
        echo "<script>alert('Item added successfully.'); window.location.href='patient_allocated.php?victim_id=$victim_id';</script>";
    } else {
        echo "<script>alert('Error adding item: " . mysqli_error($conn) . "'); </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Details</title>
    <link rel="stylesheet" href="css/adm.css">
    <link rel="stylesheet" href="css/style2.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<section id="victims" class="scrollable-section"><br><br><br>
    <h2>Patient in Camp</h2>
    <!-- Victim Details Section -->
    <h6>Name : <?php echo $vrow['name']; ?> </h6>
    <h6>Age : <?php echo $vrow['age']; ?> </h6>
    <h6>Gender : <?php echo $vrow['gender']; ?> </h6>
    <h6>Medical Condition : <?php echo $vrow['medical_condition']; ?> </h6>
    <h6>Treatment : <?php echo $vrow['treatment']; ?> </h6>


    <br><br>
    <p>List of Medicines Using</p>

    <div id="victimsSection">
        <table class="table table-striped table-dark">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Quantity</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($crow = mysqli_fetch_assoc($cres)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($crow['name']); ?></td>
                        <td><?php echo htmlspecialchars($crow['quantity']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <br><br>
    <h4>Add Items For Use</h4>
    <form action="" method="POST">
        <div class="form-group">
            <label for="itemName">Item Name:</label>
            <select id="itemName" name="itemName" required>
                <?php foreach ($inventoryData as $row2) { ?>
                    <option value="<?php echo $row2['medicine_id']; ?>" data-max-quantity="<?php echo $row2['unused']; ?>">
                        <?php echo $row2['name']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="form-group">
            <label for="quantity">Quantity:</label>
            <input type="number" id="quantity" name="quantity" required>
        </div>

        <div class="form-group" style="display: flex;">
            <input type="submit" name="submit" value="Submit" style="margin-right: 10px;">
        </div>
    </form>
</section>

<script>
    // JavaScript to update the max quantity for the selected item
    document.getElementById('itemName').addEventListener('change', function () {
        var selectedItem = this.options[this.selectedIndex];
        var maxQuantity = selectedItem.getAttribute('data-max-quantity');
        var quantityInput = document.getElementById('quantity');

        // Update the max attribute of the quantity input
        quantityInput.max = maxQuantity;

        // Optionally, update placeholder or show message about max quantity
        quantityInput.placeholder = 'Max available: ' + maxQuantity;
    });

    // Trigger change event on page load to initialize the max quantity
    document.getElementById('itemName').dispatchEvent(new Event('change'));
</script>
</body>
</html>
