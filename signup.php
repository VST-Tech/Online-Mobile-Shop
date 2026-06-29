<?php
$conn = new mysqli("localhost", "root", "", "mobile_shop");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($password != $confirm) {

        echo "<script>alert('Password does not match');</script>";

    } else {

        // Check email
        $check = $conn->query("SELECT * FROM mobile WHERE email='$email'");

        if ($check->num_rows > 0) {

            echo "<script>alert('Email already exists');</script>";

        } else {

            // Encrypt password
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO mobile (name, email, password, c_password)
                    VALUES ('$fullname', '$email', '$hash', '$hash')";

            if ($conn->query($sql)) {

                echo "<script>
                alert('Account Created Successfully');
                window.location='login.php';
                </script>";

            } else {

                echo "Error: " . $conn->error;
            }
        }
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/signup.css">
    <title>Online-Mobile-Shop</title>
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
    <div class="signup-container">
        <h2>Create Account</h2>

        <form action="" method="post">

            <div class="input-group">
                <label>Full Name</label>
                <input type="text" name="fullname" placeholder="Enter your name" required>
            </div>

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Create password" required>
            </div>

            <div class="input-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" placeholder="Confirm password" required>
            </div>

            <button type="submit" class="signup-btn">
                Create Account
            </button>

            <div class="login-link">
                <p>
                    Already have an account?
                    <a href="login.php">Login</a>
                </p>
            </div>

        </form>
    </div>
</main>
       <footer>
        <div><a href="#">About</a></div>
        <div><a href="#">Contect US</a></div>
        <div><a href="#">Help</a></div>
        <div><a href="#">Feedback</a></div>
         <p>&copy; 2025 Online Mobile Shop. All Rights Reserved.</p>
       </footer>
</body>
</html>