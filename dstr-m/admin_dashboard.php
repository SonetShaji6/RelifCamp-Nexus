<?php
include 'db_config.php';

if ($_SESSION['loggedin'] != true){
    header('Location: login_page.html');
}

// Fetch camp details and associated camp officers
$camp_sql = "SELECT campdetails.*, users.username FROM campdetails LEFT JOIN users ON campdetails.camp_id = users.camp_id WHERE users.role='Camp Officer'";
$camp_table = mysqli_query($conn, $camp_sql);

// Fetch all officers (excluding administrators)
$off_sql = "SELECT users.*, campdetails.name FROM users LEFT JOIN campdetails ON campdetails.camp_id = users.camp_id WHERE users.role != 'Administrator'";
$off_table = mysqli_query($conn, $off_sql);

// Fetch donations
$don_sql = "SELECT * FROM donations";
$don_table = mysqli_query($conn, $don_sql);

// Fetch transactions
$tran_sql = "SELECT * FROM transaction";
$tran_table = mysqli_query($conn, $tran_sql);

$camps_sql1 = "SELECT camp_id, name FROM campdetails";
$camps_result = mysqli_query($conn, $camps_sql1);

$msg_sql="SELECT campdetails.name, users.username, users.user_id FROM campdetails LEFT JOIN users ON campdetails.camp_id = users.camp_id WHERE users.role='Camp Officer'";
$msg_table= mysqli_query($conn,$msg_sql);

// Update camp status
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $camp_id = $_POST['camp_id'];
    $new_status = $_POST['status'];
    $update_sql = "UPDATE campdetails SET status = '$new_status' WHERE camp_id = '$camp_id'";
    if (mysqli_query($conn, $update_sql)) {
        echo "<script>alert('Status updated successfully!');window.location.href='admin_dashboard.php';</script>";
        unset($_POST['update_status']);

        // Redirect to avoid form resubmission
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
    } else {
        echo "<script>alert('Error updating status: " . mysqli_error($conn) . "');</script>";
    }
}

