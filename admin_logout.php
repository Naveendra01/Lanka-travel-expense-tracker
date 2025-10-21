<?php
// Start a new session or resume the existing one.
session_start();

// Remove all saved information from the current session.
session_unset();

// Completely end the current session.
session_destroy();

// Send the user to the admin login page.
header("Location: admin_login.php");

// Stop any further code from running.
exit();
?>