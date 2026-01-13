<?php

include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];

$query = "SELECT * FROM user WHERE user_id = '$userId'";
$result = mysqli_query($con, $query);
$user = mysqli_fetch_assoc($result);

//notifications
$sql = "SELECT message, created_at FROM notifications ORDER BY created_at DESC";
$result = $con->query($sql);

// Store notifications in an array
$notifications = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $notifications[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>SnapFlix</title>
        <link rel = "stylesheet" href = "css/hf.css">
        <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    </head>
    <body>
        <!--Header-->
        <header class="header">
            <div class="logo-container">
                <img class="logo" src = "src/logo.png">
            </div>
            <!-- Search Bar -->
            <div class="search-container">
            <i class='bx bx-search'></i>
                <input type="text" placeholder="Search...">
                <button>Search</button>
            </div>
            <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        /* Basic styles */
        body {
            font-family: Arial, sans-serif;
            transition: filter 0.3s ease;
        }

        /* Button styling */
        button {
            background-color: transparent;
            color: white;
            border: none;
            padding: 5px 5px;
            font-size: 14px;
            cursor: pointer;
            border-radius: 5px;
        }

        button:hover {
            color: red;
        }

        /* Modal styling */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.5);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background-color: black;
            margin: 15% auto;
            padding: 20px;
            border: none;
            width: 30%;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
        }

        .not{
            color: #ff0000b6;
        }

        /* Close button styling */
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover,
        .close:focus {
            color: red;
            text-decoration: none;
            cursor: pointer;
        }

        /* Notification icon styling */
        .notification {
            font-size: 50px;
            color: #007bff;
        }
    </style>
</head>
<body>

    <button onclick="showModal()">
        <i class='bx bx-bell'></i> Notifications
    </button>

    <div id="modal" class="modal">
        <div class="modal-content">
            <span onclick="closeModal()" class="close">&times;</span>
            <h3 class="not">Notifications</h3>
            <?php if (!empty($notifications)): ?>
                <?php foreach ($notifications as $notification): ?>
                    <div class="notification-item">
                        <p><?php echo htmlspecialchars($notification['message']); ?></p>
                        <small><?php echo htmlspecialchars($notification['created_at']); ?></small>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No notifications available.</p>
            <?php endif; ?>
        </div>
    </div>
    <script src="js/header.js"></script>

            <div class="profile-container">
            <a href="profile.php"><img src="<?php echo !empty($user['profile_picture']) ? 'uploads/' . $user['profile_picture'] : 'src\icon.jpg'; ?>" alt="Profile Picture"></a>
            </div>
        </header>
        <ul class = "menu">
            <li class = "submenu"><a href = "homePage.php">Home</a></li>
            <!--category-->
            <li class = "submenu">
                <div class="dropdown">
                <button>Language</button>
                <div class="content">
                 <a href="sinhala.php" id="active">Sinhala</a>
                 <a href="english.php">English</a>
                 <a href="tamil.php">Tamil</a>
                 <a href="hindi.php">Hindi</a>
                </div>
               </div></li>
            <li class = "submenu"><a href = "nowShowing.php">Now Showing</a></li>
            <li class = "submenu"><a href = "comingSoon.php">Coming Soon</a></li>
            <li class = "submenu"><a href = "offers.php">Offers</a></li>
            <li class = "submenu2"><a href = "faq_user_view.php">Support</a></li>
        </ul>
    </body>
</html>