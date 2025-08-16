<?php
    include 'db_config.php';

    if(isset($_GET['camp_id']))
    {
        $_SESSION['camp_id_r']=$_GET['camp_id'];
    }
    $camp_id=$_SESSION['camp_id_r'];

    $request_sql = "SELECT * FROM requests WHERE camp_id = ?         ORDER BY request_type ASC";
    $stmt = $conn->prepare($request_sql);
    $stmt->bind_param("i", $camp_id);
    $stmt->execute();
    $request_result = $stmt->get_result();


    // Handle status update

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $request_id = $_POST['request_id'];
    $new_status = $_POST['status'];

    // Update the status of the request
    $update_sql = "UPDATE requests SET status = ? WHERE request_id = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("si", $new_status, $request_id);
    

    if ($stmt->execute()) {
        echo "<script>alert('Status updated successfully!');window.location.href='request.php'</script>";

    } else {
        echo "<script>alert('Error updating status: " . $stmt->error . "');</script>";

    }
}
?>

<body style="background-color: #30115e;">

<h3 style="color: aliceblue;">Requests for Camp ID: <?php echo htmlspecialchars($camp_id); ?></h3>
<div style="display: flex; flex-direction: column; align-items: stretch;">
            <table border="1" style="background-color:#30115e; color:beige;">
                <thead>
                    <tr>
                        <th>Request ID</th>
                        <th>Request Type</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $request_result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['request_id']); ?></td>
                            <td><?php echo htmlspecialchars($row['request_type']); ?></td>
                            <td><?php echo htmlspecialchars($row['description']); ?></td>
                            <td><?php echo htmlspecialchars($row['status']); ?></td>
                            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                            <td>
                                <form action="request.php" method="POST">
                                    <input type="hidden" name="request_id" value="<?php echo $row['request_id']; ?>">
                                    <select name="status" onchange="this.form.submit()">
                                        <option value="Pending" <?php if ($row['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                                        <option value="In Progress" <?php if ($row['status'] == 'In Progress') echo 'selected'; ?>>In Progress</option>
                                        <option value="Resolved" <?php if ($row['status'] == 'Resolved') echo 'selected'; ?>>Resolved</option>
                                    </select>
                                    <input type="hidden" name="update_status" value="1">
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
</div>
    </div>
</body>