<?php
// Start a new session or resume the existing one.
session_start();

// If the admin is not logged in, send them to the login page.
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <style>
        /* Basic styles for the page background. */
        body {
            background-color: #f8f9fa;
        }
        /* Makes the sidebar and main content sit next to each other. */
        .wrapper {
            display: flex;
            min-height: 100vh;
        }
        /* Styles for the sidebar menu. */
        .sidebar {
            width: 250px;
            background-color: #343a40;
            color: #ffffff;
            padding: 20px;
            flex-shrink: 0;
        }
        /* Title inside the sidebar. */
        .sidebar h3 {
            margin-bottom: 30px;
            text-align: center;
            color: #ffffff;
        }
        /* List of links in the sidebar. */
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        /* Each link item in the sidebar. */
        .sidebar ul li {
            margin-bottom: 15px;
        }
        /* Styles for the links in the sidebar. */
        .sidebar ul li a {
            color: #ffffff;
            text-decoration: none;
            display: block;
            padding: 10px 15px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        /* Changes link background when you hover over it. */
        .sidebar ul li a:hover {
            background-color: #007bff;
        }
        /* Styles for the main content area. */
        .content {
            flex-grow: 1;
            padding: 20px;
        }
        /* Styles for the top navigation bar. */
        .navbar {
            background-color: #ffffff;
            padding: 15px 20px;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        /* Title in the top navigation bar. */
        .navbar h2 {
            margin: 0;
            color: #343a40;
        }
        /* Styles for the logout button in the top navigation bar. */
        .navbar .logout-btn {
            background-color: #dc3545;
            color: #ffffff;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }
        /* Changes logout button background when you hover over it. */
        .navbar .logout-btn:hover {
            background-color: #c82333;
        }
        /* Styles for the information cards. */
        .card {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <nav class="sidebar">
            <h3>Admin Panel</h3>
            <ul>
                <li><a href="admin_dashboard.php">Dashboard</a></li>
                <li><a href="admin_manage_sellers.php">Manage Sellers</a></li>
                <li><a href="admin_usage_report.php">Usage Report</a></li>
                <li><a href="admin_logout.php">Logout</a></li>
            </ul>
        </nav>
        <div class="content">
            <div class="navbar">
                <h2>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</h2>
                <a href="admin_logout.php" class="logout-btn">Logout</a>
            </div>
            <div class="container-fluid mt-4">
                <h1>Dashboard Overview</h1>
                <div class="row">
                    <div class="col-md-4">
                        <div class="card text-white bg-primary mb-3">
                            <div class="card-header">Total Sellers</div>
                            <div class="card-body">
                                <h5 class="card-title">Loading...</h5>
                                <p class="card-text">Number of registered sellers.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-white bg-success mb-3">
                            <div class="card-header">Active Listings</div>
                            <div class="card-body">
                                <h5 class="card-title">Loading...</h5>
                                <p class="card-text">Total active listings across all sellers.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-white bg-warning mb-3">
                            <div class="card-header">New Registrations (Today)</div>
                            <div class="card-body">
                                <h5 class="card-title">Loading...</h5>
                                <p class="card-text">New sellers registered today.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="bootstrap.bundle.min.js"></script>
    <script>
        // This runs when the page is ready.
        document.addEventListener('DOMContentLoaded', function() {
            fetchDashboardData();
        });

        // This function gets dashboard data from the server.
        function fetchDashboardData() {
            fetch('admin/fetch_dashboard_data.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.querySelector('.card.bg-primary .card-title').textContent = data.totalSellers;
                        document.querySelector('.card.bg-success .card-title').textContent = data.activeListings;
                        document.querySelector('.card.bg-warning .card-title').textContent = data.newRegistrationsToday;
                    } else {
                        console.error('Error fetching dashboard data:', data.message);
                        document.querySelector('.card.bg-primary .card-title').textContent = 'Error';
                        document.querySelector('.card.bg-success .card-title').textContent = 'Error';
                        document.querySelector('.card.bg-warning .card-title').textContent = 'Error';
                    }
                })
                .catch(error => {
                    console.error('Network error fetching dashboard data:', error);
                    document.querySelector('.card.bg-primary .card-title').textContent = 'N/A';
                    document.querySelector('.card.bg-success .card-title').textContent = 'N/A';
                    document.querySelector('.card.bg-warning .card-title').textContent = 'N/A';
                });
        }
    </script>
</body>
</html>