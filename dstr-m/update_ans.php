<?php
include 'db_config.php';

$fid=$_GET['fid'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $faq_id = $_POST['faq_id'];
    $answer = $_POST['answer'];

    if(isset($_POST['update'])){
    $stmt = $conn->prepare("UPDATE faq SET answer=? WHERE faq_id=?");
    $stmt->bind_param("si", $answer, $faq_id);

    if ($stmt->execute()) {
        echo "<script>alert('Answer updated successfully!');</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
    }
    elseif (isset($_POST['delete'])) {
        $stmt = $conn->prepare("DELETE FROM faq WHERE faq_id=?");
        $stmt->bind_param("i", $faq_id);

        if ($stmt->execute()) {
            echo "<script>alert('Faq deleted successfully!');</script>";
            echo"<script>window.history.back();</script>";
            exit;
        }

    }
    echo"<script>window.close();</script>";

    $stmt->close();
}

 


// Fetch all FAQ entries
$faq_sql = "SELECT * FROM faq  WHERE faq_id=$fid";
$faq_result = mysqli_query($conn, $faq_sql);

?>
<html>
<head>
<style>
        .delete-btn {
            background-color: red;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
        }
</style>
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
<?php $row = mysqli_fetch_assoc($faq_result) ?>  
  <h4 class="faq-question"><?php echo htmlspecialchars($row['question']); ?></h4>
  <p class="faq-answer"><strong>Answer:</strong> <?php echo htmlspecialchars($row['answer']); ?></p>
</div>
<form action="update_ans.php?fid=<?php echo $fid ?>" method="POST" class="update-form">
  <div class="form-group">
    <label for="answer" class="form-label dark">Update Answer:</label>
    <textarea class="form-control" id="answer" style="    background-color: #32325d; border-radius: 20px;" name="answer" rows="3"><?php echo htmlspecialchars($row['answer']); ?></textarea>
  </div>

  <input type="hidden" name="faq_id" value="<?php echo $row['faq_id']; ?>"><br>
  <div class="form-group" style="display: flex;">
                <input type="submit" name="update" value="Update Answer" style="margin-right: 10px;">
                <input type="submit" name="delete" value="Delete" class="delete-btn">
    </div>
  
</form>
</div>
</body>
</html>