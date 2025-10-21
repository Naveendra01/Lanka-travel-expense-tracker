<?php
// This file helps us connect to our database.
// It contains the important information needed to talk to the database.

// These are the details for connecting to the database.
// IMPORTANT: In a real, secure website, you would hide these details better!
$databaseServername = "localhost"; // This is usually "localhost" if your database is on the same computer.
$databaseUsername = "root"; // Your database username (like a login name).
$databasePassword = "Naveendra1"; // Your database password (like a secret code).
$databaseName = "lankatravel"; // The name of your database where all the information is stored.

// We try to connect to the database using the details we just set.
// The 'new mysqli()' part creates a new connection.
$databaseConnection = new mysqli($databaseServername, $databaseUsername, $databasePassword, $databaseName);

// We check if the connection to the database worked.
if ($databaseConnection->connect_error) {
    // If it didn't work, we stop the program and log the error.
    // We don't output anything to prevent breaking JSON responses.
    error_log("Database connection failed: " . $databaseConnection->connect_error);
    die(json_encode(['success' => false, 'message' => 'Database connection failed.']));
}
