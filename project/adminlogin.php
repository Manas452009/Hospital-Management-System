<?php

// Create connection
$conn = new mysqli("localhost", "root", "root", "hospital");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user input
$username = $_POST['username'];
$password = $_POST['password'];

// Prepare and execute query
$sql = "SELECT * FROM admin WHERE username = ? AND password = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $password);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Credentials are correct
    header("Location: admindashboard.html");
    exit();
} else {
    // Credentials are incorrect
    echo "Invalid username or password.";
}

$stmt->close();
$conn->close();
?>