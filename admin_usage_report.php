<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$total_sellers = 0;
$total_listings = 0; // This would need to be fetched from a listings table
$new_registrations_today = 0;

// Fetch total sellers
$result = $databaseConnection->query("SELECT COUNT(*) as total_sellers FROM seller_details");
if ($result) {
    $row = $result->fetch_assoc();
    $total_sellers = $row['total_sellers'];
    $result->free();
}

// Fetch total listings (assuming a table named 'listings' with a 'seller_id' column)
// For now, we'll just set a placeholder or fetch from a dummy table if available.
// If no listings table exists, this will remain 0.
$result = $databaseConnection->query("SELECT COUNT(*) as total_listings FROM hotels"); // Assuming 'hotels' table for listings
if ($result) {
    $row = $result->fetch_assoc();
    $total_listings = $row['total_listings'];
    $result->free();
}

// Fetch new registrations today (assuming a 'created_at' or 'registration_date' column in seller_details)
$today = date('Y-m-d');
$result = $databaseConnection->query("SELECT COUNT(*) as new_registrations FROM seller_details WHERE DATE(created_at) = '$today'");
if ($result) {
    $row = $result->fetch_assoc();
    $new_registrations_today = $row['new_registrations'];
    $result->free();
}

$databaseConnection->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usage Report</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .wrapper {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 250px;
            background-color: #343a40;
            color: #ffffff;
            padding: 20px;
            flex-shrink: 0;
        }
        .sidebar h3 {
            margin-bottom: 30px;
            text-align: center;
            color: #ffffff;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        .sidebar ul li {
            margin-bottom: 15px;
        }
        .sidebar ul li a {
            color: #ffffff;
            text-decoration: none;
            display: block;
            padding: 10px 15px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .sidebar ul li a:hover {
            background-color: #007bff;
        }
        .content {
            flex-grow: 1;
            padding: 20px;
        }
        .navbar {
            background-color: #ffffff;
            padding: 15px 20px;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .navbar h2 {
            margin: 0;
            color: #343a40;
        }
        .navbar .logout-btn {
            background-color: #dc3545;
            color: #ffffff;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }
        .navbar .logout-btn:hover {
            background-color: #c82333;
        }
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
                <h2>Website Usage Report</h2>
                <a href="admin_logout.php" class="logout-btn">Logout</a>
            </div>
            <div class="container-fluid">
                <h1>Real-time Usage Data</h1>
                <div class="row">
                    <div class="col-md-4">
                        <div class="card text-white bg-primary mb-3">
                            <div class="card-header">Total Sellers</div>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $total_sellers; ?></h5>
                                <p class="card-text">Number of registered sellers.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-white bg-success mb-3">
                            <div class="card-header">Total Listings</div>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $total_listings; ?></h5>
                                <p class="card-text">Total active listings (e.g., hotels, vehicles, restaurants).</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-white bg-warning mb-3">
                            <div class="card-header">New Registrations (Today)</div>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $new_registrations_today; ?></h5>
                                <p class="card-text">New sellers registered today.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- More detailed usage reports can be added here, e.g., charts, graphs -->
            </div>
        </div>
    </div>
    <script src="bootstrap.bundle.min.js"></script>
</body>
</html>