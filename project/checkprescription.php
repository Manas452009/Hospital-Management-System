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

// Fetch prescriptions for the logged-in patient
$patient_username = $_SESSION['username'];
$sql = "SELECT doctor_username, diseases, medicines, age, weight, health_notes 
        FROM prescriptions 
        WHERE patient_username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $patient_username);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Prescriptions</title>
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
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        .no-prescriptions {
            text-align: center;
            color: #f44336;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>My Prescriptions</h1>
    </div>
    <div class="container">
        <h2>Prescriptions Details</h2>
        <?php if ($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Doctor</th>
                        <th>Diseases</th>
                        <th>Medicines</th>
                        <th>Age</th>
                        <th>Weight</th>
                        <th>Health Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['doctor_username']); ?></td>
                            <td><?php echo htmlspecialchars($row['diseases']); ?></td>
                            <td><?php echo htmlspecialchars($row['medicines']); ?></td>
                            <td><?php echo htmlspecialchars($row['age']); ?></td>
                            <td><?php echo htmlspecialchars($row['weight']); ?> kg</td>
                            <td><?php echo htmlspecialchars($row['health_notes']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="no-prescriptions">No prescriptions found.</p>
        <?php endif; ?>
    </div>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
