<?php
// This file gets detailed information about an item from the database.

// Don't show extra spaces or HTML before our JSON data.
ob_start();
// Show all errors for easy debugging.
ini_set('display_errors', 'On');
error_reporting(E_ALL);
// Save errors to a log file.
ini_set('log_errors', 'On');
ini_set('error_log', 'php_errors.log');

// Tell the browser our answer is JSON.
header('Content-Type: application/json');

// Connect to the database.
include 'db_connect.php';

// Default answer if something goes wrong.
$response = ['success' => false, 'message' => 'Something went wrong with your request.'];

// Check if database connection worked.
if (!$databaseConnection || $databaseConnection->connect_error) {
    $response['message'] = 'Database connection failed: ' . $databaseConnection->connect_error;
    ob_clean();
    echo json_encode($response);
    exit();
}

// Check if 'id' and 'type' are in the web address.
if (isset($_GET['id']) && isset($_GET['type'])) {
    $itemId = intval($_GET['id']);
    $itemType = $_GET['type'];
    $databaseStatement = null;
    $sqlQuery = "";

    // Choose the correct database question based on item type.
    switch ($itemType) {
        case 'hotel':
            $sqlQuery = "SELECT ID, businessName, hotel_location AS location, contact_no, email, pricePerNight, numRooms, hotel_image AS image, businessType, username FROM seller_details WHERE ID = ? AND businessType = 'hotel'";
            break;
        case 'restaurant':
            $sqlQuery = "SELECT ID, businessName, restaurant_location AS location, contact_no, email, pricePerPax, restaurant_image AS image, businessType, username FROM seller_details WHERE ID = ? AND businessType = 'restaurant'";
            break;
        case 'vehicle':
            $sqlQuery = "SELECT ID, businessName, vehicle_location AS location, contact_no, email, price_for_kilometer, vehicle_image AS image, businessType, username FROM seller_details WHERE ID = ? AND businessType = 'vehicle'";
            break;
        default:
            $response['message'] = 'Unknown business type.';
            ob_clean();
            echo json_encode($response);
            exit();
    }

    // Prepare the database question.
    $databaseStatement = $databaseConnection->prepare($sqlQuery);

    // Check if preparing the question worked.
    if (!$databaseStatement) {
        $response['message'] = 'Failed to prepare database statement: ' . $databaseConnection->error;
        ob_clean();
        echo json_encode($response);
        exit();
    }

    // Bind the item ID to the question.
    $databaseStatement->bind_param("i", $itemId);

    // Run the database question.
    if ($databaseStatement->execute()) {
        $queryResult = $databaseStatement->get_result();

        // If we found data.
        if ($queryResult->num_rows > 0) {
            $itemData = $queryResult->fetch_assoc();

            // Fix image paths if needed.
            if (!empty($itemData['image'])) {
                $imagePaths = explode(',', $itemData['image']);
                $prefixedImagePaths = [];
                foreach ($imagePaths as $singlePath) {
                    $trimmedPath = trim($singlePath);
                    if (!preg_match('/\.(png|jpg|jpeg|gif)$/i', $trimmedPath)) {
                        $trimmedPath .= '.png';
                    }
                    if (!empty($trimmedPath) && strpos($trimmedPath, 'uploads/') === false) {
                        $prefixedImagePaths[] = 'uploads/' . $trimmedPath;
                    } else {
                        $prefixedImagePaths[] = $trimmedPath;
                    }
                }
                $itemData['image'] = implode(',', $prefixedImagePaths);
            }

            // Prepare successful response.
            $response = [
                'success' => true,
                'data' => $itemData
            ];
        } else {
            $response['message'] = 'No details found for this item.';
        }
    } else {
        $response['message'] = 'Error executing database query: ' . $databaseStatement->error;
    }

    $databaseStatement->close();
} else {
    $response['message'] = 'Please provide both an item ID and a type.';
}

$databaseConnection->close();

// Send the final answer as JSON.
ob_clean();
echo json_encode($response);
exit();
?>
