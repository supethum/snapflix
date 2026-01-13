<?php
require_once 'config.php'; // Include your database configuration

// Check if a delete request was made
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_id'])) {
    $delete_id = $_POST['delete_id'];

    // Prepare SQL DELETE query
    $delete_sql = "DELETE FROM inquiries WHERE id = ?";
    $stmt = $con->prepare($delete_sql);
    $stmt->bind_param("i", $delete_id);

    if ($stmt->execute()) {
        echo "<script>alert('Inquiry ID $delete_id has been deleted successfully.');</script>";
    } else {
        echo "<p>Failed to delete inquiry. Please try again later.</p>";
    }

    $stmt->close();
}

// Fetch inquiries from the database
$sql = "SELECT id, inquiry_type, name, contact_number, email, message FROM inquiries ORDER BY id DESC";
$result = $con->query($sql);

// Count total inquiries
$count_sql = "SELECT COUNT(*) as total_count FROM inquiries";
$count_result = $con->query($count_sql);
$total_inquiries = $count_result->fetch_assoc()['total_count'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inquiries List - Movie Booking System</title>
    <link rel="stylesheet" href="css\contactview.css">

    <!-- JavaScript function for confirming deletion -->

    <script type="text/javascript">
        
        function confirmDelete(inquiryId) {
            const confirmation = confirm("Are you sure you want to delete inquiry ID: " + inquiryId + "?");
            if (confirmation) {
                document.getElementById('delete-form-' + inquiryId).submit();
            }
        }

        // Function to update total count on the page
        function updateInquiryCount(totalCount) {
            document.getElementById('inquiry-count').innerText = totalCount;
        }

        // Call the function when the page loads
        document.addEventListener('DOMContentLoaded', function() {
            updateInquiryCount(<?php echo $total_inquiries; ?>);
        });

    </script>
    <style>
        .inquiry-count-container {
            margin-bottom: 20px;
            font-size: 1.2rem;
            font-weight: bold;
            color: #f0f2f5;
            text-align: center;
        }
    </style>
</head>

<body>
        <?php
            include_once 'adminMenuBar.php';
        ?>

    <main>
        <h1>Inquiries List</h1>

        <!-- Inquiry count display -->
        <div class="inquiry-count-container">
            Total Inquiries: <span id="inquiry-count">0</span>
        </div>

        
        <?php
        // Check if any inquiries were found
        if ($result->num_rows > 0) {
            echo "<table border='1'>
                    <tr>
                        <th>ID</th>
                        <th>Inquiry Type</th>
                        <th>Name</th>
                        <th>Contact Number</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Action</th>
                    </tr>";
            
            // Output data of each row with a delete button
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . htmlspecialchars($row['id']) . "</td>
                        <td>" . htmlspecialchars($row['inquiry_type']) . "</td>
                        <td>" . htmlspecialchars($row['name']) . "</td>
                        <td>" . htmlspecialchars($row['contact_number']) . "</td>
                        <td>" . htmlspecialchars($row['email']) . "</td>
                        <td>" . htmlspecialchars($row['message']) . "</td>
                        <td>
                            <form id='delete-form-" . htmlspecialchars($row['id']) . "' action='' method='POST'>
                                <input type='hidden' name='delete_id' value='" . htmlspecialchars($row['id']) . "'>
                                <button type='button' onclick='confirmDelete(" . htmlspecialchars($row['id']) . ")'>Delete</button>
                            </form>
                        </td>
                    </tr>";
            }
            
            echo "</table>";
        } else {
            echo "<p>No inquiries found.</p>";
        }
        ?>

    </main>

</body>
</html>

<?php
$con->close(); // Close the database connection
?>
