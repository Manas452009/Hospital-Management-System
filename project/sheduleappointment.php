<?php
// Start session to validate patient login
session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: patientlogin.php');
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "root", "hospital");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Fetch the list of available doctors
$sql = "SELECT username FROM doctor";
$result = $conn->query($sql);

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $doctor_username = $_POST['doctor_username'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $patient_username = $_SESSION['username'];

    // Insert appointment into the database
    $sql_insert = "INSERT INTO appointments (patient_username, doctor_username, appointment_date, appointment_time, status) 
                   VALUES (?, ?, ?, ?, 'Pending')";
    $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->bind_param("ssss", $patient_username, $doctor_username, $appointment_date, $appointment_time);

    if ($stmt_insert->execute()) {
        echo "<p>Appointment scheduled successfully!</p>";
    } else {
        echo "<p>Error scheduling appointment: " . $stmt_insert->error . "</p>";
    }

    // Close the prepared statement
    $stmt_insert->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Appointment</title>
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
            width: 50%;
            margin: 20px auto;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #4CAF50;
            font-size: 24px;
            margin-bottom: 20px;
        }

        label {
            font-size: 18px;
            margin-bottom: 10px;
            display: block;
        }

        input[type="text"], input[type="date"], input[type="time"], select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .btn {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin-top: 20px;
        }

        .btn:hover {
            background-color: #45a049;
        }

        .error {
            color: red;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Schedule an Appointment</h1>
    </div>
    <div class="container">
        <h2>Fill in the details below</h2>

        <form action="sheduleappointment.php" method="POST">
            <!-- Doctor Selection -->
            <label for="doctor_username">Select Doctor:</label>
            <select name="doctor_username" id="doctor_username" required>
                <option value="">Select a doctor</option>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <option value="<?php echo $row['username']; ?>"><?php echo $row['username']; ?></option>
                <?php } ?>
            </select>

            <!-- Appointment Date -->
            <label for="appointment_date">Appointment Date:</label>
            <input type="date" name="appointment_date" required>

            <!-- Appointment Time -->
            <label for="appointment_time">Appointment Time:</label>
            <input type="time" name="appointment_time" required>

            <button type="submit" class="btn">Schedule Appointment</button>
        </form>

        <a href="patientdashboard.php" class="btn">Back to Dashboard</a>
    </div>
</body>
</html>
