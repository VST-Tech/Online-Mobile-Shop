<?php
session_start();

// Database Connection
$conn = new mysqli("localhost", "root", "", "mobile_shop");

// Check Connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// Login Process
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM mobile WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        // Verify Password
        if (password_verify($password, $row['password'])) {

            $_SESSION['id'] = $row['id'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['email'] = $row['email'];

            header("Location: Home.php");
            exit();

        } else {

            echo "<script>alert('Wrong Password');</script>";

        }

    } else {

        echo "<script>alert('Email not found');</script>";

    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/lo.css">
</head>
<body>
     <header>
        <img src="image/02.png" alt="Online Mobile Shop Logo">
        <input type="text" placeholder="Search for products...">
        <button type="submit">Search</button>
        <div class="dropdown">
            <button class="dropbtn">Account</button>
            <div class="dropdown-content">
                <h1>New Account Create</h1>
                <a href="profile.php">Profile</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
        <div class="dropdown">
            <button class="dropbtn">Cart</button>
        </div>
    </header>
    <main>

<div class="login-container">

    <h2>Login</h2>

    <form action="" method="POST">

        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Enter your email" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>
        </div>

        <button type="submit" class="login-btn">
            Login
        </button>

        <div class="extra-links">
            <p><a href="#">Forgot Password?</a></p>
            <p><a href="signup.php">Create Account</a></p>
        </div>

    </form>

</div>
    </main>
  <footer>
        <div><a href="About.php">About</a></div>
        <div><a href="Contect.php">Contect US</a></div>
        <div><a href="Help.php">Help</a></div>
        <div><a href="Feedback.php">Feedback</a></div>
         <p>&copy; 2025 Online Mobile Shop. All Rights Reserved.</p>
  </footer>

</body>
</html>