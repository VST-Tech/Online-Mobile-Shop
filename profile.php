<?php
session_start();

$conn = new mysqli("localhost","root","","mobile_shop");

if($conn->connect_error){
    die("Connection Failed: ".$conn->connect_error);
}

// Login check
if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit();
}

$id = $_SESSION['id'];

$sql = "SELECT * FROM mobile WHERE id='$id'";
$result = $conn->query($sql);

$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Profile</title>
<link rel="stylesheet" href="css/p.css">
</head>
<body>

<header>
    <h1>My Profile</h1>
</header>
<main>
<div class="avatar">
    <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
</div>

<h2><?php echo $user['name']; ?></h2>

<p>Email : <?php echo $user['email']; ?></p>
</main>

</body>
</html>