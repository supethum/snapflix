<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>

<html>
    <head>
        <style>
            /* Sidebar Styles */
            .sidebar {
                background-color: #2a2929; /* Darker Purple */
                color: white;
                height: 100vh;
                width: 200px;
                position: fixed;
                padding: 20px;
                transition: width 0.3s ease;
                border-radius: 10px;
            }

            .sidebar h2 {
                margin-bottom: 20px;
                color: #ff0000; /* Neon Pink for heading */
            }

            #menu-header{
                text-align: center;
                color: rgb(208, 5, 5);
            }

            .sidebar ul {
                list-style: none;
                padding: 0;
            }

            .sidebar ul li {
                margin: 15px 0;
            }

            .sidebar ul li a {
                color: white;
                padding: 10px;
                display: block;
                border-radius: 5px;
                transition: background 0.3s;
            }

            .sidebar ul li a:hover {
                background-color: #00000064; /* Neon Pink hover */
            }

            /* Toggle Button for Mobile */
            #sidebar-toggle {
                display: none;
                position: fixed;
                background-color: #000000b4; /* Neon Pink */
                color: white;
                border: none;
                padding: 10px;
                cursor: pointer;
                font-size: 16px;
                border-radius: 5px;
                z-index: 1000; /* Make sure it appears above other elements */
            }
            a {
                color: rgb(249, 249, 249);
                text-decoration:none;
            }

            .logOutBtn{
                background: none; 
                border: none;
                padding: 0; 
                margin: 0; 
                font: inherit; 
                color: #040404; 
                cursor: pointer; 
                outline: none;
                font-weight: 900;
                letter-spacing: 1px;
                font-size: 20px;
            }
            
        </style>
    </head>
    <body>
        <button id="sidebar-toggle" onclick="toggleSidebar()">☰ Menu</button>

        <div class="sidebar" id="sidebar">
            <h2 id="menu-header">Admin Panel</h2>
            <ul class="pages">
                <li><a href="admin_dash.php">Admin Dashboard</a></li>
                <li><a href="adminMovieManagement.php">Movie Management</a></li>
                <li><a href="admin_user_management.php">User Management</a></li>
                <li><a href="faq.php">Update FAQ</a></li>
                <li><a href="contact_view.php">Support</a></li>
                <li><a href="input_policy.php">Update Privacy Policy</a></li>
                <li><a href="admin_logout.php"><button class="logOutBtn">Log Out</button></a></li>
            </ul>
        </div>
    </body>
</html>
