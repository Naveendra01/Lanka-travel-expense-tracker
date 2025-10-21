<?php
// This PHP file handles the login functionality for sellers.
// It processes their email and password to let them access their dashboard.

// This is a special code that helps us save information about the user
// so we can remember them as they go to different pages on our website.
session_start();

// This function helps us connect to our database.
// The database is where we keep all the important information like user accounts.
function make_database_connection() {
    // These are the details we need to connect to the database.
    // Think of it like an address and a key to get into a house.
    $databaseServername = "localhost"; // This is usually where your database lives.
    $databaseUsername = "root"; // This is the name we use to log into the database.
    $databasePassword = "Naveendra1"; // This is the secret password for the database.
    $databaseName = "lankatravel"; // This is the name of our specific database.

    // We try to connect to the database using the details we have.
    $connection = new mysqli($databaseServername, $databaseUsername, $databasePassword, $databaseName);

    // We check if there was any problem connecting to the database.
    if ($connection->connect_error) {
        // If something went wrong, we stop everything and show an error message.
        die("Oh no! We couldn't connect to the database. Here's why: " . $connection->connect_error);
    }

    // If everything is good, we give back the connection so other parts of our code can use it.
    return $connection;
}

// We call our function to get a database connection.
$databaseConnection = make_database_connection();

// Handle form submission when the request method is POST.
// This means the user has clicked the "Login" button.
// This function handles what happens when someone tries to log in.
// It takes the database connection so it can talk to the database.
function handle_seller_login($connection) {
    // We check if the user sent information using the login form.
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // We get the email and password the user typed in the form.
        $userEmail = $_POST["email"]; // This is the email.
        $userPassword = $_POST["password"]; // This is the password.

        // We need to find the user in our database.
        // We ask the database to find the user's ID and their saved password using their email.
        // This is a safe way to ask the database so bad people can't trick it.
        $statement = $connection->prepare("SELECT id, password FROM seller_details WHERE email = ?");
        if (!$statement) {
            // If we can't even prepare our question for the database, something is very wrong.
            die("Oops! Something went wrong when getting ready to ask the database: " . $connection->error);
        }

        // We tell the database that the '?' in our question is actually the user's email.
        // 's' means it's a string (text).
        if (!$statement->bind_param("s", $userEmail)) {
            // If we can't tell the database the email, something is wrong.
            die("Oops! Couldn't tell the database the email: " . $statement->error);
        }

        // Now we actually ask the database our question.
        if (!$statement->execute()) {
            // If the database can't answer our question, something is wrong.
            die("Oops! The database didn't answer our question: " . $statement->error);
        }

        // We get the answers from the database.
        if (!$statement->store_result()) {
            // If we can't save the answers, something is wrong.
            die("Oops! Couldn't save the answers from the database: " . $statement->error);
        }

        // We check if the database found a user with that email.
        if ($statement->num_rows > 0) {
            // If a user was found, we get their ID and their saved password.
            $statement->bind_result($userId, $databaseStoredPassword);
            $statement->fetch(); // We grab the information.

            // Now we check if the password the user typed matches the password we have saved.
            // IMPORTANT: In real apps, passwords should be super secret and not compared directly like this!
            if ($userPassword === $databaseStoredPassword) {
                // If the passwords match, it means the user is who they say they are!
                // We remember their ID and email so we know they are logged in.
                $_SESSION["seller_id"] = $userId;
                $_SESSION["email"] = $userEmail;
                // We send them to their special dashboard page.
                header("Location: final_dashboard.php");
                exit(); // We stop this page from doing anything else.
            } else {
                // If the passwords don't match, we tell the user.
                echo "<script>alert('Wrong password! Try again.');</script>";
            }
        } else {
            // If no user was found with that email, we tell the user.
            echo "<script>alert('No user found with that email! Maybe you need to sign up?');</script>";
        }

        // We are done talking to the database for now, so we close our questions and the connection.
        $statement->close();
        $connection->close();
    }
}

