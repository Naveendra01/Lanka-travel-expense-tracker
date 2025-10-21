<?php
// This PHP file is like a personal page for sellers.
// It shows their personal information, business information, and any pictures they've uploaded.

// We start a session to remember who the seller is when they move between pages.
// This is like giving them a temporary ID card for their visit.
session_start();

// Check if seller_id and email are set in the session. If not, redirect to login page.
if (!isset($_SESSION["seller_id"]) || !isset($_SESSION["email"])) {
    $_SESSION['login_error_message'] = "Seller ID and Email are required to access the dashboard. Please log in.";
    header("Location: seller_login.php");
    exit();
}

// We tell PHP to show us all errors, which is very helpful for beginners to find and fix problems!
error_reporting(E_ALL);
ini_set('display_errors', 1);

// These are the details for connecting to our database.
// IMPORTANT: In a real, secure website, you would hide these details better!
$databaseServername = "localhost"; // This is usually "localhost" if your database is on the same computer.
$databaseUsername = "root"; // Your database username (like a login name).
$databasePassword = "Naveendra1"; // Your database password (like a secret code).
$databaseName = "lankatravel"; // The name of your database where all the information is stored.

// We try to connect to the database using the details we just set.
$databaseConnection = new mysqli($databaseServername, $databaseUsername, $databasePassword, $databaseName);

// We check if the connection to the database worked.
if ($databaseConnection->connect_error) {
    // If it didn't work, we stop the program right here and show a clear error message.
    die("Oops! Couldn't connect to the database: " . $databaseConnection->connect_error);
}

// We try to get the seller's email and ID from the session.
// The session stores information about the user who is currently logged in.
$sellerEmail = $_SESSION["email"];
$sellerId = $_SESSION["seller_id"];
$sellerData = []; // This will hold all the seller's information that we get from the database.

// If we have the seller's email and ID, we get their details from the database.
if ($sellerEmail && $sellerId) {
    // We prepare a question (SQL query) for the database to get all information for this email.
    // The '?' is a placeholder to keep our database safe from bad code.
    $statement = $databaseConnection->prepare("SELECT * FROM seller_details WHERE email = ? AND id = ?");
    $statement->bind_param("si", $sellerEmail, $sellerId); // We tell the database the email is text (string) and ID is integer.
    $statement->execute(); // We ask the question to the database!
    $queryResult = $statement->get_result(); // We get the answer (results) from the database.
    $sellerData = $queryResult->fetch_assoc(); // We put the answer into our $sellerData list.
    $statement->close(); // We close our question, it's good practice to clean up.
}
$databaseConnection->close(); // We close our database connection when we are done.
?>
 
