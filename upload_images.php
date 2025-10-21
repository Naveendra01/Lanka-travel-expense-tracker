<?php
session_start();
header('Content-Type: application/json');

// Include database connection
require_once 'db_connect.php';

$response = ['success' => false, 'message' => ''];

// Check if seller_id and email are set in the session
if (!isset($_SESSION["seller_id"]) || !isset($_SESSION["email"])) {
    $response['message'] = "Authentication required. Please log in.";
    echo json_encode($response);
    exit();
}

$sellerId = $_SESSION["seller_id"];
$sellerEmail = $_SESSION["email"];

// Check if files were uploaded
if (!isset($_FILES['images']) || empty($_FILES['images']['name'][0])) {
    $response['message'] = "No images selected for upload.";
    echo json_encode($response);
    exit();
}

$uploadedFiles = $_FILES['images'];
$fileCount = count($uploadedFiles['name']);

// Server-side validation for image count

$allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/jpg'];
$uploadDir = 'uploads/';
$newImageNames = [];
$errors = [];

// Fetch seller's business type to determine which image column to update
$stmt = $databaseConnection->prepare("SELECT businessType, hotel_image, restaurant_image, vehicle_image FROM seller_details WHERE id = ? AND email = ?");
$stmt->bind_param("is", $sellerId, $sellerEmail);
$stmt->execute();
$result = $stmt->get_result();
$sellerData = $result->fetch_assoc();
$stmt->close();

if (!$sellerData) {
    $response['message'] = "Seller data not found.";
    echo json_encode($response);
    exit();
}

$businessType = $sellerData['businessType'];
$existingHotelImages = $sellerData['hotel_image'] ? explode(',', $sellerData['hotel_image']) : [];
$existingRestaurantImages = $sellerData['restaurant_image'] ? explode(',', $sellerData['restaurant_image']) : [];
$existingVehicleImages = $sellerData['vehicle_image'] ? explode(',', $sellerData['vehicle_image']) : [];

// Process each uploaded file
for ($i = 0; $i < $fileCount; $i++) {
    $fileName = $uploadedFiles['name'][$i];
    $fileTmpName = $uploadedFiles['tmp_name'][$i];
    $fileSize = $uploadedFiles['size'][$i];
    $fileError = $uploadedFiles['error'][$i];
    $fileType = $uploadedFiles['type'][$i];

    if ($fileError !== UPLOAD_ERR_OK) {
        $errors[] = "Error uploading '{$fileName}': Code {$fileError}";
        continue;
    }

    if (!in_array($fileType, $allowedTypes)) {
        $errors[] = "Invalid file type for '{$fileName}'. Only JPEG, PNG, GIF, JPG, WEBP are allowed.";
        continue;
    }

    // Generate a unique filename
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $uniqueFileName = uniqid() . '_' . basename($fileName, '.' . $fileExt) . '.' . $fileExt;
    $destination = $uploadDir . $uniqueFileName;

    if (move_uploaded_file($fileTmpName, $destination)) {
        $newImageNames[] = $uniqueFileName;
    } else {
        $errors[] = "Failed to move uploaded file '{$fileName}'.";
    }
}

if (!empty($errors)) {
    $response['message'] = "Some files could not be uploaded: " . implode(", ", $errors);
    // Even if some failed, we might still update with successful ones
}

if (!empty($newImageNames)) {
    $imageColumnToUpdate = '';
    $currentImages = [];

    switch ($businessType) {
        case 'hotel':
            $imageColumnToUpdate = 'hotel_image';
            $currentImages = $existingHotelImages;
            break;
        case 'restaurant':
            $imageColumnToUpdate = 'restaurant_image';
            $currentImages = $existingRestaurantImages;
            break;
        case 'vehicle':
            $imageColumnToUpdate = 'vehicle_image';
            $currentImages = $existingVehicleImages;
            break;
        case 'All':
            // If businessType is 'All', we need to decide which column to update.
            // For simplicity, let's assume we update 'hotel_image' if 'All' is selected.
            // A more robust solution might ask the user to specify or update all.
            $imageColumnToUpdate = 'hotel_image';
            $currentImages = $existingHotelImages;
            break;
        default:
            $response['message'] = "Unknown business type for image upload.";
            echo json_encode($response);
            exit();
    }

    // Append new image names to the existing ones
    $potentialUpdatedImages = array_merge($currentImages, $newImageNames);
    $totalImageCount = count(array_filter($potentialUpdatedImages));

    // Validate total image count (existing + new)
    if ($totalImageCount < 4 || $totalImageCount > 10) {
        // Clean up newly uploaded files if validation fails
        foreach ($newImageNames as $newImage) {
            $filePath = $uploadDir . $newImage;
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
        $response['message'] = "Total images (existing + new) must be between 4 and 10. You currently have " . count($currentImages) . " images and tried to upload " . count($newImageNames) . " new images, resulting in " . $totalImageCount . " images.";
        echo json_encode($response);
        exit();
    }

    $updatedImages = $potentialUpdatedImages;
    $updatedImagesString = implode(',', array_filter($updatedImages)); // Filter out empty strings

    // Update the database
    $updateStmt = $databaseConnection->prepare("UPDATE seller_details SET {$imageColumnToUpdate} = ? WHERE id = ? AND email = ?");
    $updateStmt->bind_param("sis", $updatedImagesString, $sellerId, $sellerEmail);

    if ($updateStmt->execute()) {
        $response['success'] = true;
        $response['message'] = "Images uploaded and dashboard updated successfully!";
        $response['uploaded_images'] = $newImageNames; // Return new image names for client-side update
    } else {
        $response['message'] = "Failed to update database with new image paths: " . $updateStmt->error;
    }
    $updateStmt->close();
} else if (empty($errors)) {
    $response['message'] = "No valid images were uploaded.";
}

$databaseConnection->close();
echo json_encode($response);
?>