<?php
include 'db_config.php';

$campId=$_SESSION['camp_id'];
$csql="SELECT name,location,capacity,current_occupancy,status FROM `campdetails` WHERE camp_id='$campId'";
$cres=mysqli_query($conn,$csql);
$crow=mysqli_fetch_assoc($cres);

$occupied_sql="SELECT COUNT(*) FROM victims WHERE camp_id=$campId";
$occupied_res=mysqli_query($conn,$occupied_sql);
$occupied_row=mysqli_fetch_assoc($occupied_res);
$count=$occupied_row['COUNT(*)'];

mysqli_query($conn,"UPDATE `campdetails` SET `current_occupancy` = $count WHERE `camp_id` = $campId;");

// Fetch inventory
$inventorySql = "SELECT * FROM inventory WHERE camp_id = ?";
$inventoryStmt = $conn->prepare($inventorySql);
$inventoryStmt->bind_param("i", $campId);
$inventoryStmt->execute();
$inventoryResult = $inventoryStmt->get_result();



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

$co_sql = "SELECT * FROM `coworkers` WHERE `camp_id`=$campId";
$co_table = mysqli_query($conn, $co_sql);

$msg_sql="SELECT campdetails.name, users.username FROM campdetails LEFT JOIN users ON campdetails.camp_id = users.camp_id WHERE users.role='Camp Officer'";
$msg_table= mysqli_query($conn,$msg_sql);



    $request_sql = "SELECT * FROM requests WHERE camp_id = ? ORDER BY `request_type` ASC;";
    $stmt = $conn->prepare($request_sql);
    $stmt->bind_param("i", $campId);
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
        $_POST['update_status']=false;
        echo "<script>alert('Status updated successfully!');window.location.href='c_officer_dashboard.php';</script>";

    } else {
        echo "<script>alert('Error updating status: " . $stmt->error . "');</script>";

    }
}

$user_id = $_SESSION['user_id']; // Logged-in user's ID


// Fetch messages where the user is the receiver (inbox)
$inbox_sql = "SELECT messages.message_id, messages.message_content, users.username AS sender, messages.sent_at
              FROM messages
              JOIN users ON messages.sender_id = users.user_id
              WHERE messages.receiver_id = ?
              ORDER BY messages.sent_at DESC";
$stmt_inbox = $conn->prepare($inbox_sql);
$stmt_inbox->bind_param("i", $user_id);
$stmt_inbox->execute();
$inbox_result = $stmt_inbox->get_result();

// Fetch messages where the user is the sender (sent messages)
$sent_sql = "SELECT messages.message_id, messages.message_content, users.username AS receiver, messages.sent_at
             FROM messages
             JOIN users ON messages.receiver_id = users.user_id
             WHERE messages.sender_id = ?
             ORDER BY messages.sent_at DESC";
$stmt_sent = $conn->prepare($sent_sql);
$stmt_sent->bind_param("i", $user_id);
$stmt_sent->execute();
$sent_result = $stmt_sent->get_result();

// Handle message edit request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_message_id'])) {
    $edited_message_id = $_POST['edit_message_id'];
    $edited_content = $_POST['edited_content'];

    // Update the message content in the database
    $update_sql = "UPDATE messages SET message_content = ? WHERE message_id = ? AND sender_id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("sii", $edited_content, $edited_message_id, $user_id);

    if ($update_stmt->execute()) {
        echo "<script>alert('Message updated successfully.');</script>";

        unset($_POST['edit_message_id']);

        // Redirect to avoid form resubmission
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } else {
        echo "<script>alert('Failed to update message.');</script>";
    }
    $update_stmt->close();
}

// Display received messages



// Close statements and connection
$stmt_inbox->close();
$stmt_sent->close();


if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_msg'])){

            
    // Get the sender ID from the session (logged-in user)
            $sender_id = $_SESSION['user_id']; // Example: logged-in camp officer or admin
            $receiver_id = $_POST['receiver_id']; // ID of the selected receiver (admin or other camp officer)
            $message_content = $_POST['message_content'];
    
    // Check if message is empty
            if (empty($message_content)) {
                echo "Please enter a message.";
            }
    
    
    // Insert the message into the database
            $sql = "INSERT INTO messages (sender_id, receiver_id, message_content) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iis", $sender_id, $receiver_id, $message_content);
    
            if ($stmt->execute()) {
                echo "<script>alert('Message Send');</script>";
                unset($_POST['send_msg']);

        // Redirect to avoid form resubmission
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
            } else {
                echo "<script>alert('Failed to send message.');</script>";
            }
    
    // Close the statement and connection
            $stmt->close();
            
        }


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Camp Officer Dashboard</title>
    <link rel="stylesheet" href="css/adm.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var links = document.querySelectorAll('a[href*=".php"]');
            links.forEach(function(link) {
                link.addEventListener('click', function(event) {
                    event.preventDefault();
                    var href = this.getAttribute('href');
                    document.querySelector("#myModal .modal-body iframe").src = href;
                    $('#myModal').modal('show');
                });
            });
        });
        function submitFormInModal() {
    var form = document.getElementById('campForm');
    var campId = document.getElementById('camp_id').value;

    if (campId) {
        var params = new URLSearchParams(new FormData(form)).toString();
        var href = form.getAttribute('action') + '?' + params;

        // Set the iframe source to the URL with the form data
        document.querySelector("#myModal .modal-body iframe").src = href;

        // Show the modal
        $('#myModal').modal('show');
    }
}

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
        .message-container {
            display: none;
        }
        .message-container.active {
            display: block;
        }
        button {
            background-color: #6f42c1;
    color: antiquewhite;
    margin: 10px;
    padding: 10px;
    cursor: pointer;
    border-radius: 30px;
        }
    </style>
    <script>
        function toggleMessages(type) {
            // Hide both sections first
            document.getElementById('inbox').classList.remove('active');
            document.getElementById('sent').classList.remove('active');
            
            // Show the selected section
            document.getElementById(type).classList.add('active');
        }
    </script>
