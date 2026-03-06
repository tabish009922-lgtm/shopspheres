<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "orders"; // apna database name

$conn = new mysqli($servername, $username, $password, $dbname);
if($conn->connect_error){
    die("Connection failed: ".$conn->connect_error);
}

// Get POST data
$customer_name    = $_POST['customer_name'] ?? '';
$customer_email   = $_POST['customer_email'] ?? '';
$customer_address = $_POST['customer_address'] ?? '';
$cart_json        = $_POST['cart'] ?? '';

if(empty($cart_json)){
    die("No cart data received.");
}

$cart = json_decode($cart_json, true);
if(empty($cart)){
    die("No cart data received.");
}

// Insert each product into database
$stmt = $conn->prepare("INSERT INTO orders 
    (product_name, price, quantity, total, customer_name, customer_email, customer_address) 
    VALUES (?, ?, ?, ?, ?, ?, ?)"
);

foreach($cart as $item){
    $total = $item['price'] * $item['quantity'];
    $stmt->bind_param(
        "sdiisss",
        $item['name'],
        $item['price'],
        $item['quantity'],
        $total,
        $customer_name,
        $customer_email,
        $customer_address
    );
    $stmt->execute();
}

$stmt->close();
$conn->close();

// Clear cart and redirect
echo "<script>
    alert('Order confirmed! Thank you for shopping with us.');
    localStorage.removeItem('cart');
    window.location.href='index.html';
</script>";
?>