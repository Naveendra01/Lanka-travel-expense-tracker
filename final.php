<?php
// This PHP file handles when a seller tries to sign up.
// It takes their information, saves it to the database, and uploads pictures.

// We start a session to remember messages (like success or error) across pages.
session_start();

// These are the details for connecting to our database.
// IMPORTANT: In a real website, you would hide these details better!
$databaseServername = "localhost"; // This is usually "localhost" if your database is on the same computer.
$databaseUsername = "root"; // Your database username.
$databasePassword = "Naveendra1"; // Your database password.
$databaseName = "lankatravel"; // The name of your database.

// We try to connect to the database.
$databaseConnection = new mysqli($databaseServername, $databaseUsername, $databasePassword, $databaseName);

// We check if the connection worked.
if ($databaseConnection->connect_error) {
    // If it didn't work, we stop the program and show an error message.
    die("Oops! Couldn't connect to the database: " . $databaseConnection->connect_error);
}

// We check if the form was sent to this page (when the user clicks "Register").
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // We get the common information from the form.
    // We use 'isset' to make sure the information exists before trying to use it.
    $businessType = isset($_POST['businessType']) ? $_POST['businessType'] : null;
    $businessName = isset($_POST['businessName']) ? $_POST['businessName'] : null;
    $userName = isset($_POST['uname']) ? $_POST['uname'] : null; // Changed variable name for clarity
    $userEmail = isset($_POST['email']) ? $_POST['email'] : null; // Changed variable name for clarity
    $contactNumber = isset($_POST['contactNo']) ? $_POST['contactNo'] : null; // Changed variable name for clarity
    $userPassword = isset($_POST['pass']) ? $_POST['pass'] : null; // Changed variable name for clarity

    // We prepare spaces for information that depends on the business type.
    $numberOfRooms = $pricePerNight = $hotelLocation = $hotelImagePaths = null; // Changed variable names
    $pricePerPerson = $restaurantLocation = $restaurantImagePaths = null; // Changed variable names
    $pricePerKilometer = $vehicleLocation = $vehicleImagePaths = $vehicleType = null; // Changed variable names
    $dishNames = $dishPrices = null; // Changed variable names

    // If it's a hotel or "All" services, we get hotel-specific info.
    // Initialize all business-specific variables to default values
    $numberOfRooms = 0;
    $pricePerNight = 0.0;
    $hotelLocation = '';
    $hotelImagePaths = '';

    $pricePerPerson = 0.0;
    $restaurantLocation = '';
    $restaurantImagePaths = '';
    $dishNames = '';
    $dishPrices = '';

    $pricePerKilometer = 0.0;
    $vehicleLocation = '';
    $vehicleImagePaths = '';
    $vehicleType = '';

    // If it's a hotel or "All" services, we get hotel-specific info.
    if ($businessType == "hotel" || $businessType == "All") {
        $numberOfRooms = isset($_POST['numRooms']) ? (int)$_POST['numRooms'] : 0;
        $pricePerNight = isset($_POST['pricePerNight']) ? (float)$_POST['pricePerNight'] : 0.0;
        $hotelLocation = isset($_POST['hotelLocation']) ? $_POST['hotelLocation'] : '';
    }
 
    // If it's a restaurant or "All" services, we get restaurant-specific info.
    if ($businessType == "restaurant" || $businessType == "All") {
        $pricePerPerson = isset($_POST['pricePerPax']) ? (float)$_POST['pricePerPax'] : 0.0;
        $restaurantLocation = isset($_POST['restaurantLocation']) ? $_POST['restaurantLocation'] : '';
        $dishNames = isset($_POST['dish']) ? implode(",", $_POST['dish']) : '';
        $dishPrices = isset($_POST['price']) ? implode(",", $_POST['price']) : '';
        $dishNames = isset($_POST['dish']) ? implode(",", $_POST['dish']) : '';
        $dishPrices = isset($_POST['price']) ? implode(",", $_POST['price']) : '';
    }
 
    // If it's a vehicle service or "All" services, we get vehicle-specific info.
    if ($businessType == "vehicle" || $businessType == "All") {
        $pricePerKilometer = isset($_POST['priceForKilometer']) ? (float)$_POST['priceForKilometer'] : 0.0;
        $vehicleType = isset($_POST['vehicleType']) ? $_POST['vehicleType'] : '';
        $vehicleLocation = isset($_POST['vehicleLocation']) ? $_POST['vehicleLocation'] : '';
    } else {
        $vehicleType = ''; // Explicitly set to empty string if not a vehicle business
    }

    // This function helps us upload pictures safely.
    function uploadImage($imageFiles, $businessType) {
        $targetDirectory = "uploads/"; // This is where we will save the pictures.
        // If the 'uploads' folder doesn't exist, we create it.
        if (!file_exists($targetDirectory)) {
            mkdir($targetDirectory, 0777, true); // Create the folder with permissions (0777 means anyone can read/write/execute).
        }
        
        $uploadedFilePaths = []; // This list will hold the names of the uploaded pictures.
        
        // We go through each picture that was uploaded.
        foreach ($imageFiles['name'] as $key => $fileName) {
            // We check if the picture was uploaded without problems.
            if ($imageFiles['error'][$key] == UPLOAD_ERR_OK) {
                $temporaryName = $imageFiles['tmp_name'][$key]; // The temporary name of the picture on the server.
                $fileSize = $imageFiles['size'][$key]; // How big the picture is (in bytes).
                
                $imageFileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION)); // Get the file type (like 'jpg', 'png').
                // We make a new unique name for the picture to avoid conflicts with other pictures.
                $newUniqueFileName = uniqid() . '_' . $businessType . '_' . $key . '.' . $imageFileType;
                $targetFilePath = $targetDirectory . $newUniqueFileName; // The full path where the picture will be saved.
                
                // Basic checks for the picture:
                // 1. Is it actually an image?
                if(!getimagesize($temporaryName)) {
                    throw new Exception("Oops! The file '$fileName' is not a picture. Please upload only image files.");
                }
                // 2. Is it too big? (Max 5MB)
                if ($fileSize > 5000000) { // 5,000,000 bytes = 5 MB
                    throw new Exception("Oops! The picture '$fileName' is too big. It should be less than 5MB.");
                }
                // 3. Is it the right type (JPG, JPEG, PNG)?
                if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
                    throw new Exception("Oops! Only JPG, JPEG, and PNG pictures are allowed for '$fileName'.");
                }
                
                // If all checks pass, we move the picture from its temporary spot to our 'uploads' folder.
                if (move_uploaded_file($temporaryName, $targetFilePath)) {
                    $uploadedFilePaths[] = $targetFilePath; // Add the saved picture's path to our list.
                } else {
                    // If moving the picture failed, we show an error.
                    throw new Exception("Oh no! We couldn't upload the picture '$fileName'. Please try again.");
                }
            }
        }
        
        // We return all the saved picture paths, joined by commas, so they can be stored in the database.
        return implode(",", $uploadedFilePaths);
    }

    try {
        $totalUploadedImagesCount = 0; // We'll count how many pictures are uploaded in total.
        $uploadedImagePathsByType = []; // This will store the paths of all uploaded images, grouped by type.

        // We handle image uploads for each business type.
        if ($businessType == "hotel" || $businessType == "All") {
            // Check if any hotel image was selected for upload.
            if (isset($_FILES["hotelImage"]) && !empty($_FILES["hotelImage"]["name"][0])) {
                $hotelImagePaths = uploadImage($_FILES["hotelImage"], "hotel");
                $totalUploadedImagesCount += count(explode(",", $hotelImagePaths));
                $uploadedImagePathsByType['hotel'] = $hotelImagePaths;
            }
        }

        if ($businessType == "restaurant" || $businessType == "All") {
            // Check if any restaurant image was selected for upload.
            if (isset($_FILES["restaurantImage"]) && !empty($_FILES["restaurantImage"]["name"][0])) {
                $restaurantImagePaths = uploadImage($_FILES["restaurantImage"], "restaurant");
                $totalUploadedImagesCount += count(explode(",", $restaurantImagePaths));
                $uploadedImagePathsByType['restaurant'] = $restaurantImagePaths;
            }
        }

        if ($businessType == "vehicle" || $businessType == "All") {
            // Check if any vehicle image was selected for upload.
            if (isset($_FILES["vehicleImage"]) && !empty($_FILES["vehicleImage"]["name"][0])) {
                $vehicleImagePaths = uploadImage($_FILES["vehicleImage"], "vehicle");
                $totalUploadedImagesCount += count(explode(",", $vehicleImagePaths));
                $uploadedImagePathsByType['vehicle'] = $vehicleImagePaths;
            }
        }

        // We check if the total number of uploaded pictures is between 4 and 10.
        if ($totalUploadedImagesCount < 4 || $totalUploadedImagesCount > 10) {
            throw new Exception("Please upload a total of between 4 and 10 pictures. You uploaded " . $totalUploadedImagesCount . " pictures.");
        }

        // Now we save all the information into our main database table called 'seller_details'.
        $sqlInsert = "INSERT INTO seller_details
                (businessType, businessName, numRooms, pricePerNight, pricePerPax, Dish,
                Price, price_for_kilometer, vehicle_type, username, email,
                contact_no, password, hotel_location, hotel_image, restaurant_location,
                restaurant_image, vehicle_location, vehicle_image)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $statementInsert = $databaseConnection->prepare($sqlInsert); // We prepare our question for the database.

        // We check if preparing the question worked.
        if ($statementInsert === false) {
            die("Error preparing the database question: " . $databaseConnection->error);
        }

        // We tell the database what kind of information each piece is (like text, number, etc.)
        // and link our variables to the question's placeholders.
        // "ssiiisiississssssss" means:
        // s = string (text), i = integer (whole number)
        // So, 2 strings, 2 integers, 1 integer, 1 string, 1 integer, 1 string, 1 string, 2 strings, 1 integer, 1 string, 1 string, 1 string, 1 string, 1 string, 1 string
        $statementInsert->bind_param(
            "ssddsdssdssisssssss", // Updated types: d for double (float), s for string, i for integer
            $businessType,
            $businessName,
            $numberOfRooms,
            $pricePerNight,
            $pricePerPerson,
            $dishNames,
            $dishPrices,
            $pricePerKilometer,
            $vehicleType,
            $userName,
            $userEmail,
            $contactNumber,
            $userPassword,
            $hotelLocation,
            $hotelImagePaths,
            $restaurantLocation,
            $restaurantImagePaths,
            $vehicleLocation,
            $vehicleImagePaths
        );

        // We ask the question to the database and check if it worked.
        if ($statementInsert->execute()) {
            $_SESSION['success'] = "Hooray! Your registration was successful! Welcome to Lanka Travel.";
            header("Location: success.php"); // Go to the success page.
            exit(); // Stop the program here.
        } else {
            $_SESSION['error'] = "Oh no! There was a problem saving your information: " . $statementInsert->error;
            header("Location: final1.php"); // Go back to the signup page with an error.
            exit(); // Stop the program here.
        }

        $statementInsert->close(); // We close our database question.
    } catch (Exception $e) {
        // If any error happened during the process (like image upload issues), we show it.
        $_SESSION['error'] = "Error: " . $e->getMessage();
        header("Location: final1.php"); // Go back to the signup page with the error.
        exit(); // Stop the program here.
    }
}

$databaseConnection->close(); // We close our database connection when we are done.
?>