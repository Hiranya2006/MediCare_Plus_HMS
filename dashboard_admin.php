<?php
session_start();

// Redirect to login if user is not admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

include 'includes/db.php';
$admin_id = $_SESSION['user_id'];

// Fetch admin info
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$admin_id]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch counts
$doctorCount = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'doctor'")->fetchColumn();
$patientCount = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'patient'")->fetchColumn();
$pendingReceiptCount = $pdo->query("SELECT COUNT(*) FROM bills WHERE receipt IS NULL OR receipt = ''")->fetchColumn();
$feedbackCount = $pdo->query("SELECT COUNT(*) FROM feedback")->fetchColumn();

// Fetch doctors and patients
$doctors = $pdo->query("SELECT * FROM users WHERE role = 'doctor' ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$patients = $pdo->query("SELECT * FROM users WHERE role = 'patient' ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - MediCare Plus</title>
<style>
/* General Styles */
body {
    margin: 0;
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f9f9f9;
}

/* Header */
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
.logo span { font-size: 60px; font-weight: bold; color: white; }
.header h1 { margin-top: 15px; font-size: 36px; color: #e60000; }
.header p { font-size: 20px; color: #444; margin-top: 5px; }

/* Cards */
.cards {
    max-width: 1200px;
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
.card h3 { margin-bottom: 10px; }
.card p { color: white; }

/* Card Colors */
.card.doctors { background: #ff4d4d; }
.card.patients { background: #3399ff; }
.card.bills { background: #33cc66; }
.card.feedback { background: #ff9933; }

/* Buttons inside cards */
.card a {
    display: inline-block;
    margin-top: 12px;
    padding: 10px 18px;
    border-radius: 8px;
    font-weight: bold;
    text-decoration: none;
    background: white;
    color: inherit;
    transition: 0.3s;
}
.card.doctors a { color: #ff4d4d; }
.card.bills a { color: #33cc66; }
.card.feedback a { color: #ff9933; }
.card a:hover {
    opacity: 0.8;
    transform: translateY(-2px);
}

/* Tables */
.table-container {
    max-width: 1200px;
    margin: 40px auto;
    background: white;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
.table-container h2 {
    margin-bottom: 15px;
    color: #e60000;
}
table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}
table th, table td {
    padding: 12px 10px;
    border-bottom: 1px solid #ddd;
    text-align: left;
    word-wrap: break-word;
}
table th {
    background: #e60000;
    color: white;
    font-weight: 600;
}
table tr:hover { background: #f1f1f1; }

/* Logout Button */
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
.logout-button a:hover { background: black; }

/* Responsive */
@media(max-width:768px) {
    .cards { flex-direction: column; align-items: center; }
}
</style>
</head>
<body>

<!-- Header Section -->
<div class="header">
    <div class="logo"><span>+</span></div>
    <h1>MediCare Plus</h1>
    <p>Welcome, <?= htmlspecialchars($admin['fullname']) ?></p>
</div>

<!-- Summary Cards -->
<div class="cards">
    <div class="card doctors">
        <h3>Doctors</h3>
        <p><?= $doctorCount ?> total doctors</p>
        <a href="manage_doctors.php">Manage</a>
    </div>
    <div class="card patients">
        <h3>Patients</h3>
        <p><?= $patientCount ?> total patients</p>
    </div>
    <div class="card bills">
        <h3>Pending Bills</h3>
        <p><?= $pendingReceiptCount > 0 ? "$pendingReceiptCount missing receipts" : "All receipts submitted" ?></p>
        <a href="admin_receipts.php">View</a>
    </div>
    <div class="card feedback">
        <h3>Feedback</h3>
        <p><?= $feedbackCount > 0 ? "$feedbackCount new feedbacks" : "No feedback yet" ?></p>
        <a href="feedback.php">View</a>
    </div>
</div>

<!-- Doctors Table -->
<div class="table-container">
    <h2>Doctors List</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Full Name</th><th>Email</th><th>Role</th><th>Specialization</th><th>Experience</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($doctors as $d): ?>
            <tr>
                <td><?= $d['id'] ?></td>
                <td><?= htmlspecialchars($d['fullname']) ?></td>
                <td><?= htmlspecialchars($d['email']) ?></td>
                <td><?= $d['role'] ?></td>
                <td><?= htmlspecialchars($d['specialization'] ?? '-') ?></td>
                <td><?= htmlspecialchars($d['experience'] ?? '-') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Patients Table -->
<div class="table-container">
    <h2>Patients List</h2>
    <table>
        <thead>
            <tr><th>ID</th><th>Full Name</th><th>Email</th><th>Role</th></tr>
        </thead>
        <tbody>
            <?php foreach($patients as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= htmlspecialchars($p['fullname']) ?></td>
                <td><?= htmlspecialchars($p['email']) ?></td>
                <td><?= $p['role'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Logout -->
<div class="logout-button">
    <a href="logout.php">Logout</a>
</div>

</body>
</html>