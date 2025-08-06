<?php

// Start session to validate doctor login
session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: doctorlogin.php');
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "root", "hospital");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Fetch doctor details
$doctor_username = $_SESSION['username'];
$sql = "SELECT * FROM doctor WHERE username = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare statement failed: " . $conn->error);
}

// Bind parameters
$stmt->bind_param("s", $doctor_username); // Use 's' for string binding
$stmt->execute();
$result = $stmt->get_result();
$doctor = $result->fetch_assoc();

if (!$doctor) {
    die("Doctor not found in the database.");
}

// Fetch pending appointments
$sql_appointments = "SELECT id,patient_username, appointment_date, appointment_time 
                     FROM appointments 
                     WHERE doctor_username = ? AND status = 'Pending'";
$stmt_appointments = $conn->prepare($sql_appointments);

if (!$stmt_appointments) {
    die("Prepare statement failed for appointments: " . $conn->error);
}

// Assuming `doctor_id` is stored in the doctor table and matches the appointments table
$doctor_username = $doctor['username'];
$stmt_appointments->bind_param("s", $doctor_username);
$stmt_appointments->execute();
$appointments = $stmt_appointments->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard</title>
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

        .header h1 {
            margin: 0;
        }

        .container {
            width: 80%;
            margin: 20px auto;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .section {
            margin-bottom: 20px;
        }

        h2 {
            color: #4CAF50;
            font-size: 24px;
            margin-bottom: 10px;
        }

        p {
            font-size: 18px;
            line-height: 1.6;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .table-container {
            margin-top: 20px;
        }

        .btn {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin-top: 10px;
        }

        .btn:hover {
            background-color: #45a049;
        }
        .navbar {
            background-color: #333;
            overflow: hidden;
        }

        .navbar a {
            float: left;
            display: block;
            color: white;
            text-align: center;
            padding: 14px 16px;
            text-decoration: none;

        }

        .dropdown {
            float: left;
            overflow: hidden;
        }

        .dropdown .dropbtn {
            font-size: 16px;    
            border: none;
            outline: none;
            color: white;
            padding: 14px 16px;
            background-color: inherit;
            font-family: inherit;
            margin: 0;
        }

        .navbar a:hover, .dropdown:hover .dropbtn {
            background-color: red;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color:   
 #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
        }

        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            text-align: left;
        }

        .dropdown-content a:hover {background-color: #f1f1f1}

        .dropdown:hover .dropdown-content {
            display: block;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Welcome, Dr. <?php echo htmlspecialchars($doctor['username']); ?></h1>
    </div>
    <div class="navbar">
        <a href="#">Home</a>
        <div class="dropdown">
            <button class="dropbtn">Account</button>
            <div class="dropdown-content">
                <br>
                <a href="viewprescription.php">Check Reports</a>
                
            </div>
        </div>
        <a href="logout.php">Logout</a>
    </div>
    <div class="container">
        <!-- Doctor's Details -->
        <div class="section">
            <h2>My Details</h2>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($doctor['username']); ?></p>
            <p><strong>Specialization:</strong> <?php echo htmlspecialchars($doctor['specialization']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($doctor['email']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($doctor['phone']); ?></p>
        </div>

        <!-- Pending Appointments -->
        <div class="section table-container">
            <h2>Pending Appointments</h2>
            <table>
                <thead>
                    <tr>
                        <th>Appointment id</th>
                        <th>Patient Name</th>
                        <th>Appointment Date</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $appointments->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                            <td><?php echo htmlspecialchars($row['patient_username']); ?></td>
                            <td><?php echo htmlspecialchars($row['appointment_date']); ?></td>
                            <td><?php echo htmlspecialchars($row['appointment_time']); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <!-- Buttons -->
        <a href="acceptappointments.php" class="btn">Accept Appointments</a>
        <a href="createprescription.php" class="btn">Create Reports</a>
    </div>
</body>
</html>
<?php
$stmt->close();
$stmt_appointments->close();
$conn->close();
?>