</head>
<body>
    <div id="header"><script src="js/camp_header.js"></script></div>



    <!-- The Modal -->
    <div class="modal fade" id="myModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-xl"> <!-- Changed to modal-xl for extra-large modal -->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="height: 70vh; overflow-y: auto;"> <!-- Set height and enable scrolling -->
                <iframe src="" frameborder="0" style="width: 100%; height: 100%;"></iframe> <!-- Full width and height -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
    </div>



    <div class="container" > <br><br><br>
        
        <section id="home" class="scrollable-section"><br><br><br>
            <h1>Welcome, <?php echo $_SESSION['username']; ?>!</h1>
            <p>This is the Camp Officer dashboard.</p>
            <table width="500px">
                <tr><h4><u>Camp Details</u></h4></tr>
                <tr>
                    <td>Name     :</td><td><?php echo $crow['name'];?></td>
                </tr>
                <tr>
                    <td>Location :</td><td><?php echo $crow['location'];?></td>
                </tr>
                <tr>
                    <td>Capacity :</td><td><?php echo $crow['capacity'];?></td>
                </tr>
                <tr>
                    <td>Occupancy:</td><td><?php echo $crow['current_occupancy'];?></td>
                </tr>
                <tr>
                    <td>Status   :</td><td><?php echo $crow['status'];?></td>
                </tr>
                <tr>
                    <td>  </td><td><a href="edit_camp.php?campId=<?php echo $campId; ?>" class="btn btn-primary mb-3">Edit</a></td>
                </tr>
            </table><br><br>
            <h2>Requests</h2>
            <a href="add_request.php" class="btn btn-primary mb-3">Add New Request</a><br>
            <table  class="table table-striped table-dark">
                <thead>
                    <tr>
                        <th>Request Type</th>
                        <th>Description</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $request_result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['request_type']); ?></td>
                            <td><?php echo htmlspecialchars($row['description']); ?></td>
                            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                            <td>
                                <form action="" method="POST">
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
        </section>

        <section id="inventory" class="scrollable-section"><br><br><br>
            <h2>Manage Camp Inventory</h2>

        <div id="inventory"></div><br><br><br>
        
        <h2>Inventory</h2>
        <a href="add_item.php" class="btn btn-primary mb-3">Add An Item</a><br>

        <button class="print-button" onclick="printSection('inventorySection')">Print Inventory</button>
        <div id="inventorySection">
        <table class="table table-striped table-dark">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Quantity</th>
                        <th>Used</th>
                        <th>Unused</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $inventoryResult->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['item_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['quantity']); ?></td>
                        <td><?php echo htmlspecialchars($row['used']); ?></td>
                        <td><?php echo htmlspecialchars($row['unused']); ?></td>
                        <td><a href='update_item.php?itemId=<?php echo $row['item_id'] ?>' class="btn btn-primary">Edit..</a></td>

                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

       
            
        </section>

        <section id="victims" class="scrollable-section"><br><br><br>
            <h2>Manage Victims in Camp</h2>
            <!-- Victims Section -->
        <div id="victims"></div><br><br><br>
        <h2>Victims</h2>
        <a href="add_victim.php" class="btn btn-primary mb-3">Add A Victim</a><br>
        <button class="print-button" onclick="printSection('victimsSection')">Print Victims</button>
        <div id="victimsSection">
        <table class="table table-striped table-dark">
                <thead>
                    <tr>
                        
                        <th>Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Address</th>
                        <th>Registered At</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $victimsResult->fetch_assoc()): ?>
                    <tr>
                        <td><a href="victim_allocated.php?victim_id=<?php echo $row['victim_id'] ?>"><?php echo htmlspecialchars($row['name']);          ?></a></td>
                        <td><?php echo htmlspecialchars($row['age']);           ?></td>
                        <td><?php echo htmlspecialchars($row['gender']);        ?></td>
                        <td><?php echo htmlspecialchars($row['address']);     ?></td>
                        <td><?php echo htmlspecialchars($row['registered_at']); ?></td>
                        <td><a href='update_victim.php?victimId=<?php echo $row['victim_id'] ?>' class="btn btn-primary">Edit..</a></td>

                    </tr>
                    <?php endwhile; ?>
                </tbody>
        </table>
        </div>

      
        </section>

        <section id="co-worker" class="scrollable-section"><br><br><br>
            <h2>Co-Workers In The Camp</h2>
            <a href="add_coworker.php" class="btn btn-primary mb-3">Add New Co-Worker</a>
            <table class="table table-striped table-dark">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Registered At</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_row($co_table)) { ?>
                        <tr>
                            <td><?php echo $row[2]; ?></td>
                            <td><?php echo $row[4]; ?></td>
                            <td><?php echo $row[3]; ?></td>
                            <td><?php echo $row[5]; ?></td>
                            <td><a href='update_coworker.php?uid=<?php echo $row[0] ?>' class="btn btn-primary">Edit..</a></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
           
        </section>

        <section id="volunters" class="scrollable-section"><br><br><br>
            <h2>Manage Volunters</h2>
              <!-- Volunteers Section -->
        <div id="volunters"></div><br><br><br>
        <h2>Volunteers</h2>
        <a href="add_volunteer.php" class="btn btn-primary mb-3">Add A Volunteers</a><br>

        <button class="print-button" onclick="printSection('volunteersSection')">Print Volunteers</button>
        <div id="volunteersSection">
            <table class="table table-striped table-dark">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Skills</th>
                        <th>Availability</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $voluResult->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['skills']); ?></td>
                        <td><?php echo htmlspecialchars($row['availability']); ?></td>
                        <td><a href='update_volunteer.php?victimId=<?php echo $row['volunteer_id'] ?>' class="btn btn-primary">Edit..</a></td>

                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        </section>

        <section id="messages" class="scrollable-section"><br><br><br>       
        <h2>Messages</h2>
            <p>Send and receive messages from officers.</p>
        <div>    
            <form id="messageForm" method="POST" action="#" style="display: flex; flex-direction: column; align-items: center;">
        <!-- Sender is the logged-in camp officer (automatically assigned in backend) -->
        
        <label for="receiver">Select Receiver:</label>
        <select id="receiver" name="receiver_id" class="form-control" required style="    height: 40px; width: 35vw;">
        <option value="111" >Admin</option>
    <?php
    // Loop through the result and populate options dynamically
    
    if (mysqli_num_rows($msg_table) > 0) {
        while ($row3 = mysqli_fetch_assoc($msg_table)) {
            // Use user_id for value, and display camp name + officer name in the dropdown
            echo "<option value='" . $row3['user_id'] . "'>" . $row3['name'] . "<sub>(".$row3['username'].")</sub></option>";
        }
    } else {
        echo "<option value=''>No camp officers available</option>";
    }
    ?>
