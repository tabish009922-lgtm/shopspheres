<?php
$conn = new mysqli("localhost", "root", "", "users2");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$message = "";

// ----------------- REGISTER -----------------
if (isset($_POST['register'])) {
    $username = $_POST['Username'];
    $email = $_POST['E_mail']; // Correct key
    $password = $_POST['Password'];
    $confirm = $_POST['Confirm_Password'];

    if ($password != $confirm) {
        $message = "Passwords do not match!";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users1 (Username, Email, Password) VALUES ('$username','$email','$hash')";
        if ($conn->query($sql)) {
            $message = "Registration Successful!";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}

// ----------------- LOGIN -----------------
if (isset($_POST['login'])) {
    $email = $_POST['E_mail'];
    $password = $_POST['Password'];

    $sql = "SELECT * FROM users1 WHERE Email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['Password'])) {
            header("Location: home.html");
            exit();
        } else {
            $message = "Wrong Password!";
        }
    } else {
        $message = "Email not found!";
    }
}
?>


