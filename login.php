<?php
include('db.php');
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Database se user check karna
    $query = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Password verify karna (Plain text validation for assignment simplicity, password_verify unique password ke liye hota hai)
        if ($password === $user['password']) {
            $_SESSION['admin'] = $username;
            header("Location: dashboard.php"); // Login hone ke baad Dashboard par le jaye ga
            exit();
        } else {
            $error = "Incorrect Password!";
        }
    } else {
        $error = "No Admin found with this username!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AHDAR & ROYAL FUSION - Admin Login</title>
    <style>
        body {
            background-color: #111; /* Matte Black */
            color: #d4af37; /* Gold Accent */
            font-family: 'Georgia', serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-box {
            border: 2px solid #d4af37;
            padding: 40px;
            background-color: #1a1a1a;
            box-shadow: 0px 0px 15px rgba(212, 175, 55, 0.3);
            text-align: center;
            width: 300px;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            background: #222;
            border: 1px solid #d4af37;
            color: #fff;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background-color: #d4af37;
            color: #111;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
        }
        input[type="submit"]:hover {
            background-color: #fff;
            color: #111;
        }
        .error { color: #ff4d4d; margin-bottom: 10px; }
    </style>
</head>
<body>

<div class="login-box">
    <h2>SYED HAIDAR</h2>
    <p style="font-size: 12px; letter-spacing: 2px;">FRAGRANCE HOUSE</p>
    <hr style="border-color: #d4af37;">
    
    <?php if($error != "") { echo "<div class='error'>$error</div>"; } ?>
    
    <form method="POST" action="">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <input type="submit" value="LOGIN">
    </form>
</div>

</body>
</html>