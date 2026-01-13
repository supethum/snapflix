<?php
// Database connection
include 'config.php';

// Fetch all FAQs from the database
$query = "SELECT * FROM faqs";
$result = $con->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ Page</title>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css\faq_user_view.css">
</head>
<body>

<button onclick="window.location.href='homePage.php';">Home</button>
    <h2>Frequently Asked Questions</h2>
    
    <div class="box-container">
        <?php
        if ($result->num_rows > 0) {
            while ($faq = $result->fetch_assoc()) {
                echo "
                <div class='box'>
                    <div class='heading'>
                        <h3>{$faq['question']}</h3>
                        <i class='fas fa-plus'></i>
                    </div>
                    <p class='content'>{$faq['answer']}</p>
                </div>
                ";
            }
        } else {
            echo "<p>No FAQs available.</p>";
        }
        ?>
    </div>

    <!-- Include JavaScript for accordion functionality -->
    <script src="js\faq.js"></script>
</body>
</html>