<!DOCTYPE html>
<html lang="en">
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard</title> <!-- A simpler title for the seller's dashboard page -->
    <style>
        /* Basic styles for the whole page */
        body {
            font-family: sans-serif; /* Simple font like Arial or Helvetica */
            background-color: #f0f0f0; /* Light gray background color for the page */
            margin-top: 15px; /* Space around the page from the top */
            margin-right: 15px; /* Space around the page from the right */
            margin-bottom: 15px; /* Space around the page from the bottom */
            margin-left: 15px; /* Space around the page from the left */
            color: #333333; /* Dark gray text color for easy reading */
        }
 
        /* Boxes that hold groups of information (like personal info or business info) */
        .card-container {
            display: grid; /* Arranges items in a grid, like a checkerboard */
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); /* Makes columns adjust to screen size, at least 280px wide */
            gap: 15px; /* Space between the boxes */
            padding: 15px; /* Space inside the container */
        }

        .image-card-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); /* Adjusted minmax for image cards */
            gap: 15px; /* Reduced gap for smaller cards */
            padding: 15px;
            margin-top: 20px; /* Add some top margin for separation */
        }
 
        /* Each individual information box */
        .card {
            background: white; /* White background for each card */
            padding: 15px; /* Space inside the box */
            border-radius: 8px; /* Rounded corners for the card */
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1); /* A soft shadow to make it pop out */
            display: flex; /* Use flexbox for card content */
            flex-direction: column; /* Arrange items vertically */
            justify-content: space-between; /* Space out content */
        }
 
        .image-card { /* Specific styles for image cards */
            background: linear-gradient(145deg, #ffffff, #f0f0f0); /* Subtle gradient for depth */
            padding: 10px; /* Adjusted padding to give more room for image */
            border-radius: 12px; /* More rounded corners */
            box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.18); /* Enhanced shadow for a floating effect */
            display: flex;
            flex-direction: column;
            align-items: center; /* Center items horizontally */
            text-align: center; /* Center text */
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out; /* Smooth hover effect */
        }
 
        .image-card:hover {
            transform: translateY(-8px) scale(1.02); /* Lift and slightly enlarge card on hover */
            box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.25); /* Stronger shadow on hover */
        }
 
        /* Titles inside the information boxes */
        .card h3 {
            margin-top: 0; /* No extra space on top of the title */
            color: #444444; /* Darker gray color for the title */
            border-bottom: 1px solid #eeeeee; /* A thin line below the title */
            padding-bottom: 8px; /* Space between title and line */
            margin-bottom: 15px; /* Space below the title */
        }
 
        .image-card .card-title { /* Style for image titles */
            font-size: 0.95em; /* Slightly adjusted font size */
            font-weight: bold; /* Make title bold */
            color: #333333;
            margin-top: 8px; /* Adjusted margin */
            margin-bottom: 8px; /* Adjusted margin */
        }
 
        /* Each line of information inside a card */
        .card-item {
            margin-bottom: 8px; /* Space below each line */
        }
 
        /* The label for each piece of information (like "Name:") */
        .card-label {
            font-weight: bold; /* Makes the text thick and strong */
            color: #666666; /* Medium gray color */
        }
 
        /* The actual value of the information (like "John Doe") */
        .card-value {
            color: #333333; /* Dark gray text */
            margin-left: 8px; /* A little space from the label */
        }
 
        /* Pictures inside the cards */
        .card img {
            width: 100%; /* Picture fills the whole width of the card */
            height: 120px; /* Reduced height for smaller cards */
            object-fit: cover; /* Cover the area without distorting aspect ratio */
            border-radius: 5px; /* Rounded corners for pictures */
            margin-bottom: 5px; /* Reduced margin */
        }
 
        .image-card img {
            max-width: 100%; /* Ensure image does not exceed its container */
            height: 150px; /* Increased height for images */
            object-fit: cover; /* Cover the area without distorting aspect ratio */
    </style>
    <style>
        /* Styles for forms and hidden elements */
        .hidden {
            display: none;
        }
        .edit-form-group {
            margin-bottom: 10px;
        }
        .edit-form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .edit-form-group input[type="text"],
        .edit-form-group input[type="number"],
        .edit-form-group select {
            width: calc(100% - 20px);
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .form-buttons button {
            margin-right: 10px;
            margin-top: 10px;
        }
    </style>
</head>
 
<body>
    <div style="text-align: center; margin-bottom: 20px;">
        <h1 style="display: inline-block; color: #333333; margin-right: 20px;">Welcome to Your Dashboard!</h1>
        <a href="logout.php" style="background-color: #dc3545; color: white; padding: 8px 15px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none;">Logout</a>
    </div>
    <div id="message-area" style="text-align: center; margin-bottom: 20px; font-weight: bold;">
        <?php
        if (isset($_SESSION['login_error_message'])) {
            echo '<p style="color: red;">' . htmlspecialchars($_SESSION['login_error_message']) . '</p>';
            unset($_SESSION['login_error_message']); // Clear the message after displaying
        }
        ?>
    </div>
 
    <!-- This section shows the seller's personal and business information -->
    <div class="card-container">
        <!-- Personal Information Box -->
        <div class="card">
            <h3>Your Personal Info</h3>
            <div id="personal-info-display">
                <div class="card-item">
                    <span class="card-label">Name:</span>
                    <span class="card-value" id="display-username"><?php echo htmlspecialchars(isset($sellerData['username']) ? $sellerData['username'] : 'Not Available'); ?></span>
                </div>
                <div class="card-item">
                    <span class="card-label">Email:</span>
                    <span class="card-value" id="display-email"><?php echo htmlspecialchars(isset($sellerData['email']) ? $sellerData['email'] : 'Not Available'); ?></span>
                </div>
                <div class="card-item">
                    <span class="card-label">Phone:</span>
                    <span class="card-value" id="display-contact_no"><?php echo htmlspecialchars(isset($sellerData['contact_no']) ? $sellerData['contact_no'] : 'Not Available'); ?></span>
                </div>
                <div class="card-item">
                    <button class="edit-personal-btn" style="background-color: #007bff; color: white; padding: 8px 12px; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px;">Edit Personal Info</button>
                </div>
            </div>
 
            <div id="personal-info-edit-form" class="hidden">
                <form id="personalEditForm">
                    <input type="hidden" name="seller_id" value="<?php echo htmlspecialchars(isset($sellerData['id']) ? $sellerData['id'] : (isset($_SESSION['seller_id']) ? $_SESSION['seller_id'] : '')); ?>">
                    <div class="edit-form-group">
                        <label for="edit-username">Name:</label>
                        <input type="text" id="edit-username" name="name" value="<?php echo htmlspecialchars(isset($sellerData['username']) ? $sellerData['username'] : ''); ?>">
                    </div>
                    <div class="edit-form-group">
                        <label for="edit-email">Email:</label>
                        <input type="text" id="edit-email" name="email" value="<?php echo htmlspecialchars(isset($sellerData['email']) ? $sellerData['email'] : ''); ?>" readonly>
                    </div>
                    <div class="edit-form-group">
                        <label for="edit-contact_no">Phone:</label>
                        <input type="text" id="edit-contact_no" name="phone" value="<?php echo htmlspecialchars(isset($sellerData['contact_no']) ? $sellerData['contact_no'] : ''); ?>">
                    </div>
                    <div class="form-buttons">
                        <button type="submit" style="background-color: #28a745; color: white; padding: 8px 12px; border: none; border-radius: 5px; cursor: pointer;">Save Changes</button>
                        <button type="button" class="cancel-edit-btn" data-form="personal" style="background-color: #6c757d; color: white; padding: 8px 12px; border: none; border-radius: 5px; cursor: pointer;">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
 
        <!-- Business Information Box -->
        <div class="card">
            <h3>Your Business Info</h3>
            <div id="business-info-display">
                <div class="card-item">
                    <span class="card-label">Business Name:</span>
                    <span class="card-value" id="display-businessName"><?php echo htmlspecialchars(isset($sellerData['businessName']) ? $sellerData['businessName'] : 'Not Available'); ?></span>
                </div>
                <div class="card-item">
                    <span class="card-label">Business Type:</span>
                    <span class="card-value" id="display-businessType"><?php echo htmlspecialchars(isset($sellerData['businessType']) ? $sellerData['businessType'] : 'Not Available'); ?></span>
                </div>
                <div class="card-item">
                    <span class="card-label">Location:</span>
                    <span class="card-value" id="display-location">
                        <?php
                        // We show the location based on what kind of business it is.
                        $location = 'Not Available';
                        if (isset($sellerData['hotel_location'])) {
                            $location = $sellerData['hotel_location'];
                        } elseif (isset($sellerData['restaurant_location'])) {
                            $location = $sellerData['restaurant_location'];
                        } elseif (isset($sellerData['vehicle_location'])) {
                            $location = $sellerData['vehicle_location'];
                        }
                        echo htmlspecialchars($location);
                        ?>
                    </span>
                </div>
                <div class="card-item">
                    <button class="edit-business-btn" style="background-color: #007bff; color: white; padding: 8px 12px; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px; margin-right: 10px;">Edit Business Info</button>
                    <button class="delete-account-btn" style="background-color: #dc3545; color: white; padding: 8px 12px; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px;">Delete Account</button>
                </div>
            </div>
 
            <div id="business-info-edit-form" class="hidden">
                <form id="businessEditForm">
                    <input type="hidden" name="seller_id" value="<?php echo htmlspecialchars(isset($sellerData['id']) ? $sellerData['id'] : (isset($_SESSION['seller_id']) ? $_SESSION['seller_id'] : '')); ?>">
                    <input type="hidden" name="email" value="<?php echo htmlspecialchars(isset($sellerData['email']) ? $sellerData['email'] : (isset($_SESSION['email']) ? $_SESSION['email'] : '')); ?>">
                    <div class="edit-form-group">
                        <label for="edit-businessName">Business Name:</label>
                        <input type="text" id="edit-businessName" name="businessName" value="<?php echo htmlspecialchars(isset($sellerData['businessName']) ? $sellerData['businessName'] : ''); ?>">
                    </div>
                    <div class="edit-form-group">
                        <label for="edit-businessType">Business Type:</label>
                        <select id="edit-businessType" name="businessType">
                            <option value="hotel" <?php echo (isset($sellerData['businessType']) && $sellerData['businessType'] === 'hotel') ? 'selected' : ''; ?>>Hotel</option>
                            <option value="restaurant" <?php echo (isset($sellerData['businessType']) && $sellerData['businessType'] === 'restaurant') ? 'selected' : ''; ?>>Restaurant</option>
                            <option value="vehicle" <?php echo (isset($sellerData['businessType']) && $sellerData['businessType'] === 'vehicle') ? 'selected' : ''; ?>>Vehicle</option>
                            <option value="All" <?php echo (isset($sellerData['businessType']) && $sellerData['businessType'] === 'All') ? 'selected' : ''; ?>>All</option>
                        </select>
                    </div>
 
                    <div id="edit-hotel_fields" class="business-type-fields <?php echo (isset($sellerData['businessType']) && ($sellerData['businessType'] === 'hotel' || $sellerData['businessType'] === 'All')) ? '' : 'hidden'; ?>">
                        <h4>Hotel Details</h4>
                        <div class="edit-form-group">
                            <label for="edit-hotel_location">Location:</label>
                            <input type="text" id="edit-hotel_location" name="hotel_location" value="<?php echo htmlspecialchars(isset($sellerData['hotel_location']) ? $sellerData['hotel_location'] : ''); ?>">
                        </div>
                        <div class="edit-form-group">
                            <label for="edit-numRooms">Number of Rooms:</label>
                            <input type="number" id="edit-numRooms" name="numRooms" value="<?php echo htmlspecialchars(isset($sellerData['numRooms']) ? $sellerData['numRooms'] : ''); ?>">
                        </div>
                        <div class="edit-form-group">
                            <label for="edit-pricePerNight">Price Per Night:</label>
                            <input type="number" step="0.01" id="edit-pricePerNight" name="pricePerNight" value="<?php echo htmlspecialchars(isset($sellerData['pricePerNight']) ? $sellerData['pricePerNight'] : ''); ?>">
                        </div>
                    </div>
 
                    <div id="edit-restaurant_fields" class="business-type-fields <?php echo (isset($sellerData['businessType']) && ($sellerData['businessType'] === 'restaurant' || $sellerData['businessType'] === 'All')) ? '' : 'hidden'; ?>">
                        <h4>Restaurant Details</h4>
                        <div class="edit-form-group">
                            <label for="edit-restaurant_location">Location:</label>
                            <input type="text" id="edit-restaurant_location" name="restaurant_location" value="<?php echo htmlspecialchars(isset($sellerData['restaurant_location']) ? $sellerData['restaurant_location'] : ''); ?>">
                        </div>
                        <div class="edit-form-group">
                            <label for="edit-Dish">Dish:</label>
                            <input type="text" id="edit-Dish" name="Dish" value="<?php echo htmlspecialchars(isset($sellerData['Dish']) ? $sellerData['Dish'] : ''); ?>">
                        </div>
                        <div class="edit-form-group">
                            <label for="edit-Price">Price:</label>
                            <input type="number" step="0.01" id="edit-Price" name="Price" value="<?php echo htmlspecialchars(isset($sellerData['Price']) ? $sellerData['Price'] : ''); ?>">
                        </div>
                    </div>
 
                    <div id="edit-vehicle_fields" class="business-type-fields <?php echo (isset($sellerData['businessType']) && ($sellerData['businessType'] === 'vehicle' || $sellerData['businessType'] === 'All')) ? '' : 'hidden'; ?>">
                        <h4>Vehicle Details</h4>
                        <div class="edit-form-group">
                            <label for="edit-vehicle_location">Location:</label>
                            <input type="text" id="edit-vehicle_location" name="vehicle_location" value="<?php echo htmlspecialchars(isset($sellerData['vehicle_location']) ? $sellerData['vehicle_location'] : ''); ?>">
                        </div>
                        <div class="edit-form-group">
                            <label for="edit-vehicle_type">Vehicle Type:</label>
                            <input type="text" id="edit-vehicle_type" name="vehicle_type" value="<?php echo htmlspecialchars(isset($sellerData['vehicle_type']) ? $sellerData['vehicle_type'] : ''); ?>">
                        </div>
                        <div class="edit-form-group">
                            <label for="edit-price_for_kilometer">Price Per Kilometer:</label>
                            <input type="number" step="0.01" id="edit-price_for_kilometer" name="price_for_kilometer" value="<?php echo htmlspecialchars(isset($sellerData['price_for_kilometer']) ? $sellerData['price_for_kilometer'] : ''); ?>">
                        </div>
                    </div>
                    <div class="form-buttons">
                        <button type="submit" style="background-color: #28a745; color: white; padding: 8px 12px; border: none; border-radius: 5px; cursor: pointer;">Save Changes</button>
                        <button type="button" class="cancel-edit-btn" data-form="business" style="background-color: #6c757d; color: white; padding: 8px 12px; border: none; border-radius: 5px; cursor: pointer;">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
 
    </div>
 
    <!-- Section for showing uploaded pictures -->
    <h3 style="text-align: center; color: #333333; margin-top: 30px;">Your Uploaded Pictures</h3>
    <div class="image-card-container">
        <?php
        // Display images directly from PHP for simplicity
        $allImages = [];
        if (isset($sellerData['hotel_image']) && $sellerData['hotel_image']) {
            $allImages = array_merge($allImages, explode(',', $sellerData['hotel_image']));
        }
        if (isset($sellerData['restaurant_image']) && $sellerData['restaurant_image']) {
            $allImages = array_merge($allImages, explode(',', $sellerData['restaurant_image']));
        }
        if (isset($sellerData['vehicle_image']) && $sellerData['vehicle_image']) {
            $allImages = array_merge($allImages, explode(',', $sellerData['vehicle_image']));
        }
 
        $allImages = array_filter(array_map('trim', $allImages)); // Clean up and remove empty entries
 
        if (empty($allImages)) {
            echo '<p style="text-align: center; color: #666666;">No pictures uploaded yet. Please upload some!</p>';
        } else {
            foreach ($allImages as $index => $imagePath) {
                $fileName = basename($imagePath);
                echo '<div class="image-card" data-image-name="' . htmlspecialchars($fileName) . '">';
                echo '<img src="uploads/' . htmlspecialchars($fileName) . '" alt="User Image ' . ($index + 1) . '" class="card-image">';
                echo '<h4 class="card-title">Image ' . ($index + 1) . '</h4>';
                echo '<button type="button" class="delete-image-btn" data-image-name="' . htmlspecialchars($fileName) . '" style="background-color: #dc3545; color: white; padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer; margin-top: 5px;">Delete</button>';
                echo '</div>';
            }
        }
        ?>
    </div>

    <h3 style="text-align: center; color: #333333; margin-top: 30px;">Upload New Images</h3>
    <div style="max-width: 600px; margin: 20px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);">
        <form id="imageUploadForm" action="upload_images.php" method="POST" enctype="multipart/form-data">
            <div style="margin-bottom: 15px;">
                <label for="images" style="display: block; margin-bottom: 8px; font-weight: bold; color: #666666;">Select Images (Min 4, Max 10):</label>
                <input type="file" id="images" name="images[]" multiple accept="image/*" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;">
                <p id="image-count-message" style="color: red; font-size: 0.9em; margin-top: 5px;"></p>
            </div>
            <button type="submit" style="background-color: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; width: 100%;">Upload Images</button>
        </form>
    </div>
 
    <!-- JavaScript to handle form toggling and direct submissions -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const messageArea = document.getElementById('message-area');
            const personalInfoDisplay = document.getElementById('personal-info-display');
            const personalInfoEditForm = document.getElementById('personal-info-edit-form');
            const editPersonalBtn = document.querySelector('.edit-personal-btn');
            const cancelPersonalEditBtn = document.querySelector('.cancel-edit-btn[data-form="personal"]');
            const personalEditFormElement = document.getElementById('personalEditForm');
 
            const businessInfoDisplay = document.getElementById('business-info-display');
            const businessInfoEditForm = document.getElementById('business-info-edit-form');
            const editBusinessBtn = document.querySelector('.edit-business-btn');
            const cancelBusinessEditBtn = document.querySelector('.cancel-edit-btn[data-form="business"]');
            const deleteAccountBtn = document.querySelector('.delete-account-btn');
 
            // Toggle Personal Info Edit Form
            if (editPersonalBtn) {
                editPersonalBtn.addEventListener('click', () => {
                    personalInfoDisplay.classList.add('hidden');
                    personalInfoEditForm.classList.remove('hidden');
                });
            }
 
            if (cancelPersonalEditBtn) {
                cancelPersonalEditBtn.addEventListener('click', () => {
                    personalInfoEditForm.classList.add('hidden');
                    personalInfoDisplay.classList.remove('hidden');
                    messageArea.textContent = ''; // Clear messages on cancel
                });
            }

            // Handle Personal Info Form Submission via AJAX
            if (personalEditFormElement) {
                personalEditFormElement.addEventListener('submit', function(event) {
                    event.preventDefault(); // Prevent default form submission

                    const formData = new FormData(this);
                    // The email is already in the form as a hidden input, but the backend expects 'email' and 'seller_id'
                    // We need to ensure 'seller_id' is sent, and 'email' is correctly mapped to 'email'
                    // The backend update_seller_data.php expects 'name', 'email', 'phone', 'address', 'seller_id'
                    // The current form has 'username' and 'contact_no'. Let's adjust the form fields to match the backend.
                    // For now, I'll map them in JS, but it's better to align form field names with backend expectations.

                    // Let's adjust the form fields in the HTML first to match the backend expectations.
                    // I will make another apply_diff for that.
                    // For now, I'll assume the form fields are 'name', 'email', 'phone', 'address', 'seller_id'

                    fetch('update_seller_data.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            messageArea.style.color = 'green';
                            messageArea.textContent = data.message;
                            // Update displayed personal info
                            document.getElementById('display-username').textContent = formData.get('name');
                            document.getElementById('display-email').textContent = formData.get('email');
                            document.getElementById('display-contact_no').textContent = formData.get('phone');
                            // Assuming address is also displayed, if not, add it.
                            // document.getElementById('display-address').textContent = formData.get('address');

                            personalInfoEditForm.classList.add('hidden');
                            personalInfoDisplay.classList.remove('hidden');
                        } else {
                            messageArea.style.color = 'red';
                            messageArea.textContent = data.message;
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        messageArea.style.color = 'red';
                        messageArea.textContent = 'An error occurred while updating personal info.';
                    });
                });
            }
 
            // Toggle Business Info Edit Form
            if (editBusinessBtn) {
                editBusinessBtn.addEventListener('click', () => {
                    businessInfoDisplay.classList.add('hidden');
                    businessInfoEditForm.classList.remove('hidden');
                    toggleBusinessFields(); // Ensure correct fields are shown based on current business type
                });
            }
 
            if (cancelBusinessEditBtn) {
                cancelBusinessEditBtn.addEventListener('click', () => {
                    businessInfoEditForm.classList.add('hidden');
                    businessInfoDisplay.classList.remove('hidden');
                    messageArea.textContent = ''; // Clear messages on cancel
                });
            }

            // Handle Business Info Form Submission via AJAX
            const businessEditFormElement = document.getElementById('businessEditForm');
            if (businessEditFormElement) {
                businessEditFormElement.addEventListener('submit', function(event) {
                    event.preventDefault(); // Prevent default form submission

                    const formData = new FormData(this);
                    // Add email to formData, as it's used for identification in update_seller_data.php
                    formData.append('email', '<?php echo htmlspecialchars(isset($sellerData['email']) ? $sellerData['email'] : (isset($_SESSION['email']) ? $_SESSION['email'] : '')); ?>');

                    fetch('update_seller_data.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            messageArea.style.color = 'green';
                            messageArea.textContent = data.message;
                            // Update displayed business info
                            document.getElementById('display-businessName').textContent = formData.get('businessName');
                            document.getElementById('display-businessType').textContent = formData.get('businessType');

                            // Update location based on business type
                            let displayLocation = 'Not Available';
                            const businessType = formData.get('businessType');
                            if (businessType === 'hotel' || businessType === 'All') {
                                displayLocation = formData.get('hotel_location');
                            } else if (businessType === 'restaurant') {
                                displayLocation = formData.get('restaurant_location');
                            } else if (businessType === 'vehicle') {
                                displayLocation = formData.get('vehicle_location');
                            }
                            document.getElementById('display-location').textContent = displayLocation;

                            businessInfoEditForm.classList.add('hidden');
                            businessInfoDisplay.classList.remove('hidden');
                        } else {
                            messageArea.style.color = 'red';
                            messageArea.textContent = data.message;
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        messageArea.style.color = 'red';
                        messageArea.textContent = 'An error occurred while updating business info.';
                    });
                });
            }
 
            // Business Type dynamic fields
            const businessTypeSelect = document.getElementById('edit-businessType');
            const hotelFields = document.getElementById('edit-hotel_fields');
            const restaurantFields = document.getElementById('edit-restaurant_fields');
            const vehicleFields = document.getElementById('edit-vehicle_fields');
 
            function toggleBusinessFields() {
                const selectedType = businessTypeSelect.value;
                if (hotelFields) hotelFields.classList.add('hidden');
                if (restaurantFields) restaurantFields.classList.add('hidden');
                if (vehicleFields) vehicleFields.classList.add('hidden');
 
                if (selectedType === 'hotel' || selectedType === 'All') {
                    if (hotelFields) hotelFields.classList.remove('hidden');
                }
                if (selectedType === 'restaurant' || selectedType === 'All') {
                    if (restaurantFields) restaurantFields.classList.remove('hidden');
                }
                if (selectedType === 'vehicle' || selectedType === 'All') {
                    if (vehicleFields) vehicleFields.classList.remove('hidden');
                }
            }
 
            if (businessTypeSelect) {
                businessTypeSelect.addEventListener('change', toggleBusinessFields);
                // Initial call to set correct fields on page load
                toggleBusinessFields();
            }
 
            // Handle Delete Account (direct form submission)
            if (deleteAccountBtn) {
                deleteAccountBtn.addEventListener('click', () => {
                    if (confirm("Are you sure you want to delete your account? This action cannot be undone.")) {
                        // Create a temporary form to submit the deletion request
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = 'delete_seller_account.php';
 
                        const emailInput = document.createElement('input');
                        emailInput.type = 'hidden';
                        emailInput.name = 'email';
                        emailInput.value = '<?php echo htmlspecialchars(isset($sellerData['email']) ? $sellerData['email'] : (isset($_SESSION['email']) ? $_SESSION['email'] : '')); ?>';
                        form.appendChild(emailInput);
 
                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            }

            // Handle Image Deletion via AJAX
            document.querySelectorAll('.delete-image-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const imageFileName = this.dataset.imageName;
                    if (confirm(`Are you sure you want to delete the image "${imageFileName}"?`)) {
                        const formData = new FormData();
                        formData.append('image_name', imageFileName);
 
                        fetch('delete_image.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                messageArea.style.color = 'green';
                                messageArea.textContent = data.message;
                                // Remove the image card from the DOM
                                this.closest('.image-card').remove();
                                // If no images are left, display the "No pictures uploaded yet" message
                                if (document.querySelectorAll('.image-card').length === 0) {
                                    const imageContainer = document.querySelector('.image-card-container');
                                    imageContainer.innerHTML = '<p style="text-align: center; color: #666666;">No pictures uploaded yet. Please upload some!</p>';
                                }
                            } else {
                                messageArea.style.color = 'red';
                                messageArea.textContent = data.message;
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            messageArea.style.color = 'red';
                            messageArea.textContent = 'An error occurred while deleting the image.';
                        });
                    }
                });
            });

            // Client-side validation for image uploads
            const imageUploadForm = document.getElementById('imageUploadForm');
            const imageInput = document.getElementById('images');
            const imageCountMessage = document.getElementById('image-count-message');

            if (imageUploadForm) {
                imageUploadForm.addEventListener('submit', function(event) {
                    const files = imageInput.files;
                    const existingImageCount = document.querySelectorAll('.image-card-container .image-card').length;
                    const newFilesCount = files.length;
                    const totalImageCount = existingImageCount + newFilesCount;

                    if (totalImageCount < 4 || totalImageCount > 10) {
                        event.preventDefault(); // Stop form submission
                        imageCountMessage.textContent = `Please select between 4 and ${10 - existingImageCount} new images. Total images (existing + new) must be between 4 and 10. You currently have ${existingImageCount} images.`;
                    } else {
                        imageCountMessage.textContent = ''; // Clear any previous messages
                    }
                });
            }

            // Handle Image Upload Form Submission via AJAX
            if (imageUploadForm) {
                imageUploadForm.addEventListener('submit', function(event) {
                    event.preventDefault(); // Prevent default form submission

                    const formData = new FormData(this);

                    fetch('upload_images.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            messageArea.style.color = 'green';
                            messageArea.textContent = data.message;
                            // Dynamically add new images to the display
                            const imageContainer = document.querySelector('.image-card-container');
                            if (data.uploaded_images && data.uploaded_images.length > 0) {
                                // Remove "No pictures uploaded yet" message if it exists
                                const noPicturesMessage = imageContainer.querySelector('p');
                                if (noPicturesMessage && noPicturesMessage.textContent.includes('No pictures uploaded yet')) {
                                    noPicturesMessage.remove();
                                }

                                data.uploaded_images.forEach((imageName, index) => {
                                    const newImageCard = document.createElement('div');
                                    newImageCard.classList.add('image-card');
                                    newImageCard.dataset.imageName = imageName;
                                    newImageCard.innerHTML = `
                                        <img src="uploads/${imageName}" alt="User Image" class="card-image">
                                        <h4 class="card-title">Image ${imageContainer.children.length + index + 1}</h4>
                                        <button type="button" class="delete-image-btn" data-image-name="${imageName}" style="background-color: #dc3545; color: white; padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer; margin-top: 5px;">Delete</button>
                                    `;
                                    imageContainer.appendChild(newImageCard);

                                    // Re-attach event listener for the new delete button
                                    newImageCard.querySelector('.delete-image-btn').addEventListener('click', function() {
                                        const imageFileName = this.dataset.imageName;
                                        if (confirm(`Are you sure you want to delete the image "${imageFileName}"?`)) {
                                            const deleteFormData = new FormData();
                                            deleteFormData.append('image_name', imageFileName);

                                            fetch('delete_image.php', {
                                                method: 'POST',
                                                body: deleteFormData
                                            })
                                            .then(response => response.json())
                                            .then(deleteData => {
                                                if (deleteData.success) {
                                                    messageArea.style.color = 'green';
                                                    messageArea.textContent = deleteData.message;
                                                    this.closest('.image-card').remove();
                                                    if (document.querySelectorAll('.image-card').length === 0) {
                                                        imageContainer.innerHTML = '<p style="text-align: center; color: #666666;">No pictures uploaded yet. Please upload some!</p>';
                                                    }
                                                } else {
                                                    messageArea.style.color = 'red';
                                                    messageArea.textContent = deleteData.message;
                                                }
                                            })
                                            .catch(deleteError => {
                                                console.error('Error:', deleteError);
                                                messageArea.style.color = 'red';
                                                messageArea.textContent = 'An error occurred while deleting the image.';
                                            });
                                        }
                                    });
                                });
                            }
                            imageUploadForm.reset(); // Clear the file input
                        } else {
                            messageArea.style.color = 'red';
                            messageArea.textContent = data.message;
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        messageArea.style.color = 'red';
                        messageArea.textContent = 'An error occurred while uploading images.';
                    });
                });
            }
        });
    </script>
 
</body>
 
</html>



