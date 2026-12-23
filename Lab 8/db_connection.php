<?php
$serverName = "localhost";
$username = "root";
$password = "";
$databaseName = "university_db";

$conn = new mysqli($serverName, $username, $password);
if ($conn->connect_error) {
    die("Connection failed: " . htmlspecialchars($conn->connect_error));
}
if (!$conn->query("CREATE DATABASE IF NOT EXISTS `$databaseName`")) {
    die("Database creation failed: " . htmlspecialchars($conn->error));
}
$conn->select_db($databaseName);
$conn->set_charset("utf8mb4");

$createTable = "CREATE TABLE IF NOT EXISTS students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    department VARCHAR(100) NOT NULL,
    cgpa DECIMAL(3,2) NOT NULL
)";
if (!$conn->query($createTable)) {
    die("Table creation failed: " . htmlspecialchars($conn->error));
}
?>
