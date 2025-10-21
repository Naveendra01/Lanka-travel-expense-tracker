<?php
// This PHP file helps us show a list of hotels that we get from our database.

// Database connection configuration.
// IMPORTANT: In a real application, sensitive information like passwords
// should be stored securely (e.g., environment variables) and not hardcoded directly in the code.
$databaseServername = "localhost"; // This is usually "localhost" if your database is on the same computer.
$databaseUsername = "root"; // Your database username.
$databasePassword = "Naveendra1"; // Your database password.
$databaseName = "lankatravel"; // The name of your database.

// Create a new MySQLi database connection.
$databaseConnection = new mysqli($databaseServername, $databaseUsername, $databasePassword, $databaseName);

// Check if the database connection was successful.
if ($databaseConnection->connect_error) {
    // If connection fails, we stop the script and display a clear error message.
    die("Connection failed: " . $databaseConnection->connect_error);
}

// This is our question (SQL query) to the database to find hotel details.
// We want to select the ID, businessName, hotel_location, contact_no, email,
// numRooms, pricePerNight, hotel_image, and businessType from the `seller_details` table.
// We specifically look for entries where `businessType` is 'hotel'
// and we order the results alphabetically by `businessName`.
$sqlQuery = "SELECT ID, businessName, hotel_location, contact_no, email, numRooms, pricePerNight, hotel_image, businessType
        FROM seller_details
        WHERE businessType = 'hotel'
        ORDER BY businessName ASC";

// Execute the SQL query.
$queryResult = $databaseConnection->query($sqlQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Hotels</title> <!-- A simple title for the hotels page -->
    <style>
        /* Basic body styling */
        body {
            font-family: Arial, sans-serif; /* Simple font */
            margin-top: 0px; /* No extra space around the page */
            margin-right: 0px; /* No extra space around the page */
            margin-bottom: 0px; /* No extra space around the page */
            margin-left: 0px; /* No extra space around the page */
            padding-top: 0px; /* No extra space inside the page */
            padding-right: 0px; /* No extra space inside the page */
            padding-bottom: 0px; /* No extra space inside the page */
            padding-left: 0px; /* No extra space inside the page */
            background-color: #f4f4f4; /* Light gray background */
        }
        /* Container for the main content */
        .container {
            width: 80%; /* Takes up 80% of the screen width */
            margin-top: 20px; /* Space above */
            margin-right: auto; /* Centers the container horizontally */
            margin-bottom: 20px; /* Space below */
            margin-left: auto; /* Centers the container horizontally */
            background-color: #ffffff; /* White background */
            padding-top: 20px; /* Space inside */
            padding-right: 20px; /* Space inside */
            padding-bottom: 20px; /* Space inside */
            padding-left: 20px; /* Space inside */
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1); /* A soft shadow */
        }
        /* Styling for individual hotel cards */
        .hotel-card {
            border: 1px solid #dddddd; /* Light gray border */
            margin-bottom: 20px; /* Space below each card */
            padding-top: 15px; /* Space inside */
            padding-right: 15px; /* Space inside */
            padding-bottom: 15px; /* Space inside */
            padding-left: 15px; /* Space inside */
            background-color: #ffffff; /* White background */
        }
        /* Image styling within hotel cards */
        .hotel-card img {
            max-width: 100%; /* Picture won't be bigger than its space */
            height: auto; /* Keep picture proportions */
            display: block; /* Takes its own line */
            margin-bottom: 10px; /* Space below the picture */
        }
        /* Heading styling within hotel cards */
        .hotel-card h3 {
            margin-top: 0px; /* No extra space on top */
        }
        /* Paragraph styling within hotel cards */
        .hotel-card p {
            margin-top: 5px; /* Space above */
            margin-bottom: 5px; /* Space below */
        }
        /* Price tag specific styling */
        .price-tag {
            color: green; /* Green color for price */
            font-weight: bold; /* Thick text */
        }
        /* Contact information styling */
        .contact-info {
            font-size: 0.9em; /* Smaller font */
            color: #555555; /* Medium gray text */
        }
        /* Navigation bar styling */
        nav {
            background-color: #333333; /* Dark gray background */
            padding-top: 10px; /* Space inside */
            padding-bottom: 10px; /* Space inside */
            text-align: center; /* Links in the middle */
        }
        /* Navigation links styling */
        nav a {
            color: white; /* White text */
            text-decoration: none; /* No underline */
            margin-right: 15px; /* Space between links */
            margin-left: 15px; /* Space between links */
        }
    </style>
</head>
<body>

<!-- Navigation bar -->
<nav>
    <a href="home.html">Home Page</a>
    <a href="hotels.php">Hotels Page</a>
    <a href="#">About Us</a>
    <a href="#">Contact Us</a>
</nav>

<div class="container">
    <h1>Available Hotels</h1> <!-- Main title for the page -->
    <?php
    // Check if the query returned any results.
    if ($queryResult && $queryResult->num_rows > 0) {
        // Loop through each row (hotel) fetched from the database.
        while($row = $queryResult->fetch_assoc()) {
            // Determine the image URL. If hotel_image is empty, use a placeholder image.
            $imageUrl = !empty($row['hotel_image']) ? htmlspecialchars($row['hotel_image']) : 'https://via.placeholder.com/300x200?text=No+Hotel+Image';
            // Format price information if available.
            $priceInfo = !empty($row['pricePerNight']) ? '<p class="price-tag">$' . number_format((float)$row['pricePerNight'], 2) . ' per night</p>' : '';
            // Display number of rooms if available.
            $specificDetails = !empty($row['numRooms']) ? '<p>Rooms: ' . htmlspecialchars($row['numRooms']) . ' available</p>' : '';
            // Construct the link to the hotel details page.
            $detailsLink = 'card_detail.html?id=' . htmlspecialchars($row['ID']) . '&type=hotel'; // Changed to card_detail.html and added type
            ?>
            <!-- Individual hotel card display -->
            <div class="hotel-card">
                <!-- Hotel image -->
                <img src="<?php echo $imageUrl; ?>" alt="<?php echo htmlspecialchars(isset($row['businessName']) ? $row['businessName'] : 'No Image'); ?>">
                <!-- Hotel name and type -->
                <h3><?php echo htmlspecialchars(isset($row['businessName']) ? $row['businessName'] : 'N/A'); ?> (Hotel)</h3>
                <!-- Hotel location -->
                <p>Location: <?php echo htmlspecialchars(isset($row['hotel_location']) ? $row['hotel_location'] : 'N/A'); ?></p>
                <?php echo $priceInfo; ?> <!-- Display price information -->
                <?php echo $specificDetails; ?> <!-- Display specific details like number of rooms -->
                <!-- Contact information -->
                <p class="contact-info">Contact: <?php echo htmlspecialchars(isset($row['contact_no']) ? $row['contact_no'] : 'N/A'); ?></p>
                <p class="contact-info">Email: <?php echo htmlspecialchars(isset($row['email']) ? $row['email'] : 'N/A'); ?></p>
                <!-- Link to view full details of the hotel -->
                <a href="<?php echo $detailsLink; ?>">View Details</a>
            </div>
            <?php
        }
    } else {
        // If no hotels are found, display a message.
        echo "<p>No hotels found at this time. Please check back later!</p>";
    }
    $databaseConnection->close(); // Close the database connection.
    ?>
</div>

</body>
</html>
