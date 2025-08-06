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

// Initialize variables
$prescriptions = [];
$error = '';
$patient_name = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_name = $_POST['patient_name'];

    // Fetch prescriptions for the specified patient
    $sql = "SELECT doctor_username, diseases, medicines, age, weight, health_notes 
            FROM prescriptions 
            WHERE patient_username = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $patient_name);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $prescriptions = $result->fetch_all(MYSQLI_ASSOC);
        } else {
            $error = "No prescriptions found for the specified patient.";
        }
        $stmt->close();
    } else {
        $error = "Failed to prepare the SQL statement.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Patient Prescriptions</title>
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

        .form-group {
            margin-bottom: 20px;
            text-align: center;
        }

        label {
            font-size: 18px;
            color: #555;
        }

        input[type="text"] {
            width: 50%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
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

        .error {
            color: #f44336;
            text-align: center;
            margin-top: 20px;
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
    </style>
</head>
<body>
    <div class="header">
        <h1>View Patient Prescriptions</h1>
    </div>
    <div class="container">
        <h2>Search Prescriptions</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label for="patient_name">Patient Name:</label><br>
                <input type="text" id="patient_name" name="patient_name" value="<?php echo htmlspecialchars($patient_name); ?>" required>
            </div>
            <div class="form-group">
                <input type="submit" value="Search">
            </div>
        </form>
        <a href="doctordashboard.php" class="btn">Back to Dashboard</a>
        <?php if ($error): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php elseif (!empty($prescriptions)): ?>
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
                    <?php foreach ($prescriptions as $prescription): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($prescription['doctor_username']); ?></td>
                            <td><?php echo htmlspecialchars($prescription['diseases']); ?></td>
                            <td><?php echo htmlspecialchars($prescription['medicines']); ?></td>
                            <td><?php echo htmlspecialchars($prescription['age']); ?></td>
                            <td><?php echo htmlspecialchars($prescription['weight']); ?> kg</td>
                            <td><?php echo htmlspecialchars($prescription['health_notes']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
