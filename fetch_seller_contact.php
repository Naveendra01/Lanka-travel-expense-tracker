<?php
// This file gets seller contact details from the database.

// Database connection details.
$databaseServername = "localhost";
$databaseUsername = "root";
$databasePassword = "Naveendra1";
$databaseName = "lankatravel";

// Create connection.
$databaseConnection = new mysqli($databaseServername, $databaseUsername, $databasePassword, $databaseName);

// Check connection.
if ($databaseConnection->connect_error) {
    die("Connection failed: " . $databaseConnection->connect_error);
}

// Tell the browser our answer is JSON.
header('Content-Type: application/json');

// Check if the username is provided.
if (isset($_GET['username'])) {
    $username = $_GET['username'];

    // Prepare a SQL statement to prevent SQL injection.
    $sql = "SELECT businessName, contact_no, email FROM seller_details WHERE username = ?";
    $statement = $databaseConnection->prepare($sql);

    if ($statement) {
        $statement->bind_param("s", $username);
        $statement->execute();
        $result = $statement->get_result();

        if ($result->num_rows > 0) {
            // Fetch seller details.
            $sellerDetails = $result->fetch_assoc();
            echo json_encode(['success' => true, 'data' => $sellerDetails]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Seller not found.']);
        }
        $statement->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to prepare statement: ' . $databaseConnection->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Username not provided.']);
}

$databaseConnection->close();
?>