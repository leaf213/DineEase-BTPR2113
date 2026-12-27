
<?php

session_start();

require_once "../config/db.php";

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../login.php");
    exit;
}

// Get form data
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

// Preserve email if login fails
$_SESSION["old_email"] = $email;

// Check empty fields
if (empty($email) || empty($password)) {
    $_SESSION["error_msg"] = "Please enter your email and password.";
    header("Location: ../login.php");
    exit;
}

try {

    // Find user by email
    $sql = "SELECT user_id, name, email, password, role
            FROM users
            WHERE email = ?
            LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $stmt->store_result();

    // Check whether the account exists
    if ($stmt->num_rows !== 1) {
        $stmt->close();

        $_SESSION["error_msg"] = "Invalid email or password.";
        header("Location: ../login.php");
        exit;
    }

    // Retrieve user information
    $stmt->bind_result(
        $userId,
        $fullName,
        $dbEmail,
        $hashedPassword,
        $role
    );

    $stmt->fetch();
    $stmt->close();

    // Verify the password
    if (!password_verify($password, $hashedPassword)) {
        $_SESSION["error_msg"] = "Invalid email or password.";
        header("Location: ../login.php");
        exit;
    }

    // Regenerate session ID for security
    session_regenerate_id(true);

    // Store user information in session
    $_SESSION["user_id"] = $userId;
    $_SESSION["full_name"] = $fullName;
    $_SESSION["role"] = $role;

    // Clear old form data
    unset($_SESSION["old_email"]);

    // Redirect according to user role
    if (strtolower($role) === "admin") {
        header("Location: ../dashboard.php");
    } else {
        header("Location: ../index.php");
    }

    exit;

} catch (mysqli_sql_exception $e) {

    error_log($e->getMessage());

    $_SESSION["error_msg"] = "Login failed. Please try again.";
    header("Location: ../login.php");
    exit;
}

?>
