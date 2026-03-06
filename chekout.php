<?php
// === DATABASE CONNECTION ===
$servername = "localhost";
$username = "root";     
$password = "";         
$dbname = "orders";     

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// === GET POST DATA ===
$customer_name = $_POST['customer_name'] ?? '';
$customer_email = $_POST['customer_email'] ?? '';
$customer_address = $_POST['customer_address'] ?? '';
$cart = json_decode($_POST['cart'], true) ?? [];

// Save each cart item to DB
if(!empty($cart)){
    foreach($cart as $item){
        $stmt = $conn->prepare("INSERT INTO orders (product_name, price, quantity, total, customer_name, customer_email, customer_address) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $total = $item['price'] * $item['quantity'];
        $stmt->bind_param("iiidsss", $item['name'], $item['price'], $item['quantity'], $total, $customer_name, $customer_email, $customer_address);
        $stmt->execute();
    }
    $stmt->close();
}

// Close connection
$conn->close();

// Clear cart and redirect
echo "<script>
    alert('Order confirmed! Thank you for shopping with us.');
    localStorage.removeItem('cart');
    window.location.href='index.html';
</script>";
?>