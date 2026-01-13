<?php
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
    <link rel="stylesheet" href="css/adminFaqview.css">
</head>
<body>

    <h2>Frequently Asked Questions</h2>
    
    <!-- <a href="add_faq.php">Add a New FAQ</a> -->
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
                    <div class='actions'>
                        <a href='update_faq.php?id={$faq['id']}'>Edit</a>
                        <a href='delete_faq.php?id={$faq['id']}' onclick='return confirm(\"Are you sure you want to delete this FAQ?\");'>Delete</a>
                    </div>
                </div>
                ";
            }
        } else {
            // echo "<p>No FAQs available.</p>";
        }
        ?>
    </div>

    <div class="btn">
        <button><a href="admin_dash.php">Dashboard</a></button>
    </div>
    
    <!-- Include JavaScript for accordion functionality -->
    <script src="js\faq.js"></script>
</body>
</html>
