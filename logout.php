<?php
session_start();

// Remove all session variables
session_unset();

// Destroy the session
session_destroy();

// Redirect to index page
header("Location: index.php");   // Agar aapki home file Home.php hai to Home.php likhen
exit();
?>