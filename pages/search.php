<?php
// Include database connection
include ("../config.php"); // This should connect to your DB: $conn = mysqli_connect(...);

// If a search is submitted
$searchResults = [];
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
   

 $sql = "SELECT pnp.id, pnp.name, pnp.price, p.brand, p.quantity, p.image
        FROM product_name_price AS pnp
        INNER JOIN products AS p ON pnp.id = p.id
        WHERE pnp.name LIKE '%$id%' 
           OR pnp.price LIKE '%$id%' 
           OR p.pnp LIKE '%$id%' 
           OR p.brand LIKE '%$id%'";

$result = $conn->query($sql);

    while ($row = mysqli_fetch_assoc($result)) {
        $searchResults[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Product Search</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { margin-bottom: 20px; }
        input[type="text"] { padding: 8px; width: 250px; }
        button { padding: 8px 12px; }
        .product { border: 1px solid #ccc; padding: 10px; margin-bottom: 10px; }
    </style>
</head>
<body>

<h1>Search Products</h1>

<!-- Search Form -->
<form method="GET" action="">
    <input type="text" name="id" placeholder="Search for products..." 
           value="<?php echo isset($_GET['id']) ? htmlspecialchars($_GET['id']) : ''; ?>" required>
    <button type="submit">Search</button>
</form>

<!-- Search Results -->
<?php if (isset($_GET['id'])): ?>
    <h2>Results for "<?php echo htmlspecialchars($_GET['id']); ?>"</h2>

    <?php if (count($searchResults) > 0): ?>
        <?php foreach ($searchResults as $product): ?>
            
            <div class="product">
                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
               <img src="http://localhost/bags_store/<?php echo htmlspecialchars($product['image']); ?>" alt="Product Image">
                <p><strong>Price:</strong> $<?php echo htmlspecialchars($product['price']); ?></p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No products found.</p>
    <?php endif; ?>

<?php endif; ?>

</body>
</html>
