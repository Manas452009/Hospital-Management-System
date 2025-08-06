<?php
// Start session to validate patient login
session_start();

// Check if the patient is logged in
if (!isset($_SESSION['username'])) {
    header('Location: patientlogin.php');
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "root", "hospital");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['appointment_id'])) {
    // Get the appointment ID and the logged-in patient's username
    $appointment_id = $_POST['appointment_id'];
    $patient_username = $_SESSION['username'];

    // Delete the appointment only if it belongs to the logged-in patient
    $sql_delete = "DELETE FROM appointments WHERE id = ? AND patient_username = ?";
    $stmt_delete = $conn->prepare($sql_delete);
    $stmt_delete->bind_param("is", $appointment_id, $patient_username);

    if ($stmt_delete->execute()) {
        if ($stmt_delete->affected_rows > 0) {
            echo "<p>Appointment deleted successfully!</p>";
        } else {
            echo "<p>No appointment found with the given ID for your account.</p>";
        }
    } else {
        echo "<p>Error deleting appointment: " . $stmt_delete->error . "</p>";
    }

    $stmt_delete->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Appointment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fc;
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: #f44336;
            color: white;
            text-align: center;
            padding: 20px;
        }

        .container {
            width: 40%;
            margin: 40px auto;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #f44336;
            font-size: 24px;
            text-align: center;
            margin-bottom: 20px;
        }

        form {
            text-align: center;
        }

        input[type="number"] {
            width: 80%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        button {
            padding: 10px 20px;
            background-color: #f44336;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #d32f2f;
        }

        .back {
            margin-top: 20px;
            display: inline-block;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
        }

        .back:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Delete Appointment</h1>
    </div>
    <div class="container">
        <h2>Enter Appointment ID to Delete</h2>
        <form method="POST" action="deleteappointment.php">
            <input type="number" name="appointment_id" placeholder="Appointment ID" required>
            <button type="submit">Delete Appointment</button>
        </form>
        <a href="patientdashboard.php" class="back">Back to Dashboard</a>
    </div>
</body>
</html>
