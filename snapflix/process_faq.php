<?php 
include_once 'config.php';


// Check if form data is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['question'], $_POST['answer'])) {
    $question = $con->real_escape_string($_POST['question']);
    $answer = $con->real_escape_string($_POST['answer']);
    
    // Insert the new FAQ into the database
    $query = "INSERT INTO faqs (question, answer) VALUES ('$question', '$answer')";
    if ($con->query($query)) {
        // display page after successful addition
        header("Location: AdminFaqview.php");
        exit();
    } else {
        echo "Error: " . $con->error;
    }
}
?>
