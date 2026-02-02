<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'patient'){
    header("Location: login.php");
    exit;
}
include 'includes/db.php';
$patient_id = $_SESSION['user_id'];

// Fetch doctors
$doctors = $pdo->prepare("SELECT * FROM users WHERE role='doctor'");
$doctors->execute();
$doctors = $doctors->fetchAll();

// Fetch services
$services = $pdo->prepare("SELECT * FROM services");
$services->execute();
$services = $services->fetchAll();

// Handle form submission
$success = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $doctor_id = $_POST['doctor_id'];
    $service_id = $_POST['service_id'];
    $appointment_date = $_POST['appointment_date'];

    $stmt = $pdo->prepare("INSERT INTO appointments 
        (patient_id, doctor_id, service_id, appointment_date, status) 
        VALUES (?, ?, ?, ?, 'Pending')");
    $stmt->execute([$patient_id, $doctor_id, $service_id, $appointment_date]);
    $success = "Appointment booked successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Appointment - MP Portal</title>
<style>
body {
    margin: 0;
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f5f5f5;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

/* Form Card */
.form-card {
    background: #fff;
    padding: 40px 30px;
    border-radius: 15px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.2);
    width: 400px;
    text-align: center;
}

h2 {
    color: #e60000;
    margin-bottom: 25px;
}

label {
    display: block;
    margin-top: 12px;
    font-weight: bold;
    color: #333;
    text-align: left;
}

select, input {
    width: 100%;
    padding: 10px;
    margin-top: 6px;
    border-radius: 8px;
    border: 1px solid #ccc;
    outline: none;
    font-size: 15px;
}

button, .back-btn {
    width: 100%;        /* Make both buttons same width */
    padding: 12px;
    margin-top: 18px;
    background: #e60000;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 17px;
    font-weight: bold;
    cursor: pointer;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    transition: 0.3s;
}

button:hover, .back-btn:hover {
    background: #b30000;
}

.success {
    text-align: center;
    color: #00aa00;
    font-weight: bold;
    margin-top: 15px;
}
</style>
</head>
<body>

<div class="form-card">
    <h2>Book a New Appointment</h2>

    <?php if($success) echo "<p class='success'>$success</p>"; ?>

    <form method="post">
        <label>Choose Doctor:</label>
        <select name="doctor_id" required>
            <option value="">Select Doctor</option>
            <?php foreach($doctors as $d){ ?>
                <option value="<?= $d['id'] ?>">Dr. <?= htmlspecialchars($d['fullname']) ?></option>
            <?php } ?>
        </select>

        <label>Choose Service:</label>
        <select name="service_id" required>
            <option value="">Select Service</option>
            <?php foreach($services as $s){ ?>
                <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
            <?php } ?>
        </select>

        <label>Appointment Date & Time:</label>
        <input type="datetime-local" name="appointment_date" required>

        <button type="submit">Book Appointment</button>
    </form>

    <!-- Back to Dashboard Button -->
    <a href="dashboard_patient.php" class="back-btn">← Dashboard</a>
</div>

</body>
</html>