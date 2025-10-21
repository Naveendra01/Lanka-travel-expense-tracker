<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Sign Up</title> <!-- This is the title of our page -->
    <!-- We are not using any special fonts from the internet for now. -->
    <style>
        /* These are like special boxes to store colors and sizes. */
        /* We can use these names instead of writing the color code every time. */
        :root {
            --primary-color: #007bff; /* This is a blue color, used for main things. */
            --secondary-color: #6c757d; /* This is a gray color. */
            --accent-color: #dc3545; /* This is a red color, often for warnings or errors. */
            --success-color: #28a745; /* This is a green color, often for good messages. */
            --background-color: #f8f9fa; /* This is a very light gray for the page background. */
            --border-radius: 8px; /* This makes corners a little bit round. */
            --box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1); /* This adds a soft shadow under boxes. */
        }
 
        /* These styles are for the whole page. */
        body {
            font-family: sans-serif; /* We use a simple font style. */
            background-color: var(--background-color); /* The background color for the page. */
            margin-top: 0px; /* No space at the top edge of the page. */
            margin-right: 0px; /* No space at the right edge of the page. */
            margin-bottom: 0px; /* No space at the bottom edge of the page. */
            margin-left: 0px; /* No space at the left edge of the page. */
            padding-top: 15px; /* Space inside the page from the top. */
            padding-right: 15px; /* Space inside the page from the right. */
            padding-bottom: 15px; /* Space inside the page from the bottom. */
            padding-left: 15px; /* Space inside the page from the left. */
            min-height: 100vh; /* Makes sure the page takes up all the screen height. */
            color: #333333; /* Dark gray color for all text. */
            line-height: 1.5; /* Makes the lines of text a bit taller. */
        }
 
        /* This is the main box that holds everything on the page. */
        .page-container {
            max-width: 600px; /* This box will not be wider than 600 pixels. */
            margin-top: 20px; /* Space above this box. */
            margin-right: auto; /* This helps to center the box on the page. */
            margin-bottom: 20px; /* Space below this box. */
            margin-left: auto; /* This also helps to center the box on the page. */
        }
 
        /* This is how the main title of the page looks. */
        h2 {
            color: var(--primary-color); /* The color of the title, using our blue color. */
            text-align: center; /* Puts the title in the middle of the page. */
            margin-bottom: 20px; /* Space below the title. */
            font-size: 2em; /* Makes the title text big. */
            font-weight: bold; /* Makes the title text thick. */
        }
 
        /* This is the box that holds all the input fields for the form. */
        .form-container {
            background: white; /* The background color of this box is white. */
            padding-top: 20px; /* Space inside the box from the top. */
            padding-right: 20px; /* Space inside the box from the right. */
            padding-bottom: 20px; /* Space inside the box from the bottom. */
            padding-left: 20px; /* Space inside the box from the left. */
            border-radius: var(--border-radius); /* Makes the corners of the box round. */
            box-shadow: var(--box-shadow); /* Adds a soft shadow under the box. */
        }
 
        /* This style is for each group of a label and its input field. */
        .form-group {
            margin-bottom: 15px; /* Space below each group of label and input. */
        }
 
        /* These styles are for the labels next to the input fields. */
        label {
            display: block; /* Makes the label take its own line. */
            margin-bottom: 5px; /* Space below the label. */
            font-weight: bold; /* Makes the label text thick. */
            color: #555555; /* A medium gray color for the label text. */
            font-size: 0.9em; /* Makes the label text a little smaller. */
        }
 
        /* These styles are for all the text boxes, email boxes, password boxes, number boxes, and dropdown lists. */
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        select {
            width: 100%; /* Makes the input take up all the space it can. */
            padding-top: 10px; /* Space inside the input from the top. */
            padding-right: 10px; /* Space inside the input from the right. */
            padding-bottom: 10px; /* Space inside the input from the bottom. */
            padding-left: 10px; /* Space inside the input from the left. */
            border: 1px solid #cccccc; /* A thin light gray line around the input. */
            border-radius: var(--border-radius); /* Makes the corners of the input round. */
            font-size: 1em; /* Normal size for the text inside. */
            transition: border-color 0.2s ease; /* Makes the border color change smoothly. */
            background: white; /* The background color of the input is white. */
            color: #333333; /* Dark gray color for the text inside. */
            font-family: sans-serif; /* Simple font style for the text. */
        }
 
        /* These styles are for the special input box where you upload files. */
        input[type="file"] {
            width: 100%; /* Makes the file input take up all the space. */
            padding-top: 8px; /* Space inside the file input. */
            padding-right: 8px; /* Space inside the file input. */
            padding-bottom: 8px; /* Space inside the file input. */
            padding-left: 8px; /* Space inside the file input. */
            background: #f0f0f0; /* A light gray background for the file input. */
            border: 1px dashed #aaaaaa; /* A dashed line around the file input. */
            border-radius: var(--border-radius); /* Makes the corners round. */
            cursor: pointer; /* When you move your mouse over it, it looks like a hand. */
            font-size: 0.9em; /* Makes the text inside a little smaller. */
        }
 
        /* What happens when you move your mouse over the file upload box. */
        input[type="file"]:hover {
            border-color: var(--primary-color); /* The border turns blue. */
            background: #e9ecef; /* The background becomes a little darker. */
        }
 
        /* What happens when you click or type inside an input box or select a dropdown option. */
        input:focus,
        select:focus {
            outline: none; /* Removes the default blue line that browsers add. */
            border-color: var(--primary-color); /* The border turns blue. */
            box-shadow: 0px 0px 0px 3px rgba(0, 123, 255, 0.25); /* Adds a soft blue glow around the input. */
        }
 
        /* These styles are for the sections that show details for different business types (like hotel, restaurant, vehicle). */
        .business-section {
            border: 1px solid #dddddd; /* A thin light gray line around the section. */
            padding-top: 15px; /* Space inside the section from the top. */
            padding-right: 15px; /* Space inside the section from the right. */
            padding-bottom: 15px; /* Space inside the section from the bottom. */
            padding-left: 15px; /* Space inside the section from the left. */
            margin-top: 15px; /* Space above this section. */
            margin-bottom: 15px; /* Space below this section. */
            border-radius: var(--border-radius); /* Makes the corners of the section round. */
            background: #fefefe; /* A very light background color for the section. */
            box-shadow: 0px 1px 3px rgba(0, 0, 0, 0.05); /* Adds a very small shadow under the section. */
            transition: all 0.2s ease; /* Makes changes to this section happen smoothly. */
            display: none; /* This section is hidden by default. JavaScript will show it when needed. */
        }
 
        /* What happens when you move your mouse over a business section. */
        .business-section:hover {
            transform: translateY(-3px); /* Moves the section up a little bit. */
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.1); /* Makes the shadow under the section bigger. */
        }
 
        /* These styles are for the titles inside the business sections. */
        .business-section h3 {
            color: var(--primary-color); /* The color of the title, using our blue color. */
            font-size: 1.2em; /* Makes the title text a little larger. */
            margin-bottom: 15px; /* Space below the title. */
            padding-bottom: 8px; /* Space between the title and the line below it. */
            border-bottom: 1px solid #eeeeee; /* A thin line below the title. */
        }
 
        /* These styles are for showing error messages. */
        .error {
            color: var(--accent-color); /* The text color is red, from our special colors. */
            background: #ffe0e0; /* A light red background for the error box. */
            padding-top: 10px; /* Space inside the error box from the top. */
            padding-right: 10px; /* Space inside the error box from the right. */
            padding-bottom: 10px; /* Space inside the error box from the bottom. */
            padding-left: 10px; /* Space inside the error box from the left. */
            border-radius: var(--border-radius); /* Makes the corners of the error box round. */
            margin-bottom: 15px; /* Space below the error box. */
            border-left: 4px solid var(--accent-color); /* A thick red line on the left side of the error box. */
            font-size: 0.9em; /* Makes the error message text a little smaller. */
        }
 
        /* These styles are for all the buttons on the form. */
        button {
            background-color: var(--primary-color); /* The background color of the button is blue. */
            color: white; /* The text color on the button is white. */
            padding-top: 10px; /* Space inside the button from the top. */
            padding-right: 20px; /* Space inside the button from the right. */
            padding-bottom: 10px; /* Space inside the button from the bottom. */
            padding-left: 20px; /* Space inside the button from the left. */
            border: none; /* The button has no border. */
            border-radius: var(--border-radius); /* Makes the corners of the button round. */
            cursor: pointer; /* When you move your mouse over it, it looks like a hand. */
            font-size: 1em; /* Normal size for the text on the button. */
            font-weight: bold; /* Makes the text on the button thick. */
            text-transform: uppercase; /* Makes all letters on the button capital. */
            letter-spacing: 1px; /* Adds a little space between letters. */
            transition: all 0.2s ease; /* Makes changes to the button happen smoothly. */
            width: 100%; /* Makes the button take up all the space it can. */
            margin-top: 20px; /* Space above the button. */
        }
 
        /* What happens when you move your mouse over a button. */
        button:hover {
            background-color: #0056b3; /* The background color becomes a darker blue. */
            transform: translateY(-2px); /* Moves the button up a little bit. */
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.15); /* Makes the shadow under the button bigger. */
        }
 
        /* This is the box that holds all the menu items for the restaurant section. */
        #dishesContainer {
            background: #f0f8ff; /* A light blue background for this container. */
            padding-top: 15px; /* Space inside from the top. */
            padding-right: 15px; /* Space inside from the right. */
            padding-bottom: 15px; /* Space inside from the bottom. */
            padding-left: 15px; /* Space inside from the left. */
            border-radius: var(--border-radius); /* Makes the corners round. */
            margin-top: 15px; /* Space above this container. */
        }
 
        /* These styles are for the title "Your Menu Items" inside the dishes container. */
        #dishesContainer h4 {
            color: var(--primary-color); /* The color of the title is blue. */
            margin-top: 0px; /* No extra space at the top. */
            font-size: 1em; /* Normal size for the text. */
            margin-bottom: 10px; /* Space below the title. */
        }
 
        /* These styles are for each individual dish entry (name, price, and remove button). */
        .dish-entry {
            display: flex; /* Arranges the items (name, price, button) in a row. */
            gap: 10px; /* Adds space between the items. */
            margin-bottom: 10px; /* Space below each dish entry. */
            align-items: center; /* Lines up the items nicely in the middle vertically. */
            background: white; /* White background for each dish entry. */
            padding-top: 10px; /* Space inside from the top. */
            padding-right: 10px; /* Space inside from the right. */
            padding-bottom: 10px; /* Space inside from the bottom. */
            padding-left: 10px; /* Space inside from the left. */
            border-radius: var(--border-radius); /* Makes the corners round. */
            box-shadow: 0px 1px 3px rgba(0, 0, 0, 0.05); /* Adds a small shadow. */
        }
 
        /* These styles are for the "Remove" button next to each dish. */
        .dish-entry button {
            background: var(--accent-color); /* The background color is red. */
            padding-top: 6px; /* Smaller space inside. */
            padding-right: 10px; /* Smaller space inside. */
            padding-bottom: 6px; /* Smaller space inside. */
            padding-left: 10px; /* Smaller space inside. */
            width: auto; /* The button size adjusts to the text. */
            margin-top: 0px; /* No extra space above. */
            font-size: 0.8em; /* Smaller text size. */
        }
 
        /* These styles are for the "Add a Dish" button inside the dishes container. */
        #dishesContainer button[type="button"] {
            background: var(--success-color); /* The background color is green. */
            width: auto; /* The button size adjusts to the text. */
            padding-top: 8px; /* Space inside. */
            padding-right: 15px; /* Space inside. */
            padding-bottom: 8px; /* Space inside. */
            padding-left: 15px; /* Space inside. */
            margin-bottom: 10px; /* Space below the button. */
        }
 
        /* Animation for sections appearing */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); } /* Starts invisible and slightly lower */
            to { opacity: 1; transform: translateY(0); } /* Becomes visible and moves to normal spot */
        }
 
        /* Apply fade-in animation when a business section is shown */
        .business-section.show {
            animation: fadeIn 0.4s ease forwards; /* Smooth fade-in animation */
        }
 
        /* Responsive adjustments for smaller screens (like phones and tablets) */
        @media (max-width: 768px) {
            body {
                padding-top: 10px; /* Less padding on smaller screens */
                padding-right: 10px; /* Less padding on smaller screens */
                padding-bottom: 10px; /* Less padding on smaller screens */
                padding-left: 10px; /* Less padding on smaller screens */
            }
            .form-container {
                padding-top: 15px; /* Less padding in the form box */
                padding-right: 15px; /* Less padding in the form box */
                padding-bottom: 15px; /* Less padding in the form box */
                padding-left: 15px; /* Less padding in the form box */
            }
            h2 {
                font-size: 1.8em; /* Smaller title */
            }
            .dish-entry {
                flex-direction: column; /* Stack dish inputs vertically */
                gap: 8px; /* Smaller space */
            }
            .dish-entry input {
                width: 100%; /* Full width for inputs */
            }
            button {
                padding-top: 8px; /* Smaller button padding */
                padding-right: 12px; /* Smaller button padding */
                padding-bottom: 8px; /* Smaller button padding */
                padding-left: 12px; /* Smaller button padding */
            }
        }
 
        /* Custom styling for select dropdowns to remove default arrow and add our own */
        select {
            -webkit-appearance: none; /* Remove default arrow for Chrome/Safari */
            -moz-appearance: none; /* Remove default arrow for Firefox */
            appearance: none; /* Remove default arrow for other browsers */
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23555' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E"); /* Add our own arrow icon (SVG code) */
            background-repeat: no-repeat; /* Don't repeat the arrow image */
            background-position: right 10px center; /* Position the arrow on the right, centered vertically */
            background-size: 12px; /* Size of our custom arrow icon */
            padding-right: 30px; /* Make space for the custom arrow so text doesn't go under it */
        }
    </style>
