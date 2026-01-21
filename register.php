<?php
// backend/register.php

$host = "localhost";
$user = "root";
$password = ""; // Default password for XAMPP is empty
$database = "event_portal";

// Connect to database
$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = $_POST['name'];
$roll = $_POST['roll'];
$email = $_POST['email'];
$event = $_POST['event'];

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO registrations (name, roll, email, event) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $roll, $email, $event);

if ($stmt->execute()) {
    echo "<h2>✅ Registration Successful!</h2><a href='../index.html'>Go back to Home</a>";
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
