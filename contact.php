<?php 
include('db.php'); 
$msg = "";
$selected_product = isset($_GET['product_id']) ? $_GET['product_id'] : '';

if($_SERVER["REQUEST METHOD"] == "POST" || isset($_POST['submit_inquiry'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $p_id = !empty($_POST['product_id']) ? $_POST['product_id'] : 'NULL';
    
    $query = "INSERT INTO inquiries (customer_name, email, message, product_id) VALUES ('$name', '$email', '$message', $p_id)";
    if($conn->query($query)) {
        $msg = "Thank you! Your luxury consultation inquiry has been recorded.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us | Syed Haidar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>CONTACT FRAGRANCE HOUSE</h1>
    <nav><a href="index.php">Home</a> | <a href="about.php">About Us</a> | <a href="contact.php">Contact</a></nav>
</header>
<div class="container" style="max-width: 600px;">
    <h2>Inquiry Form</h2>
    <?php if($msg != "") echo "<p style='color: #d4af37;'>$msg</p>"; ?>
    <form method="POST" action="">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Select Perfume Interest (Optional)</label>
            <select name="product_id">
                <option value="">General Inquiry</option>
                <?php 
                $prods = $conn->query("SELECT id, name FROM products");
                while($p = $prods->fetch_assoc()) {
                    $selected = ($p['id'] == $selected_product) ? "selected" : "";
                    echo "<option value='".$p['id']."' $selected>".$p['name']."</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-group">
            <label>Message</label>
            <textarea name="message" rows="5" required></textarea>
        </div>
        <input type="submit" name="submit_inquiry" value="Send Message" class="btn">
    </form>
</div>
</body>
</html>