</head>
<body>
    <div class="page-container">
        <div class="form-container">
            <?php
            // This is a special helper that shows messages if something went wrong before.
            // It looks for a message called 'error' that we might have saved.
            function show_error_message_if_any() {
                // If we found an 'error' message saved, we want to show it.
                if(isset($_SESSION['error'])) {
                    // We print the error message inside a special box that looks red.
                    echo '<div class="error">'.$_SESSION['error'].'</div>';
                    // After showing the message, we make it disappear so it doesn't show again.
                    unset($_SESSION['error']);
                }
            }

            // We ask our helper to check and show any error messages.
            show_error_message_if_any();
            ?>
 
            <h2>Become a Seller!</h2> <!-- Main title for the page -->
            <!-- This is our main form for sellers to register their business -->
            <form id="sellerForm" action="final.php" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
                <!-- This group is for choosing the type of business (Hotel, Restaurant, Vehicle, or All) -->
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
 
                <!-- This group is for the business name -->
                <div class="form-group">
                    <label for="businessName">Your Business Name:</label>
                    <input type="text" id="businessName" name="businessName" required>
                </div>
 
                <!-- This group is for the seller's username -->
                <div class="form-group">
                    <label for="uname">Your Username:</label>
                    <input type="text" id="uname" name="uname" required>
                </div>
 
                <!-- This group is for the seller's email -->
                <div class="form-group">
                    <label for="email">Your Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
 
                <!-- This group is for the seller's phone number -->
                <div class="form-group">
                    <label for="contactNo">Your Phone Number:</label>
                    <input type="text" id="contactNo" name="contactNo" required>
                </div>
 
                <!-- This group is for the seller's password -->
                <div class="form-group">
                    <label for="pass">Choose a Password:</label>
                    <input type="password" id="pass" name="pass" required>
                </div>
 
                <!-- This section is for Hotel details, it shows up if "Hotel" or "All" is chosen -->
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
                        <input type="text" id="hotelLocation" name="hotelLocation">
                    </div>
                    <div class="form-group">
                        <label for="hotelImage">Upload pictures of your hotel (4-10 pictures):</label>
                        <input type="file" id="hotelImage" name="hotelImage[]" accept="image/*" multiple>
                    </div>
                </div>
 
                <!-- This section is for Restaurant details, it shows up if "Restaurant" or "All" is chosen -->
                <div id="restaurantSection" class="business-section">
                    <h3>Tell us about your Restaurant</h3>
                    <div class="form-group">
                        <label for="pricePerPax">Average price per person (in $):</label>
                        <input type="number" id="pricePerPax" name="pricePerPax" step="0.01" min="0">
                    </div>
                    <div class="form-group">
                        <label for="restaurantLocation">Where is your restaurant located?</label>
                        <input type="text" id="restaurantLocation" name="restaurantLocation">
                    </div>
                    <div class="form-group">
                        <label for="restaurantImage">Upload pictures of your restaurant (4-10 pictures):</label>
                        <input type="file" id="restaurantImage" name="restaurantImage[]" accept="image/*" multiple>
                    </div>
                    <div id="dishesContainer">
                        <h4>Your Menu Items</h4>
                        <!-- Button to add more dishes -->
                        <button type="button" onclick="addDishEntry()">Add a Dish</button>
                        <div id="dishEntries"></div> <!-- This is where we add dish name and price inputs -->
                    </div>
                </div>
 
                <!-- This section is for Vehicle Service details, it shows up if "Vehicle Service" or "All" is chosen -->
                <div id="vehicleSection" class="business-section">
                    <h3>Tell us about your Vehicle Service</h3>
                    <div class="form-group">
                        <label for="priceForKilometer">Price per kilometer (in $):</label>
                        <input type="number" id="priceForKilometer" name="priceForKilometer" step="0.01" min="0">
                    </div>
                    <div class="form-group">
                        <label for="vehicleType">Vehicle Type:</label>
                        <input type="text" id="vehicleType" name="vehicleType" placeholder="e.g., Bus, Van, Tuk Tuk">
                    </div>
                    <div class="form-group">
                        <label for="vehicleLocation">Where do you offer service?</label>
                        <input type="text" id="vehicleLocation" name="vehicleLocation">
                    </div>
                    <div class="form-group">
                        <label for="vehicleImage">Upload pictures of your vehicles (4-10 pictures):</label>
                        <input type="file" id="vehicleImage" name="vehicleImage[]" accept="image/*" multiple>
                    </div>
                </div>
 
                <!-- This is the button to send all the information to the server -->
                <button type="submit">Register My Business!</button>
            </form>
        </div>
    </div>
    <!-- We link to another JavaScript file that helps with more form stuff (if any) -->
    <script src="seller_signup.js"></script>
</body>
</html>
