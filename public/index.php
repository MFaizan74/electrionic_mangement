<?php
// ===============================
// Database connection
// ===============================
include '../config/db.php';

$message = "";

// ===============================
// Insert product
// ===============================
if (isset($_POST['submit'])) {

    $product_name = $_POST['product_name'];
    $price        = $_POST['price'];
    $stock        = $_POST['stock'];
    $category_id  = $_POST['category_id'];

    $sql = "INSERT INTO products (product_name, price, stock, category_id)
            VALUES ('$product_name', '$price', '$stock', '$category_id')";

    if (mysqli_query($conn, $sql)) {
        $message = "Product added successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

// ===============================
// Fetch products
// ===============================
$sql_fetch = "SELECT * FROM products";
$result = mysqli_query($conn, $sql_fetch);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Management</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 90%; margin-top: 20px; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 8px; }
        input { margin: 5px; padding: 6px; }
        .message { color: green; }
    </style>
</head>
<body>

<h2>Product Management</h2>

<?php if ($message != "") echo "<p class='message'>$message</p>"; ?>

<!-- ===============================
     Add Product Form
================================ -->
<form method="POST">
    <input type="text" name="product_name" placeholder="Product Name" required>
    <input type="number" name="price" placeholder="Price" required>
    <input type="number" name="stock" placeholder="Stock" required>
    <input type="number" name="category_id" placeholder="Category ID" required>
    <input type="submit" name="submit" value="Add Product">
</form>

<!-- ===============================
     Display Products
================================ -->
<table>
    <tr>
        <th>ID</th>
        <th>Product Name</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Category ID</th>
    </tr>

    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['product_id']}</td>
                    <td>{$row['product_name']}</td>
                    <td>{$row['price']}</td>
                    <td>{$row['stock']}</td>
                    <td>{$row['category_id']}</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No products found</td></tr>";
    }
    ?>
</table>

</body>
</html>