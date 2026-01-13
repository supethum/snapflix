<?php 
include_once 'config.php';

$sql = "SELECT COUNT(user_id) AS total_users FROM user";
$result = $con->query($sql);
$total_users = $result->fetch_assoc()['total_users'];


$sql = "SELECT COUNT(booking_id) AS total_bookings FROM booking";
$result = $con->query($sql);
$total_bookings = $result->fetch_assoc()['total_bookings'];

$sql = "SELECT SUM(total_ammount) AS total_sum FROM booking";
$result = $con->query($sql);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $revenue = $row['total_sum'];
} else {
    echo "No data found.";
}

if (isset($_POST['add_notification'])) {
    $message = $_POST['notification_message'];
    $sql = "INSERT INTO notifications (message) VALUES ('$message')";
    
    if ($con->query($sql) === TRUE) {
        echo "<script>alert('New notification added successfully');</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $con->error;
    }
}

// Delete a notification
if (isset($_POST['delete_notification'])) {
    $id = $_POST['notification_id']; // Directly use the value from POST

    $sql = "DELETE FROM notifications WHERE notification_id = $id";

    if ($con->query($sql) === TRUE) {
        echo "<script>alert('Notification deleted successfully');</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $con->error;
    }
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Admin-Dashboard</title>
        <link rel="stylesheet" href="css\admindash.css">
    </head>
    <body>

        <?php
            include_once 'adminMenuBar.php';
        ?>

        <div class="main-content">
            <header>
                <h1>Admin DashBoard</h1>
            </header>
            <section class="stats">
                <div class="box">
                    <h3>Total Bookings</h3>
                    <p><?php echo $total_bookings; ?></p>
                </div>
                <div class="box">
                    <h3>Revenue</h3>
                    <p><?php echo "Rs. " . $revenue; ?></p>
                </div>
                <div class="box">
                    <h3>Total users</h3>
                    <p><?php echo $total_users; ?></p>
                </div>
            </section>
            <section class="notifications-section">
            <h2>Notifications</h2>
    
            <!-- Form to add a new notification -->
            <form method="POST" action="">
            <input class="input_box" type="text" name="notification_message" placeholder="Enter notification message" required>
            <button class="submit_btn" type="submit" name="add_notification">Add Notification</button>
            </form>
    
    <!-- List of notifications -->
    <ul>
        <?php
        // Fetch all notifications from the database
        $sql = "SELECT * FROM notifications ORDER BY created_at DESC";
        $result = $con->query($sql);
        
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $time = date('Y-m-d H:i:s', strtotime($row['created_at']));
                echo "<li class='notification-item'>
                        <span class='notification-message'>{$row['message']}</span> 
                        <small class='notification-time'>($time)</small> 
                        <form method='POST' action='' style='display:inline;'>
                            <input type='hidden' name='notification_id' value='{$row['notification_id']}'>
                            <button type='submit' name='delete_notification' class='delete-btn'>Delete</button>
                        </form>
                      </li>";
            }
        } else {
            echo "<li>No notifications</li>";
        }
        ?>
    </ul>
</section>
        </div>

        <script>
            function toggleSidebar() {
                var sidebar = document.getElementById("sidebar");
                if (sidebar.style.display === "block") {
                    sidebar.style.display = "none";
                } else {
                    sidebar.style.display = "block";
                }
            }
            function checkScreenSize() {
                var element = document.getElementById("menu-header");
                if (window.innerWidth <= 768) {
                    element.style.display = "none";  // Hides the element on mobile
                } else {
                    element.style.display = "block"; // Shows the element on larger screens
                }
            }
            checkScreenSize();
             window.onresize = checkScreenSize;
        </script>
    </body>
</html>
