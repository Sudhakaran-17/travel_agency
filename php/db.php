<?php
// PHP Database connection and Auto-Initialization

$host = '127.0.0.1';
$port = '4306'; // Defaulting to 4306 based on previous XAMPP setups
$user = 'root';
$password = '';
$dbname = 'travel_agency';

// Attempt connect to MySQL server without selecting a DB
$conn = new mysqli($host, $user, $password, "", $port);

if ($conn->connect_error) {
    die("Database Connection failed: " . $conn->connect_error . " (If you usually use port 3306, please change \$port in db.php)");
}

// Auto-create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    // Select the database
    $conn->select_db($dbname);
    
    // Auto-create the bookings table
    $tableSql = "CREATE TABLE IF NOT EXISTS bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        destination VARCHAR(100) NOT NULL,
        package VARCHAR(100) NOT NULL,
        date DATE NOT NULL,
        people INT NOT NULL,
        submit_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->query($tableSql);
} else {
    die("Error creating database: " . $conn->error);
}
?>
