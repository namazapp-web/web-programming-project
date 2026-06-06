<?php
include('db.php');
session_start();

if(!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM products WHERE id=$id");
$product = $result->fetch_assoc();

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $brand = mysqli_real_escape_string($conn, $_POST['brand']);
    $price = $_POST['price'];
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    
    $conn->query("UPDATE products SET name='$name', brand='$brand', price='$price', description='$desc' WHERE id=$id");
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width: 600px; margin-top: 50px;">
    <h2>Modify Fragrance Entry</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label>Perfume Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
        </div>
        <div class="form-group">
            <label>Brand</label>
            <input type="text" name="brand" value="<?php echo htmlspecialchars($product['brand']); ?>" required>
        </div>
        <div class="form-group">
            <label>Price</label>
            <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4" required><?php echo htmlspecialchars($product['description']); ?></textarea>
        </div>
        <input type="submit" name="update_product" value="Update Fragrance" class="btn">
        <a href="dashboard.php" style="color: #aaa; margin-left: 15px;">Cancel</a>
    </form>
</div>
</body>
</html>