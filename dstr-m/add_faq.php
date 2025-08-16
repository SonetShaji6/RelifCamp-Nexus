<?php
include 'db_config.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $question = $_POST['question'];
    $answer = $_POST['answer'];

    if(isset($_POST['update'])){
    $stmt = $conn->prepare("INSERT INTO `faq` (`faq_id`, `question`, `answer`, `created_at`) VALUES (NULL, ?, ?, CURRENT_TIMESTAMP)");
    $stmt->bind_param("ss", $question, $answer);

    if ($stmt->execute()) {
        echo "<script>alert('FaQ added successfully!');</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
}


    $stmt->close();
}

 



?>
<html>
<head>

    <link rel="stylesheet" href="css/adm.css">
    <link rel="stylesheet" href="css/style2.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container" style="padding: 5vw;">
<div class="faq-item">
  
  <h4 class="faq-question">Add New FaQ</h4>

<form action="add_faq.php" method="POST" class="update-form">
  <div class="form-group">
    <label for="question" class="form-label dark">Question:</label>
    <textarea class="form-control" id="question" style="    background-color: #32325d; border-radius: 20px;" name="question" rows="3"></textarea>
  </div>
  <div class="form-group">
    <label for="answer" class="form-label dark" style="visibility: hidden;">Answer:</label>
    <textarea class="form-control" id="answer" style="    background-color: #32325d; border-radius: 20px; visibility: hidden;" name="answer" rows="3"></textarea>
  </div>
  <div class="form-group" style="display: flex;">
                <input type="submit" name="update" value="Add Answer" style="margin-right: 10px;">
    </div>
  
</form>
</div>
</body>
</html>