<?php
require_once 'config.php';

// Check if ID is provided and handle the deletion
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Delete the FAQ from the database
    $query = "DELETE FROM faqs WHERE id = $id";
    if ($con->query($query)) {
        // Redirect to the FAQ page after successful deletion
        header("Location: AdminFaqview.php");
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
    <title>FAQs</title>
    <script type="text/javascript">
        // JavaScript function to confirm deletion
        function confirmDelete(id) {
            const confirmation = confirm("Are you sure you want to delete this FAQ?");
            if (confirmation) {
                // Redirect to the PHP page that handles the deletion
                window.location.href = "AdminFaqview.php?id=" + id;
            }
        }
    </script>
</head>
<body>

    <h1>FAQs List</h1>

    <?php
    // Fetch FAQs from the database
    $result = $con->query("SELECT * FROM faqs");

    if ($result->num_rows > 0) {
        echo "<table border='1'>
                <tr>
                    <th>ID</th>
                    <th>Question</th>
                    <th>Answer</th>
                    <th>Action</th>
                </tr>";
        
        // Display each FAQ
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . $row['id'] . "</td>
                    <td>" . htmlspecialchars($row['question']) . "</td>
                    <td>" . htmlspecialchars($row['answer']) . "</td>
                    <td>
                        <button onclick='confirmDelete(" . $row['id'] . ")'>Delete</button>
                    </td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "<p>No FAQs found.</p>";
    }

    $con->close();
    ?>

</body>
</html>
