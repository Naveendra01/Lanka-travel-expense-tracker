<?php
ob_start(); // Start output buffering at the very beginning

header('Content-Type: application/json');
ini_set('display_errors', 1); // Temporarily turn on error display for debugging
error_reporting(E_ALL); // Temporarily turn on error reporting for debugging

include 'db_connect.php';

// Check if the database connection was successful
if ($databaseConnection->connect_error) {
    ob_clean(); // Discard any buffered output before sending JSON
    echo json_encode(['success' => false, 'message' => 'Database connection failed after include: ' . $databaseConnection->connect_error]);
    ob_end_flush(); // Flush the output buffer and send to browser
    exit();
}
// Assign $databaseConnection to $conn for consistency with the rest of the script
$conn = $databaseConnection;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $seller_id = isset($_POST['seller_id']) ? $_POST['seller_id'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';

    if (empty($seller_id) || empty($email)) {
        ob_clean(); // Discard any buffered output before sending JSON
        echo json_encode(['success' => false, 'message' => 'Seller ID and Email are required.']);
        $conn->close();
        ob_end_flush(); // Flush the output buffer and send to browser
        exit();
    }

    $updateFields = [];
    $bindTypes = '';
    $bindParams = [];

    // Personal Info Fields
    if (isset($_POST['name'])) {
        $updateFields[] = 'username = ?';
        $bindTypes .= 's';
        $bindParams[] = $_POST['name'];
    }
    if (isset($_POST['phone'])) {
        $updateFields[] = 'contact_no = ?';
        $bindTypes .= 's';
        $bindParams[] = $_POST['phone'];
    }

    // Business Info Fields
    if (isset($_POST['businessName'])) {
        $updateFields[] = 'businessName = ?';
        $bindTypes .= 's';
        $bindParams[] = $_POST['businessName'];
    }
    if (isset($_POST['businessType'])) {
        $updateFields[] = 'businessType = ?';
        $bindTypes .= 's';
        $bindParams[] = $_POST['businessType'];
    }

    // Conditional Business Type Fields
    $businessType = isset($_POST['businessType']) ? $_POST['businessType'] : '';
    if ($businessType === 'hotel' || $businessType === 'All') {
        if (isset($_POST['hotel_location'])) {
            $updateFields[] = 'hotel_location = ?';
            $bindTypes .= 's';
            $bindParams[] = $_POST['hotel_location'];
        }
        if (isset($_POST['numRooms'])) {
            $updateFields[] = 'numRooms = ?';
            $bindTypes .= 'i';
            $bindParams[] = $_POST['numRooms'];
        }
        if (isset($_POST['pricePerNight'])) {
            $updateFields[] = 'pricePerNight = ?';
            $bindTypes .= 'd';
            $bindParams[] = $_POST['pricePerNight'];
        }
    }
    if ($businessType === 'restaurant' || $businessType === 'All') {
        if (isset($_POST['restaurant_location'])) {
            $updateFields[] = 'restaurant_location = ?';
            $bindTypes .= 's';
            $bindParams[] = $_POST['restaurant_location'];
        }
        if (isset($_POST['Dish'])) {
            $updateFields[] = 'Dish = ?';
            $bindTypes .= 's';
            $bindParams[] = $_POST['Dish'];
        }
        if (isset($_POST['Price'])) {
            $updateFields[] = 'Price = ?';
            $bindTypes .= 'd';
            $bindParams[] = $_POST['Price'];
        }
    }
    if ($businessType === 'vehicle' || $businessType === 'All') {
        if (isset($_POST['vehicle_location'])) {
            $updateFields[] = 'vehicle_location = ?';
            $bindTypes .= 's';
            $bindParams[] = $_POST['vehicle_location'];
        }
        if (isset($_POST['vehicle_type'])) {
            $updateFields[] = 'vehicle_type = ?';
            $bindTypes .= 's';
            $bindParams[] = $_POST['vehicle_type'];
        }
        if (isset($_POST['price_for_kilometer'])) {
            $updateFields[] = 'price_for_kilometer = ?';
            $bindTypes .= 'i'; // Changed from 'd' to 'i' as per schema (int(20))
            $bindParams[] = $_POST['price_for_kilometer'];
        }
    }

    if (!empty($updateFields)) {
        $query = "UPDATE seller_details SET " . implode(', ', $updateFields) . " WHERE ID = ?";
        $bindTypes .= 'i'; // Add type for seller_id
        $bindParams[] = $seller_id; // Add seller_id to params

        $stmt = $conn->prepare($query);
        if ($stmt === false) {
            ob_clean(); // Discard any buffered output before sending JSON
            echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $conn->error . ' Query: ' . $query]);
            $conn->close();
            ob_end_flush(); // Flush the output buffer and send to browser
            exit();
        }

        // Use call_user_func_array to bind parameters, ensuring they are passed by reference.
        // This is a common fix for "No data supplied for parameters" error with bind_param.
        $refs = [];
        foreach ($bindParams as $key => $value) {
            $refs[$key] = &$bindParams[$key];
        }
        call_user_func_array([$stmt, 'bind_param'], array_merge([$bindTypes], $refs));

        if ($stmt->execute()) {
            ob_clean(); // Discard any buffered output before sending JSON
            echo json_encode(['success' => true, 'message' => 'Seller data updated successfully.']);
        } else {
            ob_clean(); // Discard any buffered output before sending JSON
            echo json_encode(['success' => false, 'message' => 'Error updating seller data: ' . $stmt->error . ' Query: ' . $query . ' Bind Types: ' . $bindTypes . ' Bind Params: ' . json_encode($bindParams)]);
        }
        $stmt->close();
    } else {
        ob_clean(); // Discard any buffered output before sending JSON
        echo json_encode(['success' => false, 'message' => 'No data provided for update.']);
    }
} else {
    ob_clean(); // Discard any buffered output before sending JSON
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
$conn->close();
ob_end_flush(); // Flush the output buffer and send to browser
?>