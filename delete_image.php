<?php
// This file handles deleting images for a seller.
// It receives the image name from the dashboard and removes it from the database and the server.

// We start a session to remember who the seller is.
session_start();

// We tell PHP to show us all errors, which is very helpful for beginners to find and fix problems!
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start output buffering to prevent any unwanted output before our JSON.
ob_start();

// We tell the browser that our response will be in JSON format.
header('Content-Type: application/json');

// This will hold our message to send back to the browser.
$response = ['success' => false, 'message' => ''];

// We include our database connection file.
include 'db_connect.php';

// After including, we check if the database connection was successful.
if ($databaseConnection->connect_error) {
    $response['message'] = "Database connection failed: " . $databaseConnection->connect_error;
    ob_clean(); // Discard any buffered output.
    echo json_encode($response); // Send the error message as JSON.
    ob_end_flush(); // Flush the output buffer.
    exit(); // Stop the script.
}

// We assign the database connection to a shorter variable name for convenience.
$conn = $databaseConnection;

// We only process the request if it's a POST request (meaning data is being sent).
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the seller's email from the session. This is who is currently logged in.
    $sellerEmail = isset($_SESSION["email"]) ? $_SESSION["email"] : null;
    // Get the name of the image file to delete from the form data.
    $imageFileNameToDelete = isset($_POST['image_name']) ? $_POST['image_name'] : null;

    // If we don't have the seller's email or the image name, we send an error.
    if (!$sellerEmail || !$imageFileNameToDelete) {
        $response['message'] = "Seller email or image file name not provided.";
        ob_clean();
        echo json_encode($response);
        $conn->close();
        ob_end_flush();
        exit();
    }

    // First, we need to find the seller's information to know which image column to update.
    $stmt = $conn->prepare("SELECT hotel_image, restaurant_image, vehicle_image, businessType FROM seller_details WHERE email = ?");
    if ($stmt === false) {
        $response['message'] = "Prepare failed: " . $conn->error;
        ob_clean();
        echo json_encode($response);
        $conn->close();
        ob_end_flush();
        exit();
    }
    $stmt->bind_param("s", $sellerEmail); // Bind the email to the placeholder.
    $stmt->execute(); // Run the query.
    $result = $stmt->get_result(); // Get the results.
    $sellerData = $result->fetch_assoc(); // Get the seller's data as an associative array.
    $stmt->close(); // Close the statement.

    // If no seller data is found, send an error.
    if (!$sellerData) {
        $response['message'] = "Seller not found.";
        ob_clean();
        echo json_encode($response);
        $conn->close();
        ob_end_flush();
        exit();
    }

    $businessType = $sellerData['businessType']; // Get the seller's business type.
    $imageColumn = ''; // This will store the name of the database column where the image is.
    $foundInColumn = false; // A flag to check if we found the image.

    // We need to check the correct image column based on the business type.
    $imageColumnsToCheck = [];
    if ($businessType === 'hotel') {
        $imageColumnsToCheck = ['hotel_image'];
    } elseif ($businessType === 'restaurant') {
        $imageColumnsToCheck = ['restaurant_image'];
    } elseif ($businessType === 'vehicle') {
        $imageColumnsToCheck = ['vehicle_image'];
    } elseif ($businessType === 'All') {
        $imageColumnsToCheck = ['hotel_image', 'restaurant_image', 'vehicle_image'];
    } else {
        $response['message'] = "Unknown business type for image deletion.";
        ob_clean();
        echo json_encode($response);
        $conn->close();
        ob_end_flush();
        exit();
    }

    // Loop through the possible image columns to find the image to delete.
    foreach ($imageColumnsToCheck as $col) {
        if (!empty($sellerData[$col])) {
            $images = explode(',', $sellerData[$col]); // Split the comma-separated image names.
            foreach ($images as $img) {
                // If the image name matches, we found it!
                if (basename(trim($img)) === $imageFileNameToDelete) {
                    $imageColumn = $col; // Store the column name.
                    $foundInColumn = true; // Set the flag to true.
                    break 2; // Exit both loops.
                }
            }
        }
    }

    // If the image was not found in any relevant column, send an error.
    if (!$foundInColumn) {
        $response['message'] = "Image not found for this seller in any relevant category.";
        ob_clean();
        echo json_encode($response);
        $conn->close();
        ob_end_flush();
        exit();
    }

    // Now, we remove the image from the list of images in the database.
    $currentImages = $sellerData[$imageColumn] ? explode(',', $sellerData[$imageColumn]) : [];
    $updatedImages = array_filter($currentImages, function($img) use ($imageFileNameToDelete) {
        return basename(trim($img)) !== $imageFileNameToDelete;
    });
    $updatedImagesString = implode(',', array_map('trim', $updatedImages));

    // Prepare the SQL query to update the image column in the database.
    $updateStmt = $conn->prepare("UPDATE seller_details SET {$imageColumn} = ? WHERE email = ?");
    if ($updateStmt === false) {
        $response['message'] = "Prepare failed for update: " . $conn->error;
        ob_clean();
        echo json_encode($response);
        $conn->close();
        ob_end_flush();
        exit();
    }
    $updateStmt->bind_param("ss", $updatedImagesString, $sellerEmail); // Bind the updated image string and email.

    // Execute the update query.
    if ($updateStmt->execute()) {
        // If the database update is successful, delete the actual image file from the server.
        $filePath = "uploads/" . $imageFileNameToDelete;
        if (file_exists($filePath)) {
            unlink($filePath); // Delete the file.
        }
        $response['success'] = true; // Set success to true.
        $response['message'] = "Image deleted successfully."; // Set success message.
    } else {
        $response['message'] = "Failed to update database: " . $updateStmt->error; // Set error message.
    }
    $updateStmt->close(); // Close the update statement.

} else {
    // If it's not a POST request, send an error.
    $response['message'] = "Invalid request method.";
}

// Close the database connection.
$conn->close();

// Send the final JSON response to the browser.
ob_clean();
echo json_encode($response);
ob_end_flush();
exit(); // Stop the script.
?>