</select>
        
        <label for="message">Message:</label>
        <textarea id="message" name="message_content"  class="form-control" rows="4" cols="50" required style=" width: 35vw;"></textarea>
        <input type="hidden" name="send_msg" value="1">

        <button type="submit"  class="btn btn-primary mb-5" style="    height: 40px; width: 35vw;">Send Message</button>
    </form>
    </div>
    <?php

?>
<!-- Toggle Buttons -->
<button onclick="toggleMessages('inbox')" style="width:35vw;">Inbox</button>
    <button onclick="toggleMessages('sent')" style="width:35vw;">Sent Box</button>

    <!-- Inbox Messages Section -->
    <div id="inbox" class="message-container">
        <h2>Your Inbox</h2>
        <?php
        if ($inbox_result->num_rows > 0) {
            echo "<ul>";
            while ($row = $inbox_result->fetch_assoc()) {
                echo "<li><strong>From:</strong> " . htmlspecialchars($row['sender']) . "<br>";
                echo "<strong>Message:</strong> " . htmlspecialchars($row['message_content']) . "<br>";
                echo "<small><strong>Sent at:</strong> " . htmlspecialchars($row['sent_at']) . "</small></li><hr>";
            }
            echo "</ul>";
        } else {
            echo "No received messages.";
        }
        ?>
    </div>

    <!-- Sent Messages Section -->
    <div id="sent" class="message-container">
        <h2>Your Sent Messages</h2>
        <?php
        if ($sent_result->num_rows > 0) {
            echo "<ul>";
            while ($row = $sent_result->fetch_assoc()) {
                echo "<li><strong>To:</strong> " . htmlspecialchars($row['receiver']) . "<br>";
                echo "<strong>Message:</strong> " . htmlspecialchars($row['message_content']) . "<br>";
                echo "<small><strong>Sent at:</strong> " . htmlspecialchars($row['sent_at']) . "</small>";
                
                // Add an edit button for each message sent by the user
                echo "<form method='POST' action=''>
                        <input type='hidden' name='edit_message_id' value='" . $row['message_id'] . "'>
                        <textarea name='edited_content' rows='3' class='form-control' cols='40'>" . htmlspecialchars($row['message_content']) . "</textarea><br>
                        <button type='submit' class='btn btn-primary mb-3'>Edit Message</button>
                      </form>";
                echo "</li><hr>";
            }
            echo "</ul>";
        } else {
            echo "No sent messages.";
        }
        ?>
    </div>

        </section>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>