<?php
// Show all errors so we can find problems easily.
error_reporting(E_ALL);
ini_set('display_errors', 'On');

// This file helps our website get information from the database.

// Show all errors so we can find problems easily.
error_reporting(E_ALL);
ini_set('display_errors', 'On');

// Database connection details.
// In a real website, keep these secret!
$databaseServername = "localhost";
$databaseUsername = "root";
$databasePassword = "Naveendra1";
$databaseName = "lankatravel";

try {
    // Try to connect to the database.
    $databaseConnection = new mysqli($databaseServername, $databaseUsername, $databasePassword, $databaseName);

// Check if the connection worked.
if ($databaseConnection->connect_error) {
    // If not, return a JSON error response.
    header('Content-Type: application/json');
    echo json_encode(['error' => "Database connection failed: " . $databaseConnection->connect_error]);
    exit;
}

// Get search information from the web address.
$userDestination = isset($_GET['destination']) ? $_GET['destination'] : '';
$numberOfPeople = isset($_GET['numPeople']) ? $_GET['numPeople'] : '';
$startingPoint = isset($_GET['from']) ? $_GET['from'] : '';

// Log search details for checking.
error_log("User Destination: " . $userDestination);
error_log("Number of People: " . $numberOfPeople);
error_log("Starting Point: " . $startingPoint);

// Create a search pattern for the destination.
$searchPattern = "%" . $userDestination . "%";
error_log("Search Pattern (Destination): " . $searchPattern);

// --- Get Hotel Information ---
// Ask the database for hotels that match the destination.
$hotelQuery = "SELECT ID, businessName, hotel_location, contact_no, email, numRooms, pricePerNight, hotel_image, businessType, username FROM seller_details WHERE businessType IN ('hotel', 'All') AND (hotel_location LIKE ? OR ? = '')";

try {
    // Prepare and run the hotel search.
    $statementHotels = $databaseConnection->prepare($hotelQuery);
    $statementHotels->bind_param("ss", $searchPattern, $userDestination);
    $statementHotels->execute();
    $hotels = $statementHotels->get_result()->fetch_all(MYSQLI_ASSOC);
    error_log("Hotels Found: " . print_r($hotels, true));
    $statementHotels->close();
} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode(['error' => "Hotel query failed: " . $e->getMessage()]);
    exit;
}

// --- Get Restaurant Information ---
// Ask the database for restaurants that match the destination.
$restaurantQuery = "SELECT ID, businessName, restaurant_location, contact_no, email, Dish, Price, restaurant_image, businessType, username FROM seller_details WHERE businessType IN ('restaurant', 'All') AND (restaurant_location LIKE ? OR ? = '')";

try {
    // Prepare and run the restaurant search.
    $statementRestaurants = $databaseConnection->prepare($restaurantQuery);
    $statementRestaurants->bind_param("ss", $searchPattern, $userDestination);
    $statementRestaurants->execute();
    $restaurants = $statementRestaurants->get_result()->fetch_all(MYSQLI_ASSOC);
    error_log("Restaurants Found: " . print_r($restaurants, true));
    $statementRestaurants->close();
} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode(['error' => "Restaurant query failed: " . $e->getMessage()]);
    exit;
}

// --- Get Vehicle Information ---
// Ask the database for vehicles that match the starting point.
$vehicleQuery = "SELECT ID, businessName, vehicle_location, contact_no, email, price_for_kilometer, vehicle_image, businessType, vehicle_type, username FROM seller_details WHERE businessType IN ('vehicle', 'All') AND (LOWER(vehicle_location) LIKE LOWER(?) OR ? = '')";

try {
    // Prepare and run the vehicle search.
    $statementVehicles = $databaseConnection->prepare($vehicleQuery);
    $startingPointPattern = "%" . $startingPoint . "%";
    $statementVehicles->bind_param("ss", $startingPointPattern, $startingPoint);
    $statementVehicles->execute();
    $vehicles = $statementVehicles->get_result()->fetch_all(MYSQLI_ASSOC);
    error_log("Vehicles Found: " . print_r($vehicles, true));
    $statementVehicles->close();
} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode(['error' => "Vehicle query failed: " . $e->getMessage()]);
    exit;
}

// Put all the found information into one answer for the website.
$responseArray = [
    'hotels' => array_map(function ($hotelInfo) {
        return [
            'id' => $hotelInfo['ID'],
            'businessName' => $hotelInfo['businessName'],
            'location' => $hotelInfo['hotel_location'],
            'contact_no' => $hotelInfo['contact_no'],
            'email' => $hotelInfo['email'],
            'numRooms' => $hotelInfo['numRooms'],
            'pricePerNight' => $hotelInfo['pricePerNight'],
            'image' => base64_encode($hotelInfo['hotel_image']),
            'username' => $hotelInfo['username']
        ];
    }, $hotels),
    'restaurants' => array_map(function ($restaurantInfo) {
        return [
            'id' => $restaurantInfo['ID'],
            'businessName' => $restaurantInfo['businessName'],
            'location' => $restaurantInfo['restaurant_location'],
            'contact_no' => $restaurantInfo['contact_no'],
            'email' => $restaurantInfo['email'],
            'Dish' => $restaurantInfo['Dish'],
            'Price' => $restaurantInfo['Price'],
            'image' => base64_encode($restaurantInfo['restaurant_image']),
            'username' => $restaurantInfo['username']
        ];
    }, $restaurants),
    'vehicles' => array_map(function ($vehicleInfo) {
        return [
            'id' => $vehicleInfo['ID'],
            'businessName' => $vehicleInfo['businessName'],
            'location' => $vehicleInfo['vehicle_location'],
            'contact_no' => $vehicleInfo['contact_no'],
            'email' => $vehicleInfo['email'],
            'price_for_kilometer' => $vehicleInfo['price_for_kilometer'],
            'vehicle_type' => $vehicleInfo['vehicle_type'],
            'image' => base64_encode($vehicleInfo['vehicle_image']),
            'username' => $vehicleInfo['username']
        ];
    }, $vehicles)
];

// Tell the website that our answer is in JSON format.
header('Content-Type: application/json');
// Send the answer to the website.
echo json_encode($responseArray);

// Close the database connection.
$databaseConnection->close();
} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode(['error' => "An unexpected error occurred: " . $e->getMessage()]);
    exit;
}
?>