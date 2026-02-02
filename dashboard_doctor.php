<?php
session_start();

// Redirect if user is not a logged-in doctor
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    header("Location: login.php");
    exit;
}

include 'includes/db.php';
$doctor_id = intval($_SESSION['user_id']);

// Fetch doctor information
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$doctor_id]);
$doctor = $stmt->fetch(PDO::FETCH_ASSOC);

// If doctor not found, logout
if (!$doctor) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

// Fetch total appointments for the doctor
$totalAppts = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id = ?");
$totalAppts->execute([$doctor_id]);
$totalAppts = $totalAppts->fetchColumn();

// Fetch total messages for the doctor
$msgCount = $pdo->prepare("SELECT COUNT(*) FROM messages WHERE receiver_id = ?");
$msgCount->execute([$doctor_id]);
$msgCount = $msgCount->fetchColumn();

// Fetch total pending receipts
$receiptCount = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id = ? AND receipt_status = 'Pending'");
$receiptCount->execute([$doctor_id]);
$receiptCount = $receiptCount->fetchColumn();

// Fetch the next 5 upcoming appointments
$apptStmt = $pdo->prepare("
    SELECT a.*, u.fullname AS patient_name, s.name AS service_name
    FROM appointments a
    JOIN users u ON a.patient_id = u.id
    JOIN services s ON a.service_id = s.id
    WHERE a.doctor_id = ?
    ORDER BY a.appointment_date ASC
    LIMIT 5
");
$apptStmt->execute([$doctor_id]);
$appointments = $apptStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Doctor Dashboard - MediCare Plus</title>
<style>
body {
    margin: 0;
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f9f9f9;
}
.header {
    text-align: center;
    padding: 40px 20px;
    background: white;
    border-bottom: 3px solid #e60000;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.logo {
    width: 100px;
    height: 100px;
    background: #e60000;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 50%;
    margin: 0 auto;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}
.logo span {
    font-size: 60px;
    font-weight: bold;
    color: white;
}
.header h1 {
    margin-top: 15px;
    font-size: 36px;
    color: #e60000;
}
.header p {
    font-size: 20px;
    color: #444;
    margin-top: 5px;
}
.cards {
    max-width: 1000px;
    margin: 40px auto;
    display: flex;
    flex-wrap: wrap;
    gap: 25px;
    justify-content: center;
}
.card {
    padding: 25px;
    width: 260px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    transition: 0.3s;
    color: white;
}
.card:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}
.card h3 {
    margin-bottom: 10px;
}
.card a {
    text-decoration: none;
    display: inline-block;
    margin-top: 12px;
    padding: 10px 18px;
    background: white;
    color: #e60000;
    border-radius: 6px;
    font-weight: bold;
}
.card a:hover {
    background: #f1f1f1;
}
.logout-button {
    text-align: center;
    margin: 40px 0;
}
.logout-button a {
    padding: 10px 30px;
    background: #444;
    color: white;
    font-size: 18px;
    text-decoration: none;
    border-radius: 30px;
}
.logout-button a:hover {
    background: black;
}
table {
    width: 90%;
    margin: 20px auto;
    border-collapse: collapse;
}
th, td {
    padding: 10px;
    border: 1px solid #ddd;
    text-align: left;
}
th {
    background: #e60000;
    color: white;
}
tr:nth-child(even) {
    background: #f9f9f9;
}
</style>
</head>
<body>

<!-- Header Section -->
<div class="header">
    <div class="logo"><span>+</span></div>
    <h1>MediCare Plus</h1>
    <p>Welcome, Dr. <?= htmlspecialchars($doctor['fullname']) ?></p>
</div>

<!-- Summary Cards -->
<div class="cards">
    <div class="card" style="background:#ff6666;">
        <h3>Total Appointments</h3>
        <p><?= $totalAppts ?> appointments</p>
    </div>
    <div class="card" style="background:#3399ff;">
        <h3>Messages</h3>
        <p><?= ($msgCount > 0) ? "$msgCount new messages" : "No new messages" ?></p>
        <a href="chat.php">Open</a>
    </div>
    <div class="card" style="background:#ffcc33;">
        <h3>Pending Receipts</h3>
        <p><?= ($receiptCount > 0) ? "$receiptCount pending" : "No pending receipts" ?></p>
        <a href="confirm_receipts.php">View</a>
    </div>
    <div class="card" style="background:#33cc66;">
        <h3>My Profile</h3>
        <p>Update your professional details</p>
        <a href="profile_doctor.php">Edit</a>
    </div>
</div>

<!-- Upcoming Appointments Table -->
<h2 style="text-align:center;color:#e60000;">Upcoming Appointments</h2>
<?php if ($appointments): ?>
<table>
<tr>
    <th>Date & Time</th>
    <th>Patient</th>
    <th>Service</th>
    <th>Patient Health Report</th>
</tr>
<?php foreach ($appointments as $a): ?>
<tr>
    <td><?= date('F j, g:i A', strtotime($a['appointment_date'])) ?></td>
    <td><?= htmlspecialchars($a['patient_name']) ?></td>
    <td><?= htmlspecialchars($a['service_name']) ?></td>
    <td><a href="upload_report.php?patient_id=<?= $a['patient_id'] ?>">Upload Report</a></td>
</tr>
<?php endforeach; ?>
</table>
<?php else: ?>
<p style="text-align:center;">No upcoming appointments.</p>
<?php endif; ?>

<!-- Logout Button -->
<div class="logout-button">
    <a href="logout.php">Logout</a>
</div>

</body>
</html>