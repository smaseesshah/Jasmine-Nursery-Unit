<?php
// db.php

// XAMPP default MySQL connection settings
$host     = 'localhost';
$username = 'root';
$password = '';
$database = 'jasmine_nursery';

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die('Connection failed: ' . mysqli_connect_error());
}

// Optional: set character set to UTF-8
mysqli_set_charset($conn, 'utf8mb4');
?>
