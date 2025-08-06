<?php
// Create connection
$conn = new mysqli("localhost", "root", "root", "hospital");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get user input
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepare and execute query
    $sql = "SELECT * FROM doctor WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Credentials are correct
        session_start();
        $_SESSION['username'] = $username; // Store username in session
        header("Location: doctordashboard.php");
        exit();
    } else {
        // Credentials are incorrect
        echo "Invalid username or password.";
    }

    $stmt->close();
}

$conn->close();
?>
