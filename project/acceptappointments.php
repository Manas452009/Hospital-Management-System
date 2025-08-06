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

// Fetch pending appointments for the logged-in doctor
$doctor_username = $_SESSION['username'];
$sql_appointments = "SELECT id, patient_username, appointment_date, appointment_time 
                     FROM appointments 
                     WHERE doctor_username = ? AND status = 'Pending'";
$stmt_appointments = $conn->prepare($sql_appointments);
$stmt_appointments->bind_param("s", $doctor_username);
$stmt_appointments->execute();
$appointments = $stmt_appointments->get_result();

// Check if the form was submitted to accept an appointment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['appointment_id'])) {
    $appointment_id = $_POST['appointment_id'];

    // Update the appointment's status to 'Accepted'
    $sql_accept = "UPDATE appointments SET status = 'Accepted' WHERE id = ? AND doctor_username = ?";
    $stmt_accept = $conn->prepare($sql_accept);
    $stmt_accept->bind_param("is", $appointment_id, $doctor_username);

    if ($stmt_accept->execute()) {
        echo "<p>Appointment accepted successfully!</p>";
    } else {
        echo "<p>Error accepting appointment: " . $stmt_accept->error . "</p>";
    }

    $stmt_accept->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accept Appointments</title>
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
            width: 80%;
            margin: 40px auto;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #4CAF50;
            font-size: 24px;
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th, td {
            text-align: left;
            padding: 12px;
            border: 1px solid #ddd;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .btn {
            padding: 10px 15px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #45a049;
        }

        .back {
            margin-top: 20px;
            display: inline-block;
            background-color: #f44336;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
        }

        .back:hover {
            background-color: #d32f2f;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Accept Appointments</h1>
    </div>
    <div class="container">
        <h2>Pending Appointments</h2>
        <form method="POST" action="acceptappointments.php">
            <table>
                <thead>
                    <tr>
                        <th>Appointment ID</th>
                        <th>Patient Username</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $appointments->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                            <td><?php echo htmlspecialchars($row['patient_username']); ?></td>
                            <td><?php echo htmlspecialchars($row['appointment_date']); ?></td>
                            <td><?php echo htmlspecialchars($row['appointment_time']); ?></td>
                            <td>
                                <button class="btn" type="submit" name="appointment_id" value="<?php echo $row['id']; ?>">
                                    Accept
                                </button>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </form>
        <a href="doctordashboard.php" class="back">Back to Dashboard</a>
    </div>
</body>
</html>
