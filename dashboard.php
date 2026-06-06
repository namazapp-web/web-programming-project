<?php
include('db.php');
session_start();

// Authentication Guard
if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// 1. DELETE Operation
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM products WHERE id=$id");
    header("Location: dashboard.php");
}

// 2. CREATE Operation
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $brand = mysqli_real_escape_string($conn, $_POST['brand']);
    $price = $_POST['price'];
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    
    $conn->query("INSERT INTO products (name, brand, price, description) VALUES ('$name', '$brand', '$price', '$desc')");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Fragrance House</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>ADMIN CONTROL PANEL</h1>
    <p>Logged in as: <?php echo $_SESSION['admin']; ?> | <a href="logout.php" style="color:red;">Logout</a></p>
</header>

<div class="container">
    <div style="background-color: #1a1a1a; padding: 20px; border: 1px solid #d4af37; margin-bottom: 40px;">
        <h3>Add New Fragrance</h3>
        <form method="POST" action="">
            <div class="form-group">
                <label>Perfume Name</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Brand (e.g., AHDAR, ROYAL FUSION)</label>
                <input type="text" name="brand" required>
            </div>
            <div class="form-group">
                <label>Price (PKR)</label>
                <input type="number" step="0.01" name="price" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="3" required></textarea>
            </div>
            <input type="submit" name="add_product" value="Save Fragrance" class="btn">
        </form>
    </div>

    <h3>Current Inventory Management</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Brand</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = $conn->query("SELECT * FROM products");
            while($row = $res->fetch_assoc()) {
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['name']."</td>";
                echo "<td>".$row['brand']."</td>";
                echo "<td>Rs. ".number_format($row['price'],2)."</td>";
                echo "<td>
                        <a href='edit.php?id=".$row['id']."' class='btn' style='padding:5px 10px;'>Edit</a> 
                        <a href='dashboard.php?delete=".$row['id']."' class='btn btn-danger' style='padding:5px 10px;' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                      </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>