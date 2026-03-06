<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "register");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['Sumbit'])) { // matches your HTML button

    $username = trim($_POST['Username']);
    $email    = trim($_POST['E-mail']);
    $password = trim($_POST['Password']);             // remove extra spaces



    // Hash both passwords
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert into database including confirm password
    $stmt = $conn->prepare(
        "INSERT INTO foorm (`Username`, `E-mail`, `Password`) VALUES (?, ?, ?)"
    );
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("sss", $username, $email, $hashed_password);

    if ($stmt->execute()) {
        echo "Registration successful! <a href='login.html'>Login here</a>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
