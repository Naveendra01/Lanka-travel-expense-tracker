<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .login-container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        .login-container h2 {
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
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
        .alert {
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Admin Login</h2>
        <?php
        session_start();
        include 'db_connect.php';

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $username = $_POST['username'];
            $password = $_POST['password'];

            // Basic validation (you should add more robust validation)
            if (empty($username) || empty($password)) {
                echo "<div class='alert alert-danger'>Please enter both username and password.</div>";
            } else {
                // In a real application, fetch hashed password from DB and use password_verify()
                // For this example, we'll fetch from the 'admin' table and compare with md5()
                // The 'id' column does not exist in the current 'admin' table structure.
                $stmt = $databaseConnection->prepare("SELECT password FROM admin WHERE username = ?");
                if ($stmt === false) {
                    echo "<div class='alert alert-danger'>Database error: Unable to prepare statement for login. " . $databaseConnection->error . "</div>";
                    $databaseConnection->close();
                    exit();
                }
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $stmt->store_result();

                if ($stmt->num_rows > 0) {
                    $stmt->bind_result($hashed_password_from_db);
                    $stmt->fetch();

                    if (md5($password) === $hashed_password_from_db) {
                        $_SESSION['admin_logged_in'] = true;
                        $_SESSION['admin_username'] = $username;
                        header("Location: admin_dashboard.php");
                        exit();
                    } else {
                        echo "<div class='alert alert-danger'>Invalid username or password.</div>";
                    }
                } else {
                    echo "<div class='alert alert-danger'>Invalid username or password.</div>";
                }
                $stmt->close();
            }
            $databaseConnection->close();
        }
        ?>
        <form action="admin_login.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
            <p class="mt-3 text-center">Don't have an admin account? <a href="admin_signup.php">Sign Up Here</a></p>
        </form>
    </div>
    <script src="bootstrap.bundle.min.js"></script>
</body>
</html>