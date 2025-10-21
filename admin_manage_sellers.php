<?php
// This file lets the admin manage seller information.

// Start a new session or resume the existing one.
session_start();

// If the admin is not logged in, send them to the login page.
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$message = "";

// Show all errors for easy debugging.
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection details.
$databaseServername = "localhost";
$databaseUsername = "root";
$databasePassword = "Naveendra1";
$databaseName = "lankatravel";

// Try to connect to the database.
$databaseConnection = new mysqli($databaseServername, $databaseUsername, $databasePassword, $databaseName);

// Check if the connection worked.
if ($databaseConnection->connect_error) {
    die("Database connection failed: " . $databaseConnection->connect_error);
}

// This function handles uploading images.
function handleImageUpload($file_input_name, $current_image_string, $upload_dir, $allowed_types, $max_size) {
    $uploaded_filenames = [];
    if (isset($_FILES[$file_input_name]) && is_array($_FILES[$file_input_name]['name'])) {
        foreach ($_FILES[$file_input_name]['name'] as $key => $name) {
            if ($_FILES[$file_input_name]['error'][$key] === UPLOAD_ERR_OK) {
                $file_tmp_name = $_FILES[$file_input_name]['tmp_name'][$key];
                $file_size = $_FILES[$file_input_name]['size'][$key];
                $file_type = strtolower(pathinfo($name, PATHINFO_EXTENSION));

                if (in_array($file_type, $allowed_types) && $file_size <= $max_size) {
                    $new_file_name = uniqid() . '_' . $file_input_name . '_' . $key . '.' . $file_type;
                    $destination = $upload_dir . $new_file_name;

                    if (move_uploaded_file($file_tmp_name, $destination)) {
                        $uploaded_filenames[] = $destination;
                    } else {
                        // Handle move error.
                    }
                } else {
                    // Handle validation error.
                }
            }
        }
    }

    $final_image_string = $current_image_string;
    if (!empty($uploaded_filenames)) {
        if (!empty($final_image_string)) {
            $final_image_string .= ',' . implode(',', $uploaded_filenames);
        } else {
            $final_image_string = implode(',', $uploaded_filenames);
        }
    }
    return $final_image_string;
}

