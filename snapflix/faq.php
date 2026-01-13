<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New FAQ</title>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css\FAQ.css">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>
<body>
    <?php
            include_once 'adminMenuBar.php';
    ?>

        <div class="container">
        <h2>Add a New FAQ</h2>
        <form method="POST" action="process_faq.php" class="faq-form" onsubmit="return confirmSubmission()">
            <label for="question">Question:</label><br>
            <input type="text" id="question" name="question" required><br><br>

            <label for="answer">Answer:</label><br>
            <textarea id="answer" name="answer" rows="4" required></textarea><br><br>

            <input type="submit" value="Add FAQ">
            <a href="AdminFaqview.php" class="faq-link"><i class="fas fa-arrow-left"></i> Go to FAQ Page</a>
        </form>
    </div>


    <script>
        function confirmSubmission() {
            return confirm("Are you sure you want to add this FAQ?");
        }
    </script>


</body>
</html>