// We tell our login handler function to start working with our database connection.
handle_seller_login($databaseConnection);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title> <!-- Simple title for the login page -->
    <style>
        /* Style for centering content and basic layout */
        body {
            font-family: Arial, sans-serif; /* Simple font */
            display: flex; /* Use flexbox to center content */
            justify-content: center; /* Center horizontally */
            align-items: center; /* Center vertically */
            height: 100vh; /* Make the body take up the full height of the screen */
            background-color: #f4f4f4; /* Light gray background */
            margin-top: 0px; /* No extra space around the page */
            margin-right: 0px; /* No extra space around the page */
            margin-bottom: 0px; /* No extra space around the page */
            margin-left: 0px; /* No extra space around the page */
            padding-top: 0px; /* No extra space inside the page */
            padding-right: 0px; /* No extra space inside the page */
            padding-bottom: 0px; /* No extra space inside the page */
            padding-left: 0px; /* No extra space inside the page */
        }

        /* Container styling for the login form */
        .form-container {
            background: white; /* White background for the form */
            padding-top: 20px; /* Space inside */
            padding-right: 20px; /* Space inside */
            padding-bottom: 20px; /* Space inside */
            padding-left: 20px; /* Space inside */
            border-radius: 10px; /* Rounded corners */
            box-shadow: 0px 0px 10px #cccccc; /* Subtle shadow */
            text-align: center; /* Center text within the container */
        }

        /* Input and button styling */
        input,
        button {
            width: 100%; /* Full width within their container */
            margin-top: 10px; /* Vertical margin */
            margin-bottom: 10px; /* Vertical margin */
            padding-top: 10px; /* Padding inside inputs/buttons */
            padding-right: 10px; /* Padding inside inputs/buttons */
            padding-bottom: 10px; /* Padding inside inputs/buttons */
            padding-left: 10px; /* Padding inside inputs/buttons */
            box-sizing: border-box; /* Include padding and border in the element's total width and height */
        }

        /* Login button specific styling */
        button {
            background: #007bff; /* Blue background */
            color: white; /* White text */
            border: none; /* No border */
            cursor: pointer; /* Pointer cursor on hover */
            border-radius: 5px; /* Slightly rounded corners for the button */
            transition: background-color 0.2s ease; /* Smooth color change on hover */
        }

        /* Hover effect for the login button */
        button:hover {
            background-color: #0056b3; /* Darker blue on hover */
        }

        /* Link styling for "Don't have an account?" */
        .form-container p {
            margin-top: 15px; /* Space above the paragraph */
            font-size: 0.9em; /* Slightly smaller font */
            color: #555555; /* Medium gray text */
        }

        .form-container p a {
            color: #007bff; /* Blue color for the link */
            text-decoration: none; /* No underline */
            font-weight: bold; /* Thick text */
        }

        .form-container p a:hover {
            text-decoration: underline; /* Underline on hover */
        }
    </style>
    <script>
        // This function checks if the login form fields are filled before sending.
        function validateLogin() {
            // Get the values from the email and password input fields.
            let emailInput = document.getElementById('email').value;
            let passwordInput = document.getElementById('password').value;
            
            // Check if either the email or password field is empty after removing extra spaces.
            if (emailInput.trim() === "" || passwordInput.trim() === "") {
                alert('Please fill in all fields (email and password) to log in.'); // Alert the user if fields are empty.
                return false; // Prevent the form from being sent.
            }
            return true; // Allow the form to be sent if both fields are filled.
        }
    </script>
</head>

<body>
    <!-- Login form container -->
    <div class="form-container">
        <h2>Seller Login</h2> <!-- Title for the login form -->
        <!-- Login form. The onsubmit event calls validateLogin() for client-side validation. -->
        <form method="POST" onsubmit="return validateLogin()">
            <input type="email" name="email" id="email" placeholder="Your Email" required>
            <input type="password" name="password" id="password" placeholder="Your Password" required>
            <button type="submit">Log In</button>
            <!-- Link to the seller signup page for new users. -->
            <p>Don't have an account? <a href="final1.php">Sign Up Here</a></p>
            <p>Are you an Admin? <a href="admin_login.php">Login Here</a></p>
        </form>
    </div>

</body>

</html>