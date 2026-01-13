<?php 
include_once 'config.php';



if (isset($_GET['id'])) {
    $id = $_GET['id'];


    $query = "SELECT * FROM faqs WHERE id = $id";
    $result = $con->query($query);

    if ($result->num_rows > 0) {
        $faq = $result->fetch_assoc();
    } else {
        echo "FAQ not found!";
        exit();
    }
} else {
    echo "Invalid request!";
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = $con->real_escape_string($_POST['question']);
    $answer = $con->real_escape_string($_POST['answer']);


    $query = "UPDATE faqs SET question = '$question', answer = '$answer' WHERE id = $id";
    if ($con->query($query)) {

        header("Location: faq.php");
        exit();
    } else {
        echo "Error: " . $con->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update FAQ</title>
    

    <link rel="stylesheet" href="css\updateFaq.css">
</head>
<body>

    <h2>Update FAQ</h2>
    <form method="POST" action="">
        <label for="question">Question:</label><br>
        <input type="text" id="question" name="question" value="<?php echo $faq['question']; ?>" required><br><br>

        <label for="answer">Answer:</label><br>
        <textarea id="answer" name="answer" rows="4" required><?php echo $faq['answer']; ?></textarea><br><br>

        <input type="submit" value="Update FAQ">
    </form>

    <br>
    <a href="AdminFaqview.php">Go to FAQ Page</a>

</body>
</html>