// Fetch all FAQ entries
$faq_sql = "SELECT * FROM faq ORDER BY created_at DESC";
$faq_result = mysqli_query($conn, $faq_sql);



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
        header("Location: admin_dashboard.php");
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
    <title>Admin Dashboard</title>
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
    <div id="header"><script src="js/adm_header.js"></script></div>



    <!-- The Modal -->
    <div class="modal fade" id="myModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-xl"> <!-- Changed to modal-xl for extra-large modal -->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Webpage View</h4>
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
            <p>This is the admin dashboard.</p>
        </section>

        <section id="camps" class="scrollable-section"><br><br><br>
            <h2>Manage Camps</h2>
            <a href="create_camp.php" class="btn btn-primary mb-3">Create New Camp</a>
            <table class="table table-striped table-dark">
                <thead>
                    <tr>
                        <th>Camp Id</th>
                        <th>Camp Name</th>
                        <th>Camp Officer</th>
                        <th>Location</th>
                        <th>Current Occupancy</th>
                        <th>Capacity</th>
                        <th>Status</th>
                        <th>Date Created</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_row($camp_table)) { ?>
                        <tr>
                            <td><?php echo $row[0]; ?></td>
                            <td><a href='manage_camp.php?camp-id=<?php echo $row[0]; ?>'><?php echo $row[1]; ?></a></td>
                            <td><?php echo $row[7]; ?></td>
                            <td><?php echo $row[2]; ?></td>
                            <td><?php echo $row[3]; ?></td>
                            <td><?php echo $row[4]; ?></td>
                            <td>
                                <form class="status-form" action="admin_dashboard.php" method="POST">
                                    <input type="hidden" name="camp_id" value="<?php echo $row[0]; ?>">
                                    <select name="status" onchange="this.form.submit()">
                                        <option value="Active" <?php if ($row[5] == 'Active') echo 'selected'; ?>>Active</option>
                                        <option value="Inactive" <?php if ($row[5] == 'Inactive') echo 'selected'; ?>>Inactive</option>
                                        <option value="Closed" <?php if ($row[5] == 'Closed') echo 'selected'; ?>>Closed</option>
                                    </select>
                                    <input type="hidden" name="update_status" value="1">
                                </form>
                            </td>
                            <td><?php echo $row[6]; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>

        <section id="officers" class="scrollable-section"><br><br><br>
            <h2>List of All Officers</h2>
            <a href="add_officer.php" class="btn btn-primary mb-3">Add New Officers</a>
            <table class="table table-striped table-dark">
                <thead>
                    <tr>
                        <th>User Id</th>
                        <th>Officer Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Camp ID</th>
                        <th>Camp Name</th>
                        <th>Update</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_row($off_table)) { ?>
                        <tr>
                            <td><?php echo $row[0]; ?></td>
                            <td><?php echo $row[1]; ?></td>
                            <td><?php echo $row[3]; ?></td>
                            <td><?php echo $row[4]; ?></td>
                            <td><?php echo $row[5]; ?></td>
                            <td><?php echo $row[7]; ?></td>
                            <td><a href='update_user.php?uid=<?php echo $row[0] ?>' class="btn btn-primary">More..</a></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>

        <section id="donation" class="scrollable-section"><br><br><br>
            <h2>Donations Received</h2>
            <a href="add_donation.php" class="btn btn-primary mb-3">Add New Record</a>
            <a href="set_payment.php" class="btn btn-primary mb-3">Donation Method</a>
            <table class="table table-striped table-dark">
                <thead>
                    <tr>
                        <th>Donation Id</th>
                        <th>Donor Name</th>
                        <th>Amount</th>
                        <th>Items</th>
                        <th>Date</th>
                        <th>Update</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_row($don_table)) { ?>
                        <tr>
                            <td><?php echo $row[0]; ?></td>
                            <td><?php echo $row[1]; ?></td>
                            <td><?php echo $row[2]; ?></td>
                            <td><?php echo $row[3]; ?></td>
                            <td><?php echo $row[4]; ?></td>
                            <td><a href='update_record.php?rid=<?php echo $row[0] ?>' class="btn btn-primary">More..</a></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <h2>Transaction Records</h2>
            <table class="table table-striped table-dark">
                <thead>
                    <tr>
                        <th>Transaction Id</th>
                        <th>Amount</th>
                        <th>Received To</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_row($tran_table)) { ?>
                        <tr>
                            <td><?php echo $row[0]; ?></td>
                            <td><?php echo $row[1]; ?></td>
                            <td><?php echo $row[2]; ?></td>
                            <td><?php echo $row[3]; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>

        <section id="faq" class="scrollable-section"><br><br><br>
            <h2>FAQ</h2>
            <a href="add_ans.php" class="btn btn-primary mb-3">Add FaQ</a>

            <p>Reply to questions and manage FAQs here.</p>
            <div class="faq-list">
                <?php while ($row = mysqli_fetch_assoc($faq_result)) { ?>
                    <div class="faq-item" style="border: '3px solid #6f42c1'; padding:10px; margin:10px; border-radius:10px; ">
                        <h5><a href="update_ans.php?fid=<?php echo $row['faq_id'] ?>"><?php echo htmlspecialchars($row['question']); ?></a></h5>
                        <p style="text-align: left;"><strong>Answer:</strong> <?php echo htmlspecialchars($row['answer']); ?></p>
                    </div>
                <?php } ?>
            </div>
        </section>

        <section id="requests" class="scrollable-section"><br><br><br>
            <h2>Requirements of Camps</h2>
            <p>View requests of camps and manage resources.</p>
            <div class="row">
            
            <form method="GET" action="request.php" id="campForm">
            <div class="form-group">
                <label for="camp_id">Select a Camp</label>
                <select name="camp_id" id="camp_id" class="form-control" onchange="submitFormInModal()">
                    <option value="">-- Select Camp --</option>
                    <?php while ($camp = mysqli_fetch_row($camps_result)) { ?>
                    <option value="<?php echo $camp[0]; ?>">
                    <?php echo htmlspecialchars($camp[1]); ?>
                    </option>
                    <?php } ?>
                </select>
            </div>
            </form>
        </section>

        <section id="message" class="scrollable-section"><br><br><br>       
        <h2>Messages</h2>
            <p>Send and receive messages from officers.</p>
        <div>    
            <form id="messageForm" method="POST" action="admin_dashboard.php" style="display: flex; flex-direction: column; align-items: center;">
        <!-- Sender is the logged-in camp officer (automatically assigned in backend) -->
        
        <label for="receiver">Select Receiver:</label>
        <select id="receiver" name="receiver_id" class="form-control" required style="    height: 40px; width: 35vw;">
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
    <button onclick="toggleMessages('sent')" style="width:35vw;" >Sent Box</button>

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