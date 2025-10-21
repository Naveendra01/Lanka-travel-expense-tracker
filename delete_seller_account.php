<?php
// This file handles deleting a seller's account and associated images.

// We start a session to remember who the seller is.
session_start();

// We tell PHP to show us all errors, which is very helpful for beginners to find and fix problems!
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start output buffering to prevent any unwanted output before our redirection.
ob_start();

// We include our database connection file.
include 'db_connect.php';

// After including, we check if the database connection was successful.
if ($databaseConnection->connect_error) {
    // If connection fails, we store an error message in the session and redirect.
    $_SESSION['delete_message'] = "Database connection failed: " . $databaseConnection->connect_error;
    header('Location: account_deleted_success.php');
    ob_end_flush();
    exit();
}

// We assign the database connection to a shorter variable name for convenience.
$conn = $databaseConnection;

// Get the seller's email. We prioritize POST data for deletion requests, then session.
$sellerEmail = isset($_POST['email']) ? $_POST['email'] : (isset($_SESSION["email"]) ? $_SESSION["email"] : null);

// If no seller email is found, store an error message and redirect.
if (!$sellerEmail) {
    $_SESSION['delete_message'] = "Seller email not provided or not logged in.";
    header('Location: account_deleted_success.php');
    $conn->close();
    ob_end_flush();
    exit();
}

// --- Step 1: Fetch seller's image paths to delete physical files ---
// We prepare a question to get the image paths from the database.
$stmt = $conn->prepare("SELECT hotel_image, restaurant_image, vehicle_image FROM seller_details WHERE email = ?");
if ($stmt === false) {
    $_SESSION['delete_message'] = "Prepare failed to fetch images: " . $conn->error;
    header('Location: account_deleted_success.php');
    $conn->close();
    ob_end_flush();
    exit();
}
$stmt->bind_param("s", $sellerEmail); // Bind the email.
$stmt->execute(); // Run the query.
$result = $stmt->get_result(); // Get the results.
$sellerData = $result->fetch_assoc(); // Get the seller's data.
$stmt->close(); // Close the statement.

// If seller data is found, we proceed to delete the images.
if ($sellerData) {
    $imageColumns = ['hotel_image', 'restaurant_image', 'vehicle_image']; // List of columns that might contain image paths.
    foreach ($imageColumns as $column) {
        if (!empty($sellerData[$column])) {
            $images = explode(',', $sellerData[$column]); // Split comma-separated image paths.
            foreach ($images as $image) {
                $filePath = "uploads/" . basename(trim($image)); // Construct the full file path.
                if (file_exists($filePath)) {
                    unlink($filePath); // Delete the actual file from the server.
                }
            }
        }
    }
}

// --- Step 2: Delete the seller's record from the database ---
// We prepare a question to delete the seller's record.
$deleteStmt = $conn->prepare("DELETE FROM seller_details WHERE email = ?");
if ($deleteStmt === false) {
    $_SESSION['delete_message'] = "Prepare failed to delete account: " . $conn->error;
    header('Location: account_deleted_success.php');
    $conn->close();
    ob_end_flush();
    exit();
}
$deleteStmt->bind_param("s", $sellerEmail); // Bind the email.

// Execute the delete query.
if ($deleteStmt->execute()) {
    // If deletion is successful, clear the session and set a success message.
    session_unset(); // Remove all session variables.
    session_destroy(); // Destroy the session.
    $_SESSION['delete_message'] = "Account and associated images deleted successfully.";
} else {
    // If deletion fails, set an error message.
    $_SESSION['delete_message'] = "Failed to delete account: " . $deleteStmt->error;
}
$deleteStmt->close(); // Close the statement.

// Close the database connection.
$conn->close();

// Redirect to the success page.
header('Location: account_deleted_success.php');
ob_end_flush(); // Flush the output buffer and send to browser.
exit(); // Stop the script.
?>
?>