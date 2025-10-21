<?php
// This PHP file displays a success message after a successful registration or
// an "Access Denied" message if someone tries to open this page directly without a success session.

// Start a new or resume an existing session.
// This is very important for checking if the 'success' message was set in the previous page.
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registration Success</title> <!-- A clear title for the success page -->
    <style>
        /* Basic body styling for centering content and font. */
        body {
            font-family: Arial, sans-serif; /* Simple font */
            text-align: center; /* Center all text on the page */
            padding-top: 50px; /* Add space from the top of the page */
            padding-right: 50px; /* Add space from the right of the page */
            padding-bottom: 50px; /* Add space from the bottom of the page */
            padding-left: 50px; /* Add space from the left of the page */
            background-color: #f9f9f9; /* A very light gray background */
            color: #333333; /* Dark gray text for easy reading */
        }
        /* Styling for the success message container. */
        .success-message {
            color: #4CAF50; /* Green color for success messages */
            margin-bottom: 20px; /* Space below the message */
        }
        /* Styling for the home link button. */
        .home-link {
            display: inline-block; /* Allows setting padding and margin, and keeps it on one line */
            padding-top: 10px; /* Space inside the button from the top */
            padding-right: 20px; /* Space inside the button from the right */
            padding-bottom: 10px; /* Space inside the button from the bottom */
            padding-left: 20px; /* Space inside the button from the left */
            background-color: #4CAF50; /* Green background for the button */
            color: white; /* White text on the button */
            text-decoration: none; /* Remove underline from the link */
            border-radius: 4px; /* Slightly rounded corners for the button */
            transition: background-color 0.2s ease; /* Smooth color change when you hover */
        }
        /* Hover effect for the home link button. */
        .home-link:hover {
            background-color: #45a049; /* Darker green on hover */
        }
        /* Styling for the error message container (for access denied). */
        .error-message {
            color: #f44336; /* Red color for error messages */
            margin-bottom: 20px; /* Space below the message */
        }
    </style>
</head>
<body>
    <?php
    // This block checks if the 'success' session variable is set.
    // If it is set, it means the user successfully registered on the previous page.
    if(isset($_SESSION['success'])): ?>
        <div class="success-message">
            <!-- Display the success message, making sure to escape special characters for security. -->
            <h2><?php echo htmlspecialchars($_SESSION['success']); ?></h2>
        </div>
        <!-- Link to return to the home page. -->
        <a href="home.html" class="home-link">Return to Home Page</a>
        <?php
        // Unset the 'success' session variable to prevent it from being displayed again
        // if the user visits this page directly later without a new registration.
        unset($_SESSION['success']);
        ?>
    <?php else: // If the 'success' session variable is NOT set, it means direct access or an error. ?>
        <div class="error-message">
            <h2>Access Denied</h2>
            <p>You tried to access this page directly. Please complete the registration process first.</p>
        </div>
        <!-- Link to go to the seller registration page. -->
        <a href="final1.php" class="home-link">Go to Registration Page</a>
    <?php endif; ?>
</body>
</html>