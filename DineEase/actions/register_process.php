<?php

session_start();

require_once "../config/db.php";

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../register.php");
    exit;
}

// 1. Receive form data
$fullName = trim($_POST["full_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirm_password"] ?? "";

// Preserve input values on the page if registration fails
$_SESSION["old_full_name"] = $fullName;
$_SESSION["old_email"] = $email;
$_SESSION["old_phone"] = $phone;

// 2. Validate required fields
if (
    empty($fullName) ||
    empty($email) ||
    empty($phone) ||
    empty($password) ||
    empty($confirmPassword)
) {
    $_SESSION["error_msg"] = "Please fill in all required fields.";

    header("Location: ../register.php");
    exit;
}

// 3. Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION["error_msg"] = "Please enter a valid email address.";

    header("Location: ../register.php");
    exit;
}

// 4. Validate password length
if (strlen($password) < 8) {
    $_SESSION["error_msg"] = "Password must contain at least 8 characters.";

    header("Location: ../register.php");
    exit;
}

// 5. Confirm password
if ($password !== $confirmPassword) {
    $_SESSION["error_msg"] = "Passwords do not match.";

    header("Location: ../register.php");
    exit;
}

try {

    // 6. Check whether email already exists
    $checkEmail = $conn->prepare(
        "SELECT user_id FROM users WHERE email = ?"
    );

    $checkEmail->bind_param("s", $email);

    $checkEmail->execute();
    $checkEmail->store_result();

    if ($checkEmail->num_rows > 0) {

        $_SESSION["error_msg"] = "This email is already registered.";

        $checkEmail->close();

        header("Location: ../register.php");
        exit;
    }

    $checkEmail->close();

    // 7. Hash password before storing
    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // 8. Insert new customer into database
    $sql = "INSERT INTO users (name, email, password, phone)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssss",
        $fullName,
        $email,
        $hashedPassword,
        $phone
    );

    $stmt->execute();

    // 9. Registration successful
    unset(
        $_SESSION["old_full_name"],
        $_SESSION["old_email"],
        $_SESSION["old_phone"]
    );

    $_SESSION["success_msg"] = "Registration successful! You can now login.";

    $stmt->close();

    header("Location: ../login.php");
    exit;

} catch (mysqli_sql_exception $e) {

    error_log($e->getMessage());

    $_SESSION["error_msg"] = "Registration failed. Please try again.";

    header("Location: ../register.php");
    exit;

}

?>