// Handle POST requests for adding or editing sellers.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        error_log("POST action received: " . $_POST['action']); // Diagnostic log
        if ($_POST['action'] === 'add') {
            // Add Seller Logic.
            $username = $_POST['username'];
            $email = $_POST['email'];
            $contact_no = $_POST['contact_no'];
            $businessType = $_POST['businessType'];
            $businessName = $_POST['businessName'];
            // Hash the password.
            if (function_exists('password_hash')) {
                $password = password_hash($_POST['pass'], PASSWORD_DEFAULT);
            } else {
                $password = md5($_POST['pass']);
                $message .= "<div class='alert alert-warning'>Warning: Using MD5 for password hashing due to old PHP version. Please upgrade PHP to 5.5.0 or higher for better security.</div>";
            }

            $hotel_location = isset($_POST['hotel_location']) ? $_POST['hotel_location'] : '';
            $numRooms = isset($_POST['numRooms']) ? $_POST['numRooms'] : 0;
            $pricePerNight = isset($_POST['pricePerNight']) ? $_POST['pricePerNight'] : 0.00;

            $restaurant_location = isset($_POST['restaurant_location']) ? $_POST['restaurant_location'] : '';
            $pricePerPax = isset($_POST['pricePerPax']) ? $_POST['pricePerPax'] : 0.00;
            $dishes = isset($_POST['dish']) ? implode(',', array_map('htmlspecialchars', $_POST['dish'])) : '';
            $dish_prices = isset($_POST['price']) ? implode(',', array_map('htmlspecialchars', $_POST['price'])) : '';

            $vehicle_location = isset($_POST['vehicle_location']) ? $_POST['vehicle_location'] : '';
            $vehicle_type = isset($_POST['vehicle_type']) ? $_POST['vehicle_type'] : '';
            $priceForKilometer = isset($_POST['priceForKilometer']) ? $_POST['priceForKilometer'] : 0.00;

            $upload_dir = 'uploads/';
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
            $max_size = 5 * 1024 * 1024; // 5 MB.

            $hotel_image_final = handleImageUpload('hotelImage', '', $upload_dir, $allowed_types, $max_size);
            $restaurant_image_final = handleImageUpload('restaurantImage', '', $upload_dir, $allowed_types, $max_size);
            $vehicle_image_final = handleImageUpload('vehicleImage', '', $upload_dir, $allowed_types, $max_size);


            $stmt = $databaseConnection->prepare("INSERT INTO seller_details (username, email) VALUES (?, ?)");
            if (!$stmt) {
                error_log("Prepare failed for INSERT: " . $databaseConnection->error);
                echo "MySQL Error (INSERT): " . $databaseConnection->error; // Diagnostic output
            }
            $stmt->bind_param("ss", $username, $email);

            if ($stmt->execute()) {
                $message = "<div class='alert alert-success'>Seller added successfully!</div>";
            } else {
                $message = "<div class='alert alert-danger'>Error adding seller: " . $stmt->error . "</div>";
            }
            $stmt->close();

        } elseif ($_POST['action'] === 'edit') {
            error_log("Processing EDIT action for seller ID: " . $_POST['seller_id']); // Diagnostic log
            // Edit Seller Logic.
            $seller_id = $_POST['seller_id'];
            $username = $_POST['username'];
            $email = $_POST['email'];
            $contact_no = $_POST['contact_no'];
            $businessType = $_POST['businessType'];
            $businessName = $_POST['businessName'];

            // Fetch current password to retain if not updated.
            $current_password_hash = '';
            $stmt_fetch_pass = $databaseConnection->prepare("SELECT password FROM seller_details WHERE id = ?");
            $stmt_fetch_pass->bind_param("i", $seller_id);
            $stmt_fetch_pass->execute();
            $stmt_fetch_pass->bind_result($current_password_hash);
            $stmt_fetch_pass->fetch();
            $stmt_fetch_pass->close();

            $password = $current_password_hash; // Default to current password.
            if (!empty($_POST['pass'])) { // If a new password is provided.
                if (function_exists('password_hash')) {
                    $password = password_hash($_POST['pass'], PASSWORD_DEFAULT);
                } else {
                    $password = md5($_POST['pass']);
                    $message .= "<div class='alert alert-warning'>Warning: Using MD5 for password hashing due to old PHP version. Please upgrade PHP to 5.5.0 or higher for better security.</div>";
                }
            }

            $hotel_location = isset($_POST['hotel_location']) ? $_POST['hotel_location'] : '';
            $numRooms = isset($_POST['numRooms']) ? $_POST['numRooms'] : 0;
            $pricePerNight = isset($_POST['pricePerNight']) ? $_POST['pricePerNight'] : 0.00;

            $restaurant_location = isset($_POST['restaurant_location']) ? $_POST['restaurant_location'] : '';
            $pricePerPax = isset($_POST['pricePerPax']) ? $_POST['pricePerPax'] : 0.00;
            $dishes = isset($_POST['dish']) ? implode(',', array_map('htmlspecialchars', $_POST['dish'])) : '';
            $dish_prices = isset($_POST['price']) ? implode(',', array_map('htmlspecialchars', $_POST['price'])) : '';

            $vehicle_location = isset($_POST['vehicle_location']) ? $_POST['vehicle_location'] : '';
            $vehicle_type = isset($_POST['vehicle_type']) ? $_POST['vehicle_type'] : '';
            $priceForKilometer = isset($_POST['priceForKilometer']) ? $_POST['priceForKilometer'] : 0.00;

            // Fetch current image filenames from the database.
            $current_images = ['hotel_image' => '', 'restaurant_image' => '', 'vehicle_image' => ''];
            $stmt_fetch_images = $databaseConnection->prepare("SELECT hotel_image, restaurant_image, vehicle_image FROM seller_details WHERE id = ?");
            $stmt_fetch_images->bind_param("i", $seller_id);
            $stmt_fetch_images->execute();
            $stmt_fetch_images->bind_result($current_images['hotel_image'], $current_images['restaurant_image'], $current_images['vehicle_image']);
            $stmt_fetch_images->fetch();
            $stmt_fetch_images->close();

            $upload_dir = 'uploads/';
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
            $max_size = 5 * 1024 * 1024; // 5 MB.

            $hotel_image_final = handleImageUpload('hotel_image', $current_images['hotel_image'], $upload_dir, $allowed_types, $max_size);
            $restaurant_image_final = handleImageUpload('restaurant_image', $current_images['restaurant_image'], $upload_dir, $allowed_types, $max_size);
            $vehicle_image_final = handleImageUpload('vehicle_image', $current_images['vehicle_image'], $upload_dir, $allowed_types, $max_size);

            $stmt = $databaseConnection->prepare("UPDATE seller_details SET username=?, email=?, contact_no=?, businessType=?, businessName=?, password=?, hotel_location=?, restaurant_location=?, vehicle_location=?, vehicle_type=?, hotel_image=?, restaurant_image=?, vehicle_image=?, numRooms=?, pricePerNight=?, Dish=?, Price=?, price_for_kilometer=? WHERE id=?");
            if (!$stmt) {
                error_log("Prepare failed for UPDATE: " . $databaseConnection->error);
                echo "MySQL Error (UPDATE): " . $databaseConnection->error; // Diagnostic output
            }
            $stmt->bind_param("sssssssssssssisdsdi", $username, $email, $contact_no, $businessType, $businessName, $password, $hotel_location, $restaurant_location, $vehicle_location, $vehicle_type, $hotel_image_final, $restaurant_image_final, $vehicle_image_final, $numRooms, $pricePerNight, $dishes, $dish_prices, $priceForKilometer, $seller_id);

            if ($stmt->execute()) {
                $message = "<div class='alert alert-success'>Seller updated successfully!</div>";
            } else {
                $message = "<div class='alert alert-danger'>Error updating seller: " . $stmt->error . "</div>";
            }
            $stmt->close();
        } elseif ($_POST['action'] === 'delete_image') {
            error_log("Processing DELETE_IMAGE action for seller ID: " . $_POST['seller_id'] . " image field: " . $_POST['image_field']); // Diagnostic log
            header('Content-Type: application/json');
            $seller_id = $_POST['seller_id'];
            $image_field = $_POST['image_field'];
            $image_filename_to_delete = $_POST['image_filename'];

            // Re-establish connection if it was closed.
            if ($databaseConnection->connect_error) {
                $databaseConnection = new mysqli($databaseServername, $databaseUsername, $databasePassword, $databaseName);
                if ($databaseConnection->connect_error) {
                    echo json_encode(['success' => false, 'message' => 'Database reconnection failed.']);
                    exit();
                }
            }

            // Fetch current image string.
            $stmt_fetch_current_image = $databaseConnection->prepare("SELECT " . $image_field . " FROM seller_details WHERE id = ?");
            $stmt_fetch_current_image->bind_param("i", $seller_id);
            $stmt_fetch_current_image->execute();
            $stmt_fetch_current_image->bind_result($current_image_string);
            $stmt_fetch_current_image->fetch();
            $stmt_fetch_current_image->close();

            if ($current_image_string !== null) {
                $images_array = array_map('trim', explode(',', $current_image_string));
                $updated_images_array = [];
                $file_deleted_from_fs = false;

                foreach ($images_array as $image) {
                    if ($image === $image_filename_to_delete) {
                        // Attempt to delete the physical file.
                        if (file_exists($image)) {
                            if (unlink($image)) {
                                $file_deleted_from_fs = true;
                            } else {
                                // Log error: could not delete physical file.
                            }
                        } else {
                            // File not found on disk, still remove from DB string.
                            $file_deleted_from_fs = true;
                        }
                    } else {
                        $updated_images_array[] = $image;
                    }
                }

                $new_image_string = implode(',', $updated_images_array);

                // Update database.
                $query_update_image = "UPDATE seller_details SET " . $image_field . " = ? WHERE id = ?";
                $stmt_update_image = $databaseConnection->prepare($query_update_image);
                $stmt_update_image->bind_param("si", $new_image_string, $seller_id);

                if ($stmt_update_image->execute()) {
                    echo json_encode(['success' => true, 'message' => 'Image deleted successfully.']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Database update failed: ' . $stmt_update_image->error]);
                }
                $stmt_update_image->close();
            } else {
                echo json_encode(['success' => false, 'message' => 'Seller or image field not found.']);
            }
            exit();
        }
    }
}

// Handle DELETE request.
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $stmt = $databaseConnection->prepare("DELETE FROM seller_details WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        $message = "<div class='alert alert-success'>Seller deleted successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error deleting seller: " . $stmt->error . "</div>";
    }
    $stmt->close();
}

// Re-establish connection for fetching data if it was closed.
if ($databaseConnection->connect_error) {
    $databaseConnection = new mysqli($databaseServername, $databaseUsername, $databasePassword, $databaseName);
    if ($databaseConnection->connect_error) {
        die("Database reconnection failed: " . $databaseConnection->connect_error);
    }
}

$sellers = []; // This will hold all the sellers' information.

// Fetch all sellers.
$sql = "SELECT id, username, email, contact_no, businessType, businessName, password, hotel_location, restaurant_location, vehicle_location, vehicle_type, hotel_image, restaurant_image, vehicle_image, numRooms, pricePerNight, Dish, Price, price_for_kilometer FROM seller_details";
$where_clauses = [];
$bind_params = [];
$bind_types = "";

if (isset($_GET['filter_businessType']) && $_GET['filter_businessType'] !== '') {
    $businessTypeFilter = $_GET['filter_businessType'];
    if ($businessTypeFilter === 'All') {
        // No specific filter for 'All'.
    } else {
        $where_clauses[] = "businessType = ?";
        $bind_params[] = $businessTypeFilter;
        $bind_types .= "s";
    }
}

if (isset($_GET['filter_location']) && $_GET['filter_location'] !== '') {
    $locationFilter = '%' . $_GET['filter_location'] . '%';
    $where_clauses[] = "(hotel_location LIKE ? OR restaurant_location LIKE ? OR vehicle_location LIKE ?)";
    $bind_params[] = $locationFilter;
    $bind_params[] = $locationFilter;
    $bind_params[] = $locationFilter;
    $bind_types .= "sss";
}

if (!empty($where_clauses)) {
    $sql .= " WHERE " . implode(" AND ", $where_clauses);
}

