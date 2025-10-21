/**
 * @file seller_signup.js
 * @brief This file provides client-side JavaScript functionalities for the seller registration form.
 *        It helps to show/hide parts of the form, add/remove menu items for restaurants,
 *        and check if the form information is correct before sending it to the server.
 */

/**
 * @function showRelevantFields
 * @description This function dynamically shows or hides different sections of the form
 *              (like Hotel details, Restaurant details, or Vehicle details)
 *              based on what the seller chooses in the "Business Type" dropdown menu.
 */
function showRelevantFields() {
    // Get the selected business type from the dropdown menu.
    const selectedBusinessType = document.getElementById('businessType').value;
    // Get references to the different business-specific sections of the form.
    const hotelSection = document.getElementById('hotelSection');
    const restaurantSection = document.getElementById('restaurantSection');
    const vehicleSection = document.getElementById('vehicleSection');

    // Hide all sections initially, so only the relevant ones will be shown.
    hotelSection.style.display = 'none';
    restaurantSection.style.display = 'none';
    vehicleSection.style.display = 'none';

    // Show relevant sections based on the selected business type.
    // If 'All' is selected, all three sections (Hotel, Restaurant, Vehicle) are shown.
    if (selectedBusinessType === 'hotel' || selectedBusinessType === 'All') {
        hotelSection.style.display = 'block'; // Make the hotel section visible.
    }
    if (selectedBusinessType === 'restaurant' || selectedBusinessType === 'All') {
        restaurantSection.style.display = 'block'; // Make the restaurant section visible.
    }
    if (selectedBusinessType === 'vehicle' || selectedBusinessType === 'All') {
        vehicleSection.style.display = 'block'; // Make the vehicle section visible.
    }
}

/**
 * @function addDishEntry
 * @description This function adds a new set of input fields for a dish name and its price
 *              to the restaurant section of the form. This is useful for sellers to add multiple menu items.
 */
function addDishEntry() {
    const dishesContainer = document.getElementById('dishEntries'); // Get the container where dish entries are added.
    const newDishEntryDiv = document.createElement('div'); // Create a new 'div' element for the new dish entry.
    newDishEntryDiv.className = 'dish-entry'; // Assign a CSS class for styling this new dish entry.
    
    // Set the inner HTML for the new dish entry. It includes input fields for dish name, price, and a "Remove" button.
    newDishEntryDiv.innerHTML = `
        <input type="text" name="dish[]" placeholder="Dish Name" required>
        <input type="number" name="price[]" placeholder="Price" step="0.01" min="0" required>
        <button type="button" onclick="removeDishEntry(this)">Remove</button>
    `;
    
    dishesContainer.appendChild(newDishEntryDiv); // Add the new dish entry to its container on the page.
}

/**
 * @function removeDishEntry
 * @description This function removes a dish entry from the form.
 * @param {HTMLElement} buttonElement The "Remove" button element that was clicked.
 *                                    We use 'this' in the onclick event to pass the button itself.
 */
function removeDishEntry(buttonElement) {
    buttonElement.parentElement.remove(); // Remove the parent element of the button, which is the entire dish entry div.
}

/**
 * @function validateForm
 * @description This function performs client-side validation for the entire seller registration form.
 *              It checks for required fields, correct email format, valid contact number, strong password,
 *              and also calls specific validation functions for each business type.
 * @returns {boolean} Returns `true` if all validations pass, meaning the form can be submitted.
 *                    Returns `false` if any validation fails, preventing form submission.
 */
function validateForm() {
    // Get values of common form fields.
    const businessType = document.getElementById('businessType').value;
    const emailInput = document.getElementById('email').value;
    const contactNoInput = document.getElementById('contactNo').value;
    const passwordInput = document.getElementById('pass').value;
    let totalImageCount = 0; // This will keep track of the total number of images uploaded.

    // Basic validation: check if a business type is selected from the dropdown.
    if (!businessType) {
        alert('Please select a business type from the dropdown list!');
        return false; // Stop the form from submitting.
    }

    // Email validation using a simple regular expression pattern.
    // This pattern checks if the email has a basic structure like "name@domain.com".
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(emailInput)) {
        alert('Please enter a valid email address (for example: yourname@example.com).');
        return false;
    }

    // Contact number validation using a regular expression (assuming Sri Lankan phone number format).
    // This pattern allows numbers starting with +94 or 0, followed by 9 or 10 digits.
    const phonePattern = /^(?:\+94|0)?[0-9]{9,10}$/;
    if (!phonePattern.test(contactNoInput)) {
        alert('Please enter a valid phone number (for example: 0712345678 or +94712345678).');
        return false;
    }

    // Password strength validation: check if the password is long enough (at least 8 characters).
    if (passwordInput.length < 8) {
        alert('Your password needs to be at least 8 characters long for security.');
        return false;
    }

    // Call business-specific validation functions based on the selected business type.
    if (businessType === 'hotel' || businessType === 'All') {
        if (!validateHotelFields()) {
            return false;
        }
    }

    if (businessType === 'restaurant' || businessType === 'All') {
        if (!validateRestaurantFields()) {
            return false;
        }
    }

    if (businessType === 'vehicle' || businessType === 'All') {
        if (!validateVehicleFields()) {
            return false;
        }
    }

    // After all specific validations, count the total number of images.
    // We need to check each file input for the number of files selected.
    const hotelImageInput = document.getElementById('hotelImage');
    if (hotelImageInput && hotelImageInput.files.length > 0) {
        totalImageCount += hotelImageInput.files.length;
    }
    const restaurantImageInput = document.getElementById('restaurantImage');
    if (restaurantImageInput && restaurantImageInput.files.length > 0) {
        totalImageCount += restaurantImageInput.files.length;
    }
    const vehicleImageInput = document.getElementById('vehicleImage');
    if (vehicleImageInput && vehicleImageInput.files.length > 0) {
        totalImageCount += vehicleImageInput.files.length;
    }

    // Final check for total number of uploaded images (must be between 4 and 10).
    if (totalImageCount < 4 || totalImageCount > 10) {
        alert(`You need to upload a total of between 4 and 10 pictures for your business. You currently have ${totalImageCount} pictures.`);
        return false;
    }

    return true; // If all validations pass, return true to allow form submission.
}

