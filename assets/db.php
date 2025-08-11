<?php
$host = "localhost";       // Database host (usually localhost)
$user = "root";            // Default user for XAMPP
$pass = "";                // No password by default
$dbname = "sorridi"; // Replace with your DB name

// Create connection
$con = mysqli_connect($host, $user, $pass, $dbname);

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Optional: Success message
// echo "Connected successfully!";
?>
