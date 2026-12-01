<?php
// Database connection file
// These are the default settings in XAMPP
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "restaurant_db";

// connect to MySQL
$conn = mysqli_connect($servername, $username, $password, $dbname);

// stop the page if the connection fails
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
