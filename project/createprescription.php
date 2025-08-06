<?php
// Start session to validate doctor login
session_start();

// Check if the doctor is logged in
if (!isset($_SESSION['username'])) {
    header('Location: doctorlogin.php');
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "root", "hospital");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Variables to hold form data and errors
$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_username = $_POST['patient_username'];
    $diseases = $_POST['diseases'];
    $medicines = $_POST['medicines'];
    $age = $_POST['age'];
    $weight = $_POST['weight'];
    $health_notes = $_POST['health_notes'];

    // Check if the patient exists in the database
    $sql_check_patient = "SELECT * FROM patient WHERE username = ?";
    $stmt_check_patient = $conn->prepare($sql_check_patient);
    $stmt_check_patient->bind_param("s", $patient_username);
    $stmt_check_patient->execute();
    $result_patient = $stmt_check_patient->get_result();

    if ($result_patient->num_rows > 0) {
        // Insert or update prescription in the database
        $sql_prescription = "INSERT INTO prescriptions (patient_username, doctor_username, diseases, medicines, age, weight, health_notes) 
                             VALUES (?, ?, ?, ?, ?, ?, ?)
                             ON DUPLICATE KEY UPDATE 
                             diseases = VALUES(diseases),
                             medicines = VALUES(medicines),
                             age = VALUES(age),
                             weight = VALUES(weight),
                             health_notes = VALUES(health_notes)";
        $stmt_prescription = $conn->prepare($sql_prescription);
        $doctor_username = $_SESSION['username'];
        $stmt_prescription->bind_param("ssssdds", $patient_username, $doctor_username, $diseases, $medicines, $age, $weight, $health_notes);

        if ($stmt_prescription->execute()) {
            $success = "Prescription saved successfully!";
        } else {
            $error = "Error saving prescription: " . $stmt_prescription->error;
        }

        $stmt_prescription->close();
    } else {
        $error = "Patient not found in the database.";
    }

    $stmt_check_patient->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create/Edit Prescription</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fc;
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: #4CAF50;
            color: white;
            text-align: center;
            padding: 20px;
        }

        .container {
            width: 60%;
            margin: 40px auto;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #4CAF50;
            text-align: center;
        }

        form {
            margin-top: 20px;
        }

        input, textarea, button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        button {
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
            border: none;
        }

        button:hover {
            background-color: #45a049;
        }

        .message {
            padding: 10px;
            margin-top: 10px;
            border-radius: 5px;
        }

        .error {
            background-color: #f44336;
            color: white;
        }

        .success {
            background-color: #4CAF50;
            color: white;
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
        <h1>Create/Edit Prescription</h1>
    </div>
    <div class="container">
        <h2>Prescription Details</h2>
        <?php if ($error): ?>
            <div class="message error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="message success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <form method="POST" action="createprescription.php">
            <label for="patient_username">Patient Username:</label>
            <input type="text" id="patient_username" name="patient_username" required>

            <label for="diseases">Diseases:</label>
            <textarea id="diseases" name="diseases" rows="3" required></textarea>

            <label for="medicines">Medicines:</label>
            <textarea id="medicines" name="medicines" rows="3" required></textarea>

            <label for="age">Age:</label>
            <input type="number" id="age" name="age" required>

            <label for="weight">Weight (kg):</label>
            <input type="number" id="weight" name="weight" required>

            <label for="health_notes">Additional Health Notes:</label>
            <textarea id="health_notes" name="health_notes" rows="4"></textarea>

            <button type="submit">Save Prescription</button>
        </form>
        <a href="doctordashboard.php" class="back">Back to Dashboard</a>
    </div>
</body>
</html>
