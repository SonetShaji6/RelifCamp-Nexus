<?php
session_start();
include 'db_config.php'; // Include your database configuration file

// Fetch all users except the logged-in user
$user_id = 1;
$users_sql = "SELECT user_id, username FROM users WHERE user_id != ?";
$users_stmt = $conn->prepare($users_sql);
$users_stmt->bind_param("i", $user_id);
$users_stmt->execute();
$users_result = $users_stmt->get_result();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['receiver_id'])) {
    $receiver_id = $_POST['receiver_id'];

    // Fetch chat history
    $chat_sql = "SELECT * FROM messages WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?) ORDER BY sent_at ASC";
    $chat_stmt = $conn->prepare($chat_sql);
    $chat_stmt->bind_param("iiii", $user_id, $receiver_id, $receiver_id, $user_id);
    $chat_stmt->execute();
    $chat_result = $chat_stmt->get_result();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['message']) && isset($_POST['receiver_id'])) {
    $message = $_POST['message'];
    $receiver_id = $_POST['receiver_id'];

    // Insert new message into the database
    $insert_sql = "INSERT INTO messages (sender_id, receiver_id, content, sent_at) VALUES (?, ?, ?, NOW())";
    $insert_stmt = $conn->prepare($insert_sql);
    $insert_stmt->bind_param("iis", $user_id, $receiver_id, $message);

    if ($insert_stmt->execute()) {
        header("Location: messages.php?receiver_id=$receiver_id");
    } else {
        echo "Error: " . $insert_stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #121212;
            color: #ffffff;
        }
        .container {
            margin-top: 50px;
        }
        .user-list {
            background-color: #1c1c1c;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .chat-box {
            background-color: #1c1c1c;
            padding: 20px;
            border-radius: 10px;
        }
        .chat-message {
            background-color: #333;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .chat-message.sent {
            text-align: right;
            background-color: #007bff;
        }
        .chat-message.received {
            text-align: left;
            background-color: #444;
        }
        .chat-input {
            background-color: #333;
            color: #fff;
            border: none;
            padding: 10px;
            width: 100%;
            border-radius: 5px;
        }
        .chat-input:focus {
            background-color: #444;
            outline: none;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
            padding: 10px;
            border-radius: 5px;
            color: #fff;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="user-list">
            <h2>Select a User to Chat With</h2>
            <ul class="list-group">
                <?php while ($user = $users_result->fetch_assoc()) { ?>
                    <li class="list-group-item">
                        <a href="messages.php?receiver_id=<?php echo $user['user_id']; ?>" class="btn btn-link"><?php echo htmlspecialchars($user['username']); ?></a>
                    </li>
                <?php } ?>
            </ul>
        </div>

        <?php if (isset($chat_result)) { ?>
            <div class="chat-box">
                <h3>Chat with <?php echo htmlspecialchars($_POST['receiver_id']); ?></h3>
                <div class="chat-history">
                    <?php while ($chat = $chat_result->fetch_assoc()) { ?>
                        <div class="chat-message <?php echo $chat['sender_id'] == $user_id ? 'sent' : 'received'; ?>">
                            <p><?php echo htmlspecialchars($chat['content']); ?></p>
                            <small><?php echo $chat['sent_at']; ?></small>
                        </div>
                    <?php } ?>
                </div>
                <form action="messages.php" method="POST">
                    <div class="form-group">
                        <input type="text" name="message" class="chat-input" placeholder="Type your message" required>
                        <input type="hidden" name="receiver_id" value="<?php echo $_POST['receiver_id']; ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">Send</button>
                </form>
            </div>
        <?php } ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>