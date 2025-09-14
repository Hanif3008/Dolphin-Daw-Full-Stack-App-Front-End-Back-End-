<?php
// Koneksi ke database MySQL
$servername = "localhost";
$username = "root";    // Default XAMPP
$password = "";        // Default XAMPP (kosong)
$database = "db_dolphindaw";  // Nama database lu

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8 untuk support karakter khusus
$conn->set_charset("utf8");