$stmt = $databaseConnection->prepare($sql);

if (!empty($bind_params)) {
    $refs = [];
    foreach ($bind_params as $key => $value) {
        $refs[$key] = &$bind_params[$key];
    }
    array_unshift($refs, $bind_types);
    call_user_func_array([$stmt, 'bind_param'], $refs);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $sellers[] = $row;
    }
    $result->free();
} else {
    $message = "<div class='alert alert-danger'>Error fetching sellers: " . $stmt->error . "</div>";
}
$stmt->close();
$databaseConnection->close();
?>
 
<!DOCTYPE html>
<html lang="en">
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Sellers - Admin Panel</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <style>
        /* Basic colors and sizes for our website. */
        :root {
            --primary-color: #007bff;
            --secondary-color: #6c757d;
            --accent-color: #dc3545;
            --success-color: #28a745;
            --background-color: #f8f9fa;
            --border-radius: 8px;
            --box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
        }
 
        /* Styles for the whole page. */
        body {
            font-family: sans-serif;
            background-color: var(--background-color);
            margin: 0;
            padding: 15px;
            min-height: 100vh;
            color: #333333;
            line-height: 1.5;
        }
 
        /* Main box that holds the sign-up form. */
        .page-container {
            max-width: 600px;
            margin: 20px auto;
        }
 
        /* Title of the sign-up page. */
        h2 {
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 20px;
            font-size: 2em;
            font-weight: bold;
        }
 
        /* The box that contains all the form inputs. */
        .form-container {
            background: white;
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }
 
        /* Each group of label and input. */
        .form-group {
            margin-bottom: 15px;
        }
 
        /* Labels for the input fields. */
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555555;
            font-size: 0.9em;
        }
 
        /* Styles for text, email, password, number inputs and select dropdowns. */
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #cccccc;
            border-radius: var(--border-radius);
            font-size: 1em;
            transition: border-color 0.2s ease;
            background: white;
            color: #333333;
            font-family: sans-serif;
        }
 
        /* Styles for file upload inputs. */
        input[type="file"] {
            width: 100%;
            padding: 8px;
            background: #f0f0f0;
            border: 1px dashed #aaaaaa;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-size: 0.9em;
        }
 
        /* What happens when you put your mouse over a file input. */
        input[type="file"]:hover {
            border-color: var(--primary-color);
            background: #e9ecef;
        }
 
        /* What happens when you click or type in an input/select. */
        input:focus,
        select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0px 0px 0px 3px rgba(0, 123, 255, 0.25);
        }
 
        /* Sections for different business types (hotel, restaurant, vehicle). */
        .business-section {
            border: 1px solid #dddddd;
            padding: 15px;
            margin: 15px 0;
            border-radius: var(--border-radius);
            background: #fefefe;
            box-shadow: 0px 1px 3px rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
            display: none;
        }
 
        /* What happens when you put your mouse over a business section. */
        .business-section:hover {
            transform: translateY(-3px);
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.1);
        }
 
        /* Titles inside business sections. */
        .business-section h3 {
            color: var(--primary-color);
            font-size: 1.2em;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 1px solid #eeeeee;
        }
 
        /* Error messages. */
        .error {
            color: var(--accent-color);
            background: #ffe0e0;
            padding: 10px;
            border-radius: var(--border-radius);
            margin-bottom: 15px;
            border-left: 4px solid var(--accent-color);
            font-size: 0.9em;
        }
 
        /* Buttons on the form. */
        button {
            background-color: var(--primary-color);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-size: 1em;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.2s ease;
            width: 100%;
            margin-top: 20px;
        }
 
        /* What happens when you put your mouse over a button. */
        button:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.15);
        }
 
        /* Container for dishes (restaurant section). */
        #dishesContainer {
            background: #f0f8ff;
            padding: 15px;
            border-radius: var(--border-radius);
            margin-top: 15px;
        }
 
        /* Title for menu items. */
        #dishesContainer h4 {
            color: var(--primary-color);
            margin-top: 0;
            font-size: 1em;
            margin-bottom: 10px;
        }
 
        /* Each dish entry (name and price). */
        .dish-entry {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
            align-items: center;
            background: white;
            padding: 10px;
            border-radius: var(--border-radius);
            box-shadow: 0px 1px 3px rgba(0, 0, 0, 0.05);
        }
 
        /* Remove dish button. */
        .dish-entry button {
            background: var(--accent-color);
            padding: 6px 10px;
            width: auto;
            margin-top: 0;
            font-size: 0.8em;
        }
 
        /* Add dish button. */
        #dishesContainer button[type="button"] {
            background: var(--success-color);
            width: auto;
            padding: 8px 15px;
            margin-bottom: 10px;
        }
 
        /* Animation for sections appearing. */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
 
        /* Apply fade-in animation when a business section is shown. */
        .business-section.show {
            animation: fadeIn 0.4s ease forwards;
        }
 
        /* Responsive adjustments for smaller screens (like phones and tablets). */
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }
            .form-container {
                padding: 15px;
            }
            h2 {
                font-size: 1.8em;
            }
            .dish-entry {
                flex-direction: column;
                gap: 8px;
            }
            .dish-entry input {
                width: 100%;
            }
            button {
                padding: 8px 12px;
            }
        }
 
        /* Custom styling for select dropdowns to remove default arrow and add our own. */
        select {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23555' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 12px;
            padding-right: 30px;
        }
 
        /* Admin-specific styles. */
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
            box-shadow: 2px 0 5px rgba(0,0,0,.1);
        }
        .sidebar h3 {
            margin-bottom: 30px;
            text-align: center;
            color: #ffffff;
            font-size: 1.8em;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        .sidebar ul li {
            margin-bottom: 10px;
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
            background-color: #f8f9fa;
        }
        .navbar {
            background-color: #ffffff;
            padding: 15px 20px;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,.05);
        }
        .navbar h2 {
            margin: 0;
            color: #343a40;
            font-size: 1.5em;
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
        .container-fluid {
            padding: 0;
        }
        .card {
            border: none;
            border-radius: 0.5rem;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,.05);
        }
        .card-header {
            background-color: var(--primary-color);
            color: white;
            font-weight: bold;
            border-bottom: none;
            border-top-left-radius: 0.5rem;
            border-top-right-radius: 0.5rem;
        }
        .seller-card-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 25px;
            margin-top: 30px;
            padding: 15px;
        }
        .seller-card {
            background: #ffffff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,.1);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }
        .seller-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 16px rgba(0,0,0,.15);
        }
        .seller-card h5 {
            margin-top: 0;
            margin-bottom: 15px;
            color: var(--primary-color);
            font-size: 1.2em;
            border-bottom: 1px solid #e9ecef;
            padding-bottom: 10px;
        }
        .seller-card p {
            margin-bottom: 6px;
            font-size: 0.9em;
            line-height: 1.4;
        }
        .seller-card p strong {
            color: #495057;
            min-width: 120px;
            display: inline-block;
        }
        .seller-card .card-images {
            display: flex;
            gap: 8px;
            margin-top: 15px;
            flex-wrap: wrap;
            border-top: 1px solid #e9ecef;
            padding-top: 15px;
        }
        .seller-card .card-images img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #ced4da;
            box-shadow: 0 2px 4px rgba(0,0,0,.08);
        }
        .seller-card .card-actions {
            margin-top: 20px;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        .seller-card .btn {
            font-size: 0.85em;
            padding: 0.5rem 1rem;
            border-radius: 0.3rem;
        }
        .modal-header {
            background-color: var(--primary-color);
            color: white;
            border-bottom: none;
        }
        .modal-title {
            color: white;
        }
        .modal-content {
            border-radius: 0.5rem;
            box-shadow: 0 1rem 3rem rgba(0,0,0,.175);
        }
        .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }
        .modal {
            z-index: 1050 !important;
        }
        .modal-backdrop {
            z-index: 1040 !important;
        }
        .image-container {
            position: relative;
            display: inline-block;
            margin-right: 5px;
            margin-bottom: 5px;
        }
        .image-container .delete-image-btn {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: var(--accent-color);
            color: white;
            border: none;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.7em;
            line-height: 1;
            text-align: center;
            cursor: pointer;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 4px rgba(0,0,0,.2);
            transition: background-color 0.2s ease;
        }
        .image-container .delete-image-btn:hover {
            background-color: #c82333;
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
                <h2>Manage Sellers</h2>
                <a href="admin_logout.php" class="logout-btn">Logout</a>
            </div>
            <div class="container-fluid">
                <?php echo $message; ?>
 
                <!-- Add New Seller Form -->
                <div class="card mb-4">
                    <div class="card-header">Add New Seller</div>
                    <div class="card-body">
                        <?php
                        if(isset($_SESSION['error'])) {
                            echo '<div class="error">'.$_SESSION['error'].'</div>';
                            unset($_SESSION['error']);
                        }
                        ?>
                        <h2>Add New Seller</h2>
                        <form id="sellerForm" action="admin_manage_sellers.php" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
                            <input type="hidden" name="action" value="add">
                            <div class="form-group">
                                <label for="businessType">What kind of business do you have?</label>
                                <select id="businessType" name="businessType" onchange="showRelevantFields()">
                                    <option value="">Choose your business type</option>
                                    <option value="hotel">Hotel</option>
                                    <option value="restaurant">Restaurant</option>
                                    <option value="vehicle">Vehicle Service</option>
                                    <option value="All">All Services (Hotel, Restaurant, Vehicle)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="businessName">Your Business Name:</label>
                                <input type="text" id="businessName" name="businessName" required>
                            </div>
                            <div class="form-group">
                                <label for="uname">Your Username:</label>
                                <input type="text" id="uname" name="username" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Your Email:</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="contactNo">Your Phone Number:</label>
                                <input type="text" id="contactNo" name="contact_no" required>
                            </div>
                            <div class="form-group">
                                <label for="pass">Choose a Password:</label>
                                <input type="password" id="pass" name="pass" required>
                            </div>
                            <div id="hotelSection" class="business-section">
                                <h3>Tell us about your Hotel</h3>
                                <div class="form-group">
                                    <label for="numRooms">How many rooms do you have?</label>
                                    <input type="number" id="numRooms" name="numRooms" min="1">
                                </div>
                                <div class="form-group">
                                    <label for="pricePerNight">Price per night (in $):</label>
                                    <input type="number" id="pricePerNight" name="pricePerNight" step="0.01" min="0">
                                </div>
                                <div class="form-group">
                                    <label for="hotelLocation">Where is your hotel located?</label>
                                    <input type="text" id="hotelLocation" name="hotel_location">
                                </div>
                                <div class="form-group">
                                    <label for="hotelImage">Upload pictures of your hotel (4-10 pictures):</label>
                                    <input type="file" id="hotelImage" name="hotelImage[]" accept="image/*" multiple>
                                </div>
                            </div>
                            <div id="restaurantSection" class="business-section">
                                <h3>Tell us about your Restaurant</h3>
                                <div class="form-group">
                                    <label for="pricePerPax">Average price per person (in $):</label>
                                    <input type="number" id="pricePerPax" name="pricePerPax" step="0.01" min="0">
                                </div>
                                <div class="form-group">
                                    <label for="restaurantLocation">Where is your restaurant located?</label>
                                    <input type="text" id="restaurantLocation" name="restaurant_location">
                                </div>
                                <div class="form-group">
                                    <label for="restaurantImage">Upload pictures of your restaurant (4-10 pictures):</label>
                                    <input type="file" id="restaurantImage" name="restaurantImage[]" accept="image/*" multiple>
                                </div>
                                <div id="dishesContainer">
                                    <h4>Your Menu Items</h4>
                                    <button type="button" onclick="addDishEntry()">Add a Dish</button>
                                    <div id="dishEntries"></div>
                                </div>
                            </div>
                            <div id="vehicleSection" class="business-section">
                                <h3>Tell us about your Vehicle Service</h3>
                                <div class="form-group">
                                    <label for="priceForKilometer">Price per kilometer (in $):</label>
                                    <input type="number" id="priceForKilometer" name="priceForKilometer" step="0.01" min="0">
                                </div>
                                <div class="form-group">
                                    <label for="vehicleType">Vehicle Type:</label>
                                    <input type="text" id="vehicleType" name="vehicle_type" placeholder="e.g., Bus, Van, Tuk Tuk">
                                </div>
                                <div class="form-group">
                                    <label for="vehicleLocation">Where do you offer service?</label>
                                    <input type="text" id="vehicleLocation" name="vehicle_location">
                                </div>
                                <div class="form-group">
                                    <label for="vehicleImage">Upload pictures of your vehicles (4-10 pictures):</label>
                                    <input type="file" id="vehicleImage" name="vehicleImage[]" accept="image/*" multiple>
                                </div>
                            </div>
                            <button type="submit">Register My Business!</button>
                        </form>
                    </div>
                </div>
 
                <!-- Filter Sellers Form -->
                <div class="card mb-4">
                    <div class="card-header">Filter Sellers</div>
                    <div class="card-body">
                        <form action="admin_manage_sellers.php" method="GET" class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label for="filter_businessType" class="form-label">Business Type</label>
                                <select id="filter_businessType" name="filter_businessType" class="form-select">
                                    <option value="" <?php echo (!isset($_GET['filter_businessType']) || $_GET['filter_businessType'] === '') ? 'selected' : ''; ?>>All Types</option>
                                    <option value="hotel" <?php echo (isset($_GET['filter_businessType']) && $_GET['filter_businessType'] === 'hotel') ? 'selected' : ''; ?>>Hotel</option>
                                    <option value="restaurant" <?php echo (isset($_GET['filter_businessType']) && $_GET['filter_businessType'] === 'restaurant') ? 'selected' : ''; ?>>Restaurant</option>
                                    <option value="vehicle" <?php echo (isset($_GET['filter_businessType']) && $_GET['filter_businessType'] === 'vehicle') ? 'selected' : ''; ?>>Vehicle Service</option>
                                    <option value="All" <?php echo (isset($_GET['filter_businessType']) && $_GET['filter_businessType'] === 'All') ? 'selected' : ''; ?>>All Services</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="filter_location" class="form-label">Location</label>
                                <input type="text" class="form-control" id="filter_location" name="filter_location" placeholder="Enter location" value="<?php echo isset($_GET['filter_location']) ? htmlspecialchars($_GET['filter_location']) : ''; ?>">
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary w-100">Apply Filter</button>
                            </div>
                        </form>
                    </div>
                </div>
 
                <!-- List Sellers -->
                <div class="card">
                    <div class="card-header">Existing Sellers</div>
                    <div class="card-body">
                        <div class="seller-card-container">
                            <?php if (count($sellers) > 0): ?>
                                <?php foreach ($sellers as $seller): ?>
                                    <div class="seller-card">
                                        <h5>Seller ID: <?php echo htmlspecialchars($seller['id']); ?></h5>
                                        <p><strong>Username:</strong> <?php echo htmlspecialchars($seller['username']); ?></p>
                                        <p><strong>Email:</strong> <?php echo htmlspecialchars($seller['email']); ?></p>
                                        <p><strong>Contact No:</strong> <?php echo htmlspecialchars($seller['contact_no']); ?></p>
                                        <p><strong>Business Type:</strong> <?php echo htmlspecialchars($seller['businessType']); ?></p>
                                        <p><strong>Business Name:</strong> <?php echo htmlspecialchars($seller['businessName']); ?></p>
                                        <?php if ($seller['businessType'] === 'hotel' || $seller['businessType'] === 'All'): ?>
                                            <?php if (!empty($seller['hotel_location'])): ?>
                                                <p><strong>Hotel Location:</strong> <?php echo htmlspecialchars($seller['hotel_location']); ?></p>
                                            <?php endif; ?>
                                            <?php if (isset($seller['numRooms']) && $seller['numRooms'] !== '0'): ?>
                                                <p><strong>Number of Rooms:</strong> <?php echo htmlspecialchars($seller['numRooms']); ?></p>
                                            <?php endif; ?>
                                            <?php if (isset($seller['pricePerNight']) && $seller['pricePerNight'] !== '0.00'): ?>
                                                <p><strong>Price Per Night:</strong> <?php echo htmlspecialchars($seller['pricePerNight']); ?></p>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        <?php if ($seller['businessType'] === 'restaurant' || $seller['businessType'] === 'All'): ?>
                                            <?php if (!empty($seller['restaurant_location'])): ?>
                                                <p><strong>Restaurant Location:</strong> <?php echo htmlspecialchars($seller['restaurant_location']); ?></p>
                                            <?php endif; ?>
                                            <?php if (isset($seller['Dish']) && !empty($seller['Dish'])): ?>
                                                <p><strong>Dish:</strong> <?php echo htmlspecialchars($seller['Dish']); ?></p>
                                            <?php endif; ?>
                                            <?php if (isset($seller['Price']) && $seller['Price'] !== '0.00'): ?>
                                                <p><strong>Price:</strong> <?php echo htmlspecialchars($seller['Price']); ?></p>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        <?php if ($seller['businessType'] === 'vehicle' || $seller['businessType'] === 'All'): ?>
                                            <?php if (!empty($seller['vehicle_location'])): ?>
                                                <p><strong>Vehicle Location:</strong> <?php echo htmlspecialchars($seller['vehicle_location']); ?></p>
                                            <?php endif; ?>
                                            <?php if (isset($seller['vehicle_type']) && !empty($seller['vehicle_type'])): ?>
                                                <p><strong>Vehicle Type:</strong> <?php echo htmlspecialchars($seller['vehicle_type']); ?></p>
                                            <?php endif; ?>
                                            <?php if (isset($seller['price_for_kilometer']) && $seller['price_for_kilometer'] !== '0.00'): ?>
                                                <p><strong>Price Per Kilometer:</strong> <?php echo htmlspecialchars($seller['price_for_kilometer']); ?></p>
                                            <?php endif; ?>
                                        <?php endif; ?>
 
                                        <div class="card-images">
                                            <?php
                                            $image_fields = ['hotel_image', 'restaurant_image', 'vehicle_image'];
                                            $has_images = false;
                                            foreach ($image_fields as $field) {
                                                $raw_image_filenames = isset($seller[$field]) ? $seller[$field] : '';
                                                $individual_images = array_filter(array_map('trim', explode(',', $raw_image_filenames)));
 
                                                foreach ($individual_images as $image_filename) {
                                                    // Remove 'uploads/' prefix if it's already part of the filename
                                                    $clean_image_filename = str_replace('uploads/', '', $image_filename);
                                                    
                                                    $image_display_path = 'uploads/' . $clean_image_filename;
                                                    $image_check_path = dirname(__FILE__) . '/uploads/' . $clean_image_filename;
                                                    
                                                    if (!empty($clean_image_filename) && $clean_image_filename !== '0' && file_exists($image_check_path)) {
                                                        echo '<div class="image-container">';
                                                        echo '<img src="' . htmlspecialchars($image_display_path) . '" alt="' . htmlspecialchars(ucwords(str_replace('_', ' ', str_replace('_image', '', $field)))) . '" title="' . htmlspecialchars(ucwords(str_replace('_', ' ', str_replace('_image', '', $field)))) . '">';
                                                        echo '<button type="button" class="delete-image-btn" data-seller-id="' . htmlspecialchars($seller['id']) . '" data-image-field="' . htmlspecialchars($field) . '" data-image-filename="' . htmlspecialchars($image_display_path) . '">&times;</button>';
                                                        echo '</div>';
                                                        $has_images = true;
                                                    }
                                                }
                                            }
                                            if (!$has_images):
                                            ?>
                                                <span>No Images</span>
                                            <?php endif; ?>
                                        </div>
 
                                        <div class="card-actions">
                                            <button class="btn btn-sm btn-info edit-btn"
                                                    data-id="<?php echo $seller['id']; ?>"
                                                    data-username="<?php echo htmlspecialchars($seller['username']); ?>"
                                                    data-email="<?php echo htmlspecialchars($seller['email']); ?>"
                                                    data-contact_no="<?php echo htmlspecialchars($seller['contact_no']); ?>"
                                                    data-businessType="<?php echo htmlspecialchars($seller['businessType']); ?>"
                                                    data-businessName="<?php echo htmlspecialchars(isset($seller['businessName']) ? $seller['businessName'] : ''); ?>"
                                                    data-hotel_location="<?php echo htmlspecialchars(isset($seller['hotel_location']) ? $seller['hotel_location'] : ''); ?>"
                                                    data-numrooms="<?php echo htmlspecialchars(isset($seller['numRooms']) ? $seller['numRooms'] : ''); ?>"
                                                    data-pricepernight="<?php echo htmlspecialchars(isset($seller['pricePerNight']) ? $seller['pricePerNight'] : ''); ?>"
                                                    data-restaurant_location="<?php echo htmlspecialchars(isset($seller['restaurant_location']) ? $seller['restaurant_location'] : ''); ?>"
                                                    data-priceperpax="<?php echo htmlspecialchars(isset($seller['pricePerPax']) ? $seller['pricePerPax'] : ''); ?>"
                                                    data-dish="<?php echo htmlspecialchars(isset($seller['Dish']) ? $seller['Dish'] : ''); ?>"
                                                    data-price="<?php echo htmlspecialchars(isset($seller['Price']) ? $seller['Price'] : ''); ?>"
                                                    data-vehicle_location="<?php echo htmlspecialchars(isset($seller['vehicle_location']) ? $seller['vehicle_location'] : ''); ?>"
                                                    data-vehicle_type="<?php echo htmlspecialchars(isset($seller['vehicle_type']) ? $seller['vehicle_type'] : ''); ?>"
                                                    data-priceforkilometer="<?php echo htmlspecialchars(isset($seller['price_for_kilometer']) ? $seller['price_for_kilometer'] : ''); ?>">Edit</button>
                                            <a href="admin_manage_sellers.php?delete_id=<?php echo $seller['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this seller?');">Delete</a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p>No sellers found.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
 
                <!-- Edit Seller Modal -->
                <div class="modal" id="editSellerModal" tabindex="-1" aria-labelledby="editSellerModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editSellerModalLabel">Edit Seller</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="admin_manage_sellers.php" method="POST" enctype="multipart/form-data">
                                <div class="modal-body">
                                    <input type="hidden" name="action" value="edit">
                                    <input type="hidden" name="seller_id" id="edit_seller_id">
                                    <div class="form-group">
                                        <label for="edit_username">Username</label>
                                        <input type="text" class="form-control" id="edit_username" name="username" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="edit_email">Email</label>
                                        <input type="email" class="form-control" id="edit_email" name="email" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="edit_contact_no">Contact No</label>
                                        <input type="text" class="form-control" id="edit_contact_no" name="contact_no">
                                    </div>
                                    <div class="form-group">
                                        <label for="edit_pass">New Password (leave blank to keep current)</label>
                                        <input type="password" class="form-control" id="edit_pass" name="pass">
                                    </div>
                                    <div class="form-group">
                                        <label for="edit_businessType">Business Type</label>
                                        <input type="text" class="form-control" id="edit_businessType" name="businessType" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="edit_businessName">Business Name</label>
                                        <input type="text" class="form-control" id="edit_businessName" name="businessName">
                                    </div>
 
                                    <!-- Hotel Fields -->
                                    <div id="edit_hotelSection" class="business-section">
                                        <h5>Hotel Details</h5>
                                        <div class="form-group">
                                            <label for="edit_numRooms">Number of Rooms</label>
                                            <input type="number" class="form-control" id="edit_numRooms" name="numRooms" min="1">
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_pricePerNight">Price per Night ($)</label>
                                            <input type="number" class="form-control" id="edit_pricePerNight" name="pricePerNight" step="0.01" min="0">
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_hotel_location">Hotel Location</label>
                                            <input type="text" class="form-control" id="edit_hotel_location" name="hotel_location">
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_hotel_image">Hotel Images</label>
                                            <input type="file" class="form-control" id="edit_hotel_image" name="hotel_image[]" accept="image/*" multiple>
                                            <small class="form-text text-muted">Current: <span id="current_hotel_image"></span></small>
                                        </div>
                                    </div>
 
                                    <!-- Restaurant Fields -->
                                    <div id="edit_restaurantSection" class="business-section">
                                        <h5>Restaurant Details</h5>
                                        <div class="form-group">
                                            <label for="edit_pricePerPax">Average Price per Person ($)</label>
                                            <input type="number" class="form-control" id="edit_pricePerPax" name="pricePerPax" step="0.01" min="0">
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_restaurant_location">Restaurant Location</label>
                                            <input type="text" class="form-control" id="edit_restaurant_location" name="restaurant_location">
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_restaurant_image">Restaurant Images</label>
                                            <input type="file" class="form-control" id="edit_restaurant_image" name="restaurant_image[]" accept="image/*" multiple>
                                            <small class="form-text text-muted">Current: <span id="current_restaurant_image"></span></small>
                                        </div>
                                        <div id="edit_dishesContainer">
                                            <h6>Menu Items</h6>
                                            <button type="button" class="btn btn-sm btn-success" onclick="addEditDishEntry()">Add Dish</button>
                                            <div id="edit_dishEntries"></div>
                                        </div>
                                    </div>
 
                                    <!-- Vehicle Fields -->
                                    <div id="edit_vehicleSection" class="business-section">
                                        <h5>Vehicle Service Details</h5>
                                        <div class="form-group">
                                            <label for="edit_priceForKilometer">Price per Kilometer ($)</label>
                                            <input type="number" class="form-control" id="edit_priceForKilometer" name="priceForKilometer" step="0.01" min="0">
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_vehicle_type">Vehicle Type</label>
                                            <input type="text" class="form-control" id="edit_vehicle_type" name="vehicle_type" placeholder="e.g., Bus, Van, Tuk Tuk">
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_vehicle_location">Vehicle Location</label>
                                            <input type="text" class="form-control" id="edit_vehicle_location" name="vehicle_location">
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_vehicle_image">Vehicle Images</label>
                                            <input type="file" class="form-control" id="edit_vehicle_image" name="vehicle_image[]" accept="image/*" multiple>
                                            <small class="form-text text-muted">Current: <span id="current_vehicle_image"></span></small>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Save changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        // This function shows or hides parts of the form based on what business type is chosen.
        function showRelevantFields() {
            const businessType = document.getElementById('businessType').value;
            const hotelSection = document.getElementById('hotelSection');
            const restaurantSection = document.getElementById('restaurantSection');
            const vehicleSection = document.getElementById('vehicleSection');
 
            // Hide all sections first, so only the relevant ones will be shown
            hotelSection.style.display = 'none';
            restaurantSection.style.display = 'none';
            vehicleSection.style.display = 'none';
 
            // Show only the sections that match the chosen business type
            if (businessType === 'hotel' || businessType === 'All') {
                hotelSection.style.display = 'block';
            }
            if (businessType === 'restaurant' || businessType === 'All') {
                restaurantSection.style.display = 'block';
            }
            if (businessType === 'vehicle' || businessType === 'All') {
                vehicleSection.style.display = 'block';
            }
        }
 
        // This function adds new input boxes for a dish name and price in the restaurant section.
        function addDishEntry() {
            const containerForDishes = document.getElementById('dishEntries');
            const newDishEntryDiv = document.createElement('div');
            newDishEntryDiv.className = 'dish-entry'; // Give it the 'dish-entry' style
            
            // Add input boxes for dish name, price, and a remove button inside the new div
            newDishEntryDiv.innerHTML = `
                <input type="text" name="dish[]" placeholder="Dish Name">
                <input type="number" name="price[]" placeholder="Price" step="0.01" min="0">
                <button type="button" onclick="removeDishEntry(this)">Remove</button>
            `;
            
            containerForDishes.appendChild(newDishEntryDiv); // Put the new dish entry on the page
        }
 
        // This function removes a dish entry when its "Remove" button is clicked.
        function removeDishEntry(buttonElement) {
            buttonElement.parentElement.remove(); // Remove the whole box that contains the dish name, price, and button
        }
 
        // This function checks if all the form information is correct before sending it to the server.
        function validateForm() {
            const businessType = document.getElementById('businessType').value;
            const emailInput = document.getElementById('email').value;
            const contactNoInput = document.getElementById('contactNo').value;
            const passwordInput = document.getElementById('pass').value;
            let totalImageCount = 0;
 
            // Check if a business type is chosen
            if (!businessType) {
                alert('Please choose your business type from the dropdown list!');
                return false; // Stop the form from submitting
            }
 
            // Check if the email looks like a real email address using a simple pattern
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(emailInput)) {
                alert('Please enter a valid email address (for example: yourname@example.com).');
                return false;
            }
 
            // Check if the phone number looks like a real phone number (simple check for Sri Lankan numbers)
            const phonePattern = /^(?:\+94|0)?[0-9]{9,10}$/; // Allows +94 or 0, followed by 9 or 10 digits
            if (!phonePattern.test(contactNoInput)) {
                alert('Please enter a valid phone number (for example: 0712345678 or +94712345678).');
                return false;
            }
 
            // Check if the password is long enough (at least 8 characters)
            if (passwordInput.length < 8) {
                alert('Your password needs to be at least 8 characters long for security.');
                return false;
            }
 
            // Check specific fields for hotels if "Hotel" or "All" is chosen
            if (businessType === 'hotel' || businessType === 'All') {
                const numRooms = document.getElementById('numRooms').value;
                const pricePerNight = document.getElementById('pricePerNight').value;
                const hotelLocation = document.getElementById('hotelLocation').value;
 
                if (!numRooms || numRooms <= 0) {
                    alert('Please tell us how many rooms your hotel has. It must be a number greater than 0.');
                    return false;
                }
                if (!pricePerNight || pricePerNight <= 0) {
                    alert('Please tell us the price per night for your hotel. It must be a number greater than $0.');
                    return false;
                }
                if (!hotelLocation) {
                    alert('Please tell us where your hotel is located.');
                    return false;
                }
                const hotelImageInput = document.getElementById('hotelImage');
                if (hotelImageInput && hotelImageInput.files.length > 0) {
                    totalImageCount += hotelImageInput.files.length;
                }
            }
 
            // Check specific fields for restaurants if "Restaurant" or "All" is chosen
            if (businessType === 'restaurant' || businessType === 'All') {
                const pricePerPax = document.getElementById('pricePerPax').value;
                const restaurantLocation = document.getElementById('restaurantLocation').value;
                const dishInputs = document.getElementsByName('dish[]'); // Get all dish name inputs
 
                if (!pricePerPax || pricePerPax <= 0) {
                    alert('Please tell us the average price per person for your restaurant. It must be a number greater than $0.');
                    return false;
                }
                if (!restaurantLocation) {
                    alert('Please tell us where your restaurant is located.');
                    return false;
                }
                if (dishInputs.length === 0) {
                    alert('Please add at least one dish to your menu using the "Add a Dish" button.');
                    return false;
                }
                const restaurantImageInput = document.getElementById('restaurantImage');
                if (restaurantImageInput && restaurantImageInput.files.length > 0) {
                    totalImageCount += restaurantImageInput.files.length;
                }
            }
 
            // Check specific fields for vehicle services if "Vehicle Service" or "All" is chosen
            if (businessType === 'vehicle' || businessType === 'All') {
                const pricePerKm = document.getElementById('priceForKilometer').value;
                const vehicleType = document.getElementById('vehicleType').value; // Get the vehicle type
                const vehicleLocation = document.getElementById('vehicleLocation').value;
 
                if (!pricePerKm || pricePerKm <= 0) {
                    alert('Please tell us the price per kilometer for your vehicle service. It must be a number greater than $0.');
                    return false;
                }
                if (!vehicleType) {
                    alert('Please enter a vehicle type.');
                    return false;
                }
                if (!vehicleLocation) {
                    alert('Please tell us where your vehicle service operates.');
                    return false;
                }
                const vehicleImageInput = document.getElementById('vehicleImage');
                if (vehicleImageInput && vehicleImageInput.files.length > 0) {
                    totalImageCount += vehicleImageInput.files.length;
                }
            }
 
            // Final check for total number of uploaded images (must be between 4 and 10)
            if (totalImageCount < 4 || totalImageCount > 10) {
                alert(`You need to upload a total of between 4 and 10 pictures for your business. You currently have ${totalImageCount} pictures.`);
                return false;
            }
 
            return true; // If everything is good, allow the form to be sent!
        }
 
        // This function shows or hides parts of the EDIT form based on what business type is chosen.
        function showEditRelevantFields() {
            const businessType = document.getElementById('edit_businessType').value;
            const hotelSection = document.getElementById('edit_hotelSection');
            const restaurantSection = document.getElementById('edit_restaurantSection');
            const vehicleSection = document.getElementById('edit_vehicleSection');
 
            hotelSection.style.display = 'none';
            restaurantSection.style.display = 'none';
            vehicleSection.style.display = 'none';
 
            if (businessType === 'hotel' || businessType === 'All') {
                hotelSection.style.display = 'block';
            }
            if (businessType === 'restaurant' || businessType === 'All') {
                restaurantSection.style.display = 'block';
            }
            if (businessType === 'vehicle' || businessType === 'All') {
                vehicleSection.style.display = 'block';
            }
        }
 
        // This function adds new input boxes for a dish name and price in the EDIT restaurant section.
        function addEditDishEntry(dishName = '', dishPrice = '') {
            const containerForDishes = document.getElementById('edit_dishEntries');
            const newDishEntryDiv = document.createElement('div');
            newDishEntryDiv.className = 'dish-entry';
            
            newDishEntryDiv.innerHTML = `
                <input type="text" name="dish[]" placeholder="Dish Name" value="${dishName}">
                <input type="number" name="price[]" placeholder="Price" step="0.01" min="0" value="${dishPrice}">
                <button type="button" onclick="removeEditDishEntry(this)">Remove</button>
            `;
            
            containerForDishes.appendChild(newDishEntryDiv);
        }
 
        // This function removes a dish entry from the EDIT section.
        function removeEditDishEntry(buttonElement) {
            buttonElement.parentElement.remove();
        }
 
        document.addEventListener('DOMContentLoaded', function() {
            showRelevantFields(); // Call this to set initial state of form sections
            console.log('DOM Content Loaded');
            var editModalElement = document.getElementById('editSellerModal');
            if (editModalElement) {
                console.log('Edit Modal element found:', editModalElement);
                // Check if bootstrap is defined before initializing Modal
                if (typeof bootstrap === 'undefined' || typeof bootstrap.Modal === 'undefined') {
                    console.error('Bootstrap Modal JavaScript not loaded or not available globally. Attempting manual initialization.');
                    // Fallback: Try to manually initialize if Bootstrap is still not defined
                    // This might not work if the script itself failed to load.
                    // For a more robust solution, consider checking network tab for script loading errors.
                    return;
                }
                var editModal = new bootstrap.Modal(editModalElement); // Initialize Bootstrap Modal
 
                // Use event delegation for edit buttons
                var sellerCardContainer = document.querySelector('.seller-card-container');
                if (sellerCardContainer) {
                    console.log('Seller Card Container found:', sellerCardContainer);
                    sellerCardContainer.addEventListener('click', function(event) {
                        console.log('Click event on seller-card-container. Target:', event.target);
                        if (event.target.classList.contains('edit-btn')) {
                            console.log('Edit button clicked');
                            var button = event.target; // The clicked edit button
                            var id = button.getAttribute('data-id');
                            var username = button.getAttribute('data-username');
                            var email = button.getAttribute('data-email');
                            var contact_no = button.getAttribute('data-contact_no');
                            var businessType = button.getAttribute('data-businessType');
                            var businessName = button.getAttribute('data-businessName');
                            var hotel_location = button.getAttribute('data-hotel_location');
                            var numRooms = button.getAttribute('data-numrooms');
                            var pricePerNight = button.getAttribute('data-pricepernight');
                            var restaurant_location = button.getAttribute('data-restaurant_location');
                            var pricePerPax = button.getAttribute('data-priceperpax');
                            var dish = button.getAttribute('data-dish');
                            var price = button.getAttribute('data-price');
                            var vehicle_location = button.getAttribute('data-vehicle_location');
                            var vehicle_type = button.getAttribute('data-vehicle_type');
                            var priceForKilometer = button.getAttribute('data-priceforkilometer');
                            var hotel_image = button.getAttribute('data-hotel_image');
                            var restaurant_image = button.getAttribute('data-restaurant_image');
                            var vehicle_image = button.getAttribute('data-vehicle_image');
 
                            console.log('Data from button:', {id, username, email, contact_no, businessType, businessName, hotel_location, numRooms, pricePerNight, restaurant_location, pricePerPax, dish, price, vehicle_location, vehicle_type, priceForKilometer, hotel_image, restaurant_image, vehicle_image});
 
                            var modalId = editModalElement.querySelector('#edit_seller_id');
                            var modalUsername = editModalElement.querySelector('#edit_username');
                            var modalEmail = editModalElement.querySelector('#edit_email');
                            var modalContactNo = editModalElement.querySelector('#edit_contact_no');
                                var modalEditPass = editModalElement.querySelector('#edit_pass'); // New password field
                                var modalBusinessType = editModalElement.querySelector('#edit_businessType');
                                var modalBusinessName = editModalElement.querySelector('#edit_businessName');
                                
                                if (modalId) modalId.value = id;
                                if (modalUsername) modalUsername.value = username;
                                if (modalEmail) modalEmail.value = email;
                                if (modalContactNo) modalContactNo.value = contact_no;
                                if (modalEditPass) modalEditPass.value = ''; // Clear password field on modal open
                                if (modalBusinessType) modalBusinessType.value = businessType;
                                if (modalBusinessName) modalBusinessName.value = businessName;
 
                                // Call showEditRelevantFields BEFORE populating specific fields
                                showEditRelevantFields();
 
                                // Populate fields only if the section is visible
                                if (businessType === 'hotel' || businessType === 'All') {
                                    var modalHotelLocation = editModalElement.querySelector('#edit_hotel_location');
                                    var modalNumRooms = editModalElement.querySelector('#edit_numRooms');
                                    var modalPricePerNight = editModalElement.querySelector('#edit_pricePerNight');
                                    if (modalHotelLocation) modalHotelLocation.value = hotel_location;
                                    if (modalNumRooms) modalNumRooms.value = numRooms;
                                    if (modalPricePerNight) modalPricePerNight.value = pricePerNight;
                                }
                                if (businessType === 'restaurant' || businessType === 'All') {
                                    var modalRestaurantLocation = editModalElement.querySelector('#edit_restaurant_location');
                                    var modalPricePerPax = editModalElement.querySelector('#edit_pricePerPax');
                                    if (modalRestaurantLocation) modalRestaurantLocation.value = restaurant_location;
                                    if (modalPricePerPax) modalPricePerPax.value = pricePerPax;
                                }
                                if (businessType === 'vehicle' || businessType === 'All') {
                                    var modalVehicleLocation = editModalElement.querySelector('#edit_vehicle_location');
                                    var modalVehicleType = editModalElement.querySelector('#edit_vehicle_type');
                                    var modalPriceForKilometer = editModalElement.querySelector('#edit_priceForKilometer');
                                    if (modalVehicleLocation) modalVehicleLocation.value = vehicle_location;
                                    if (modalVehicleType) modalVehicleType.value = vehicle_type;
                                    if (modalPriceForKilometer) modalPriceForKilometer.value = priceForKilometer;
                                }
                                
                                // Populate file input fields (they will be empty for security reasons)
                                // Instead, display current filenames in the <small> tags
                                var currentHotelImageSpan = editModalElement.querySelector('#current_hotel_image');
                                var currentRestaurantImageSpan = editModalElement.querySelector('#current_restaurant_image');
                                var currentVehicleImageSpan = editModalElement.querySelector('#current_vehicle_image');
 
                                if (currentHotelImageSpan) currentHotelImageSpan.textContent = hotel_image || 'No current image';
                                if (currentRestaurantImageSpan) currentRestaurantImageSpan.textContent = restaurant_image || 'No current image';
                                if (currentVehicleImageSpan) currentVehicleImageSpan.textContent = vehicle_image || 'No current image';
 
                                // Clear existing dish entries
                                const editDishEntriesContainer = editModalElement.querySelector('#edit_dishEntries');
                                if (editDishEntriesContainer) {
                                    editDishEntriesContainer.innerHTML = '';
                                }
 
                                // Populate dishes if available
                                if (businessType === 'restaurant' || businessType === 'All') {
                                    if (dish && price) {
                                        const dishesArray = dish.split(',');
                                        const pricesArray = price.split(',');
                                        for (let i = 0; i < dishesArray.length; i++) {
                                            addEditDishEntry(dishesArray[i].trim(), pricesArray[i].trim());
                                        }
                                    }
                                }
 
                                console.log('Modal fields populated. Showing modal...');
                                editModal.show(); // Explicitly show the modal
                            }
                        });
 
                        // Event listener for delete image buttons
                        sellerCardContainer.addEventListener('click', function(event) {
                            if (event.target.classList.contains('delete-image-btn')) {
                                if (!confirm('Are you sure you want to delete this image?')) {
                                    return;
                                }
 
                                var button = event.target;
                                var sellerId = button.getAttribute('data-seller-id');
                                var imageField = button.getAttribute('data-image-field');
                                var imageFilename = button.getAttribute('data-image-filename'); // This will be 'uploads/filename.jpg'
 
                                console.log('Deleting image:', { sellerId, imageField, imageFilename });
 
                                // Send AJAX request to delete the image
                                var xhr = new XMLHttpRequest();
                                xhr.open('POST', 'admin_manage_sellers.php', true);
                                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                                xhr.onload = function() {
                                    if (xhr.status >= 200 && xhr.status < 300) {
                                        var response = JSON.parse(xhr.responseText);
                                        if (response.success) {
                                            alert(response.message);
                                            // Remove the image container from the DOM
                                            button.closest('.image-container').remove();
                                            // Optionally, refresh the modal's current image display if it's open
                                            // For simplicity, we'll just remove from DOM and rely on page refresh for full update
                                        } else {
                                            alert('Error deleting image: ' + response.message);
                                        }
                                    } else {
                                        alert('Server error: ' + xhr.status);
                                    }
                                };
                                xhr.onerror = function() {
                                    alert('Network error during image deletion.');
                                };
                                xhr.send('action=delete_image&seller_id=' + encodeURIComponent(sellerId) + '&image_field=' + encodeURIComponent(imageField) + '&image_filename=' + encodeURIComponent(imageFilename));
                            }
                        });
 
                    } else {
                        console.log('Seller Card Container not found!');
                    }
                } else {
                    console.log('Edit Modal element not found!');
                }
            });
    </script>
</body>
</html>