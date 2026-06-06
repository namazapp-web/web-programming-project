<?php 
include('db.php'); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SYED HAIDAR | Luxury Fragrance House</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .product-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 30px; }
        .product-card { background: #1a1a1a; border: 1px solid #333; padding: 20px; text-align: center; }
        .product-card h3 { color: #d4af37; margin: 10px 0; }
        .price { color: #fff; font-weight: bold; margin-bottom: 15px; }
    </style>
</head>
<body>

<header>
    <h1>SYED HAIDAR FRAGRANCES</h1>
    <p style="letter-spacing: 2px; color:#aaa; font-size:12px;">AHDAR & ROYAL FUSION</p>
    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="contact.php">Contact</a>
        <a href="login.php" style="border: 1px solid #d4af37; padding: 5px 10px;">Admin Panel</a>
    </nav>
</header>

<div class="container">
    <h2>Our Premium Collection</h2>
    <hr style="border-color: #d4af37;">
    
    <div class="product-grid">
        <?php
        $result = $conn->query("SELECT * FROM products");
        if($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<div class='product-card'>";
                echo "<h3>" . htmlspecialchars($row['name']) . "</h3>";
                echo "<p style='color:#888; font-size:14px;'>" . htmlspecialchars($row['brand']) . "</p>";
                echo "<p>" . htmlspecialchars($row['description']) . "</p>";
                echo "<div class='price'>Rs. " . number_format($row['price'], 2) . "</div>";
                echo "<a href='contact.php?product_id=".$row['id']."' class='btn'>Inquire Now</a>";
                echo "</div>";
            }
        } else {
            echo "<p>No fragrances available at the moment.</p>";
        }
        ?>
    </div>
</div>

</body>
</html>