<?php
ini_set('display_errors', 'On'); // Turn on for debugging
ini_set('log_errors', 'On');
ini_set('error_log', 'C:/wamp64/www/LTET/php_error.log'); // Specify a full path for the error log

// Tell the browser our answer is JSON.
header('Content-Type: application/json');

// This file gets information about hotels, restaurants, and vehicles
// in a specific location.

// Database connection details.
$databaseServername = "localhost";
$databaseUsername = "root";
$databasePassword = "Naveendra1";
$databaseName = "lankatravel";

// Try to connect to the database.
$databaseConnection = new mysqli($databaseServername, $databaseUsername, $databasePassword, $databaseName);

// Check if the connection worked.
if ($databaseConnection->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $databaseConnection->connect_error]);
    exit();
}

// Default answer if something goes wrong.
$response = ['success' => false, 'message' => '', 'data' => []];

// Check if 'location' is provided and not empty.
if (isset($_GET['location']) && !empty($_GET['location'])) {
    $searchLocation = $databaseConnection->real_escape_string($_GET['location']);
    error_log("Search Location received: " . $searchLocation); // Log the received location

    // This is our question to the database.
    // We look for businesses (hotels, restaurants, vehicles)
    // whose location matches the search location (ignoring case and extra spaces).
    // We sort the results by business name.
    $sqlQuery = "SELECT ID, businessName, hotel_location, restaurant_location, vehicle_location, contact_no, email, numRooms, pricePerNight, pricePerPax, price_for_kilometer, hotel_image, restaurant_image, vehicle_image, businessType FROM seller_details WHERE businessType IN ('hotel', 'restaurant', 'vehicle') AND (LOWER(TRIM(hotel_location)) = LOWER(TRIM('$searchLocation')) OR LOWER(TRIM(restaurant_location)) = LOWER(TRIM('$searchLocation')) OR LOWER(TRIM(vehicle_location)) = LOWER(TRIM('$searchLocation'))) ORDER BY businessName ASC";
    error_log("SQL Query: " . $sqlQuery); // Log the SQL query

    // Ask the question to the database.
    $queryResult = $databaseConnection->query($sqlQuery);

    // Check if the database gave us a result.
    if ($queryResult) {
        $response['debug'] = [
            'searchLocation' => $searchLocation,
            'sqlQuery' => $sqlQuery,
            'numRows' => $queryResult->num_rows
        ];
        error_log("Number of rows found: " . $queryResult->num_rows); // Log number of rows

        // If we found businesses.
        if ($queryResult->num_rows > 0) {
            // Go through each business found.
            while($rowOfData = $queryResult->fetch_assoc()) {
                // Make sure image fields are not empty.
                $rowOfData['hotel_image'] = !empty($rowOfData['hotel_image']) ? $rowOfData['hotel_image'] : '';
                $rowOfData['restaurant_image'] = !empty($rowOfData['restaurant_image']) ? $rowOfData['restaurant_image'] : '';
                $rowOfData['vehicle_image'] = !empty($rowOfData['vehicle_image']) ? $rowOfData['vehicle_image'] : '';
                
                // Add this business's information to our list of answers.
                $response['data'][] = $rowOfData;
            }
            // Everything worked.
            $response['success'] = true;
            $response['message'] = 'Data fetched successfully.';
        } else {
            // No businesses found for that location.
            $response['success'] = true; // Still a success, just no data
            $response['message'] = 'No businesses found for this location. Please try a different place.';
        }
    } else {
        // Problem asking the question to the database.
        $response['message'] = 'Database query failed: ' . $databaseConnection->error;
        $response['debug']['sqlError'] = $databaseConnection->error;
        error_log("Database query failed: " . $databaseConnection->error); // Log database error
    }
} else {
    // If no location is provided, fetch all distinct locations for debugging purposes
    $sqlQuery = "SELECT DISTINCT hotel_location AS location FROM seller_details WHERE hotel_location IS NOT NULL AND hotel_location != ''
                 UNION
                 SELECT DISTINCT restaurant_location AS location FROM seller_details WHERE restaurant_location IS NOT NULL AND restaurant_location != ''
                 UNION
                 SELECT DISTINCT vehicle_location AS location FROM seller_details WHERE vehicle_location IS NOT NULL AND vehicle_location != ''
                 ORDER BY location ASC";
    error_log("Fetching all distinct locations. SQL Query: " . $sqlQuery);

    $queryResult = $databaseConnection->query($sqlQuery);

    if ($queryResult) {
        if ($queryResult->num_rows > 0) {
            $locations = [];
            while($rowOfData = $queryResult->fetch_assoc()) {
                $locations[] = $rowOfData['location'];
            }
            $response['success'] = true;
            $response['message'] = 'No location provided. Here are all distinct locations found in the database for debugging:';
            $response['data'] = $locations;
        } else {
            $response['success'] = true;
            $response['message'] = 'No location provided and no distinct locations found in the database.';
        }
    } else {
        $response['message'] = 'Database query failed for distinct locations: ' . $databaseConnection->error;
        $response['debug']['sqlError'] = $databaseConnection->error;
        error_log("Database query failed for distinct locations: " . $databaseConnection->error);
    }
}

// Close the database connection.
$databaseConnection->close();
// Send our final answer as JSON.
echo json_encode($response);
?>