<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Signup</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .signup-container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        .signup-container h2 {
            margin-bottom: 20px;
            color: #343a40;
            text-align: center;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            font-weight: bold;
            color: #495057;
        }
        .btn-primary {
            width: 100%;
            background-color: #28a745; /* Green for signup */
            border-color: #28a745;
        }
        .btn-primary:hover {
            background-color: #218838;
            border-color: #218838;
        }
        .alert {
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <h2>Admin Signup</h2>
        <?php
        session_start();
        include 'db_connect.php';

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $username = $_POST['username'];
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];

            if (empty($username) || empty($password) || empty($confirm_password)) {
                echo "<div class='alert alert-danger'>Please fill in all fields.</div>";
            } elseif ($password !== $confirm_password) {
                echo "<div class='alert alert-danger'>Passwords do not match.</div>";
            } else {
                // For older PHP versions where password_hash() might not be available,
                // we'll use md5() for demonstration. In a real application, always use
                // password_hash() and a modern PHP version for security.
                $hashed_password = md5($password);

                // Check if username already exists
                // The 'id' column does not exist in the current 'admin' table structure.
                $stmt = $databaseConnection->prepare("SELECT username FROM admin WHERE username = ?");
                if ($stmt === false) {
                    echo "<div class='alert alert-danger'>Database error: Unable to prepare statement for username check. " . $databaseConnection->error . "</div>";
                    $databaseConnection->close();
                    exit();
                }
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $stmt->store_result();

                if ($stmt->num_rows > 0) {
                    echo "<div class='alert alert-danger'>Username already exists. Please choose a different one.</div>";
                } else {
                    // Insert new admin into the database
                    $stmt = $databaseConnection->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
                    if ($stmt === false) {
                        echo "<div class='alert alert-danger'>Database error: Unable to prepare statement for admin registration. " . $databaseConnection->error . "</div>";
                        $databaseConnection->close();
                        exit();
                    }
                    $stmt->bind_param("ss", $username, $hashed_password);

                    if ($stmt->execute()) {
                        echo "<div class='alert alert-success'>Admin registered successfully! You can now <a href='admin_login.php'>login</a>.</div>";
                    } else {
                        echo "<div class='alert alert-danger'>Error registering admin: " . $stmt->error . "</div>";
                    }
                }
                $stmt->close();
            }
            $databaseConnection->close();
        }
        ?>
        <form action="admin_signup.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
            </div>
            <button type="submit" class="btn btn-primary">Sign Up</button>
        </form>
        <p class="mt-3 text-center">Already have an account? <a href="admin_login.php">Login Here</a></p>
    </div>
    <script src="bootstrap.bundle.min.js"></script>
</body>
</html>