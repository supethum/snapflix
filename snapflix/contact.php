<?php
include_once 'header.php';
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inquiry_type = $_POST['inquiry_type'];
    $name = $_POST['name'];
    $contact_number = $_POST['contact_number'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO inquiries (inquiry_type, name, contact_number, email, message) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $inquiry_type, $name, $contact_number, $email, $message);

    if ($stmt->execute()) {
        $success_message = "Your inquiry has been submitted successfully!";
    } else {
        $error_message = "Oops! Something went wrong. Please try again later.";
    }

    $stmt->close();
}

$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Movie Booking System</title>
    <link rel="stylesheet" href="css/contact.css">
</head>
<body>
    <main>
        <h1 class="contact">Contact Us</h1>
        <?php
        if (isset($success_message)) {
            echo "<p class='success'>$success_message</p>";
        }
        if (isset($error_message)) {
            echo "<p class='error'>$error_message</p>";
        }
        ?>
        <form action="contact.php" method="post" id="contact-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="inquiry_type">Inquiry Type:</label>
                    <select name="inquiry_type" id="inquiry_type" required>
                        <option value="">Select an option</option>
                        <option value="General">General</option>
                        <option value="Booking">Booking</option>
                        <option value="Technical">Technical</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" name="name" id="name" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="contact_number">Contact Number:</label>
                    <input type="tel" name="contact_number" id="contact_number" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" name="email" id="email" required>
                </div>
            </div>
            <div class="form-group">
                <label for="message">Message:</label>
                <textarea name="message" id="message" rows="5" required></textarea>
            </div>
            <button type="submit">Submit</button>
        </form>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('contact-form');

            form.addEventListener('submit', function(event) {
                const name = document.getElementById('name').value.trim();
                const email = document.getElementById('email').value.trim();
                const message = document.getElementById('message').value.trim();

                if (name === '' || email === '' || message === '') {
                    event.preventDefault();
                    alert('Please fill in all required fields.');
                }
            });
        });

    </script>
</body>
</html>
<?php
include_once 'footer.php';
?>
