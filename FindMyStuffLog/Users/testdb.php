<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Test connection
$conn = new mysqli("localhost", "root", "", "findmystufflog");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "✅ Connected to database<br>";

// Test insert
$sql = "INSERT INTO users (student_id, name, email, course, year_level, date_created) 
        VALUES ('TEST123', 'Test User', 'test@example.com', 'Test Course', '1', NOW())";

if ($conn->query($sql) === TRUE) {
    echo "✅ Test insert successful";
} else {
    echo "❌ Error: " . $conn->error;
}

$conn->close();
?>
