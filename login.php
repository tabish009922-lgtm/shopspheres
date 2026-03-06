<?php
<?php
include 'connect.php';
?>

$email = trim($_POST['E-mail']);
$password = trim($_POST['Password']);
//Database connection here
$conn = new mysqli("localhost", "root", "", "register");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

else {
    $stmt = $conn->prepare("SELECT * FROM foorm WHERE `E-mail` = ?");
    if (!$stmt) {
    die("Prepare failed: " . $conn->error);}
}
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        var_dump($data);  // debugging
if ($data) {
    // Use password_verify because password in DB is hashed
    if (password_verify($password, $data['Password'])) {
        header("Location: home.html");
        exit();
    } else {
        echo "<h2>Invalid Email or password</h2>";
    }

    } 
    else {
        echo "<h2>Invalid Email or password</h2>";
    }
}