/**
 * @function validateHotelFields
 * @description This function validates fields specific to the 'Hotel' business type.
 *              It checks for the number of rooms, price per night, location, and image uploads.
 * @returns {boolean} Returns `true` if hotel-specific fields are valid, `false` otherwise.
 */
function validateHotelFields() {
    // Get values of hotel-specific fields.
    const numberOfRooms = document.getElementById('numRooms').value;
    const pricePerNight = document.getElementById('pricePerNight').value;
    const hotelLocation = document.getElementById('hotelLocation').value;

    // Validate number of rooms.
    if (!numberOfRooms || parseFloat(numberOfRooms) <= 0) {
        alert('Please enter a valid number of rooms for your hotel (must be a number greater than 0).');
        return false;
    }

    // Validate price per night.
    if (!pricePerNight || parseFloat(pricePerNight) <= 0) {
        alert('Please enter a valid price per night for your hotel (must be a number greater than $0).');
        return false;
    }

    // Validate hotel location.
    if (!hotelLocation) {
        alert('Please enter the location of your hotel.');
        return false;
    }

    // Validate the uploaded image for the hotel.
    const hotelImageInput = document.getElementById('hotelImage');
    if (!validateImage(hotelImageInput)) {
        return false;
    }

    return true; // All hotel-specific fields are valid.
}

/**
 * @function validateRestaurantFields
 * @description This function validates fields specific to the 'Restaurant' business type.
 *              It checks for price per person, location, and ensures at least one dish entry is added.
 * @returns {boolean} Returns `true` if restaurant-specific fields are valid, `false` otherwise.
 */
function validateRestaurantFields() {
    // Get values of restaurant-specific fields.
    const pricePerPerson = document.getElementById('pricePerPax').value;
    const restaurantLocation = document.getElementById('restaurantLocation').value;
    const dishInputs = document.getElementsByName('dish[]'); // Get all dish name input fields.

    // Validate price per person.
    if (!pricePerPerson || parseFloat(pricePerPerson) <= 0) {
        alert('Please enter a valid average price per person for your restaurant (must be a number greater than $0).');
        return false;
    }

    // Validate restaurant location.
    if (!restaurantLocation) {
        alert('Please enter the location of your restaurant.');
        return false;
    }

    // Validate that at least one dish has been added.
    if (dishInputs.length === 0) {
        alert('Please add at least one dish to your menu using the "Add a Dish" button.');
        return false;
    }

    // Validate the uploaded image for the restaurant.
    const restaurantImageInput = document.getElementById('restaurantImage');
    if (!validateImage(restaurantImageInput)) {
        return false;
    }

    return true; // All restaurant-specific fields are valid.
}

/**
 * @function validateVehicleFields
 * @description This function validates fields specific to the 'Vehicle Service' business type.
 *              It checks for price per kilometer and location.
 * @returns {boolean} Returns `true` if vehicle-specific fields are valid, `false` otherwise.
 */
function validateVehicleFields() {
    // Get values of vehicle-specific fields.
    const pricePerKilometer = document.getElementById('priceForKilometer').value;
    const vehicleLocation = document.getElementById('vehicleLocation').value;

    // Validate price per kilometer.
    if (!pricePerKilometer || parseFloat(pricePerKilometer) <= 0) {
        alert('Please enter a valid price per kilometer for your vehicle service (must be a number greater than $0).');
        return false;
    }

    // Validate vehicle service location.
    if (!vehicleLocation) {
        alert('Please enter the service location for your vehicles.');
        return false;
    }

    // Validate the uploaded image for the vehicle.
    const vehicleImageInput = document.getElementById('vehicleImage');
    if (!validateImage(vehicleImageInput)) {
        return false;
    }

    return true; // All vehicle-specific fields are valid.
}

/**
 * @function validateImage
 * @description This function validates an image file input for its size and type.
 * @param {HTMLInputElement} fileInput The file input element (e.g., `<input type="file">`) to validate.
 * @returns {boolean} Returns `true` if the image file is valid or no file is selected, `false` otherwise.
 */
function validateImage(fileInput) {
    // Check if any file has been selected in this input.
    if (fileInput && fileInput.files.length > 0) {
        const file = fileInput.files[0]; // Get the first selected file.
        
        // Check file size (maximum 5MB).
        if (file.size > 5000000) { // 5MB in bytes (5 * 1024 * 1024).
            alert('The image file size must be less than 5MB. Please choose a smaller image.');
            return false;
        }
        
        // Check file type (only JPEG, JPG, or PNG allowed).
        const validImageTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!validImageTypes.includes(file.type)) {
            alert('Please upload a valid image file. Only JPG, JPEG, or PNG formats are allowed.');
            return false;
        }
    }
    return true; // If no file is selected or validation passes, return true.
}

// Event listener to initialize the form when the page loads.
// This ensures that the correct sections are shown or hidden when the page first appears.
document.addEventListener('DOMContentLoaded', function() {
    showRelevantFields(); // Call the function to set initial visibility of sections.
});