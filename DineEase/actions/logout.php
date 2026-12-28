
<?php

session_start();

// Remove login-related session data
unset(
    $_SESSION["user_id"],
    $_SESSION["full_name"],
    $_SESSION["role"]
);

// Regenerate session ID
session_regenerate_id(true);

// Display logout success message
$_SESSION["success_msg"] = "You have been logged out successfully.";

// Redirect to login page
header("Location: ../login.php");
exit;

?>
