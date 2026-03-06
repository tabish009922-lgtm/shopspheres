<?php
<?php
include 'connect.php';
?>
// Step 1: Database Connection
$conn = mysqli_connect("localhost","root","","order");
if(!$conn){
    die("Connection Failed");
}

// Step 2: Fetch Products
$query = "SELECT * FROM products";
$result = mysqli_query($conn, $query);
?>
<html>
<head>
    <meta charset="UTF-8">
    <title>Women Fashion Hub</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        h1 { color: #333; }
        .products { display: flex; flex-wrap: wrap; gap: 20px; }
        .product { border: 1px solid #ccc; padding: 10px; width: 200px; text-align: center; }
        .product img { width: 100%; }
        button { padding: 5px 10px; margin-top: 5px; cursor: pointer; }
    </style>
</head>
<body>

<h1>Women Fashion Hub</h1>
<h2>Our Products</h2>

<div class="products">
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <div class="product">
            <img src="images/<?php echo $row['product_image']; ?>" alt="<?php echo $row['product_name']; ?>">
            <h3><?php echo $row['product_name']; ?></h3>
            <p>PKR <?php echo $row['product_price']; ?></p>
            <p><?php echo $row['product_description']; ?></p>
        </div>
    <?php } ?>
</div>

</body>
</html>