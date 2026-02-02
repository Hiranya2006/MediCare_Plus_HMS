<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'patient'){
    header("Location: login.php");
    exit;
}
include 'includes/db.php';
$patient_id = $_SESSION['user_id'];

// Handle deletion
if(isset($_GET['delete_id'])){
    $delete_id = intval($_GET['delete_id']);
    $stmt = $pdo->prepare("DELETE FROM appointments WHERE id=? AND patient_id=?");
    $stmt->execute([$delete_id, $patient_id]);
    header("Location: appointments.php");
    exit;
}

// Fetch all appointments for this patient
$appointments = $pdo->prepare("
    SELECT a.*, u.fullname as doctor_name, s.name as service_name
    FROM appointments a
    JOIN users u ON a.doctor_id = u.id
    JOIN services s ON a.service_id = s.id
    WHERE a.patient_id = ?
    ORDER BY a.appointment_date DESC
");
$appointments->execute([$patient_id]);
$appointments = $appointments->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Appointments - MP Portal</title>
<style>
body {
    margin:0;
    font-family:'Segoe UI',Arial,sans-serif;
    background:#f4f4f4;
    display:flex;
    justify-content:center;
    padding:30px 0;
}

/* Main Content */
.main{
    max-width:1000px;
    width:100%;
    padding:20px;
}

/* Title */
h2{
    color:#e60000;
    text-align:center;
    margin-bottom:30px;
}

/* Appointment Cards */
.cards{
    display:flex;
    flex-wrap:wrap;
    gap:25px;
    justify-content:center;
}
.card{
    background:white;
    flex:1 1 250px;
    border-radius:15px;
    padding:20px;
    box-shadow:0 6px 15px rgba(0,0,0,0.1);
    transition:0.3s;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
}
.card:hover{
    transform:translateY(-5px);
    box-shadow:0 8px 25px rgba(0,0,0,0.15);
}
.card h3{
    color:#e60000;
    margin-bottom:12px;
    font-size:22px;
}
.card p{
    color:#333;
    margin:5px 0;
}
.card .datetime{
    font-weight:bold;
    color:#555;
    margin-bottom:10px;
}
.card a.delete{
    margin-top:10px;
    padding:10px;
    text-align:center;
    background:#ff4d4d;
    color:white;
    border-radius:6px;
    text-decoration:none;
    font-weight:bold;
    transition:0.3s;
}
.card a.delete:hover{
    background:#cc0000;
}

/* Back to Dashboard Button */
.back-btn {
    width: 200px;
    max-width: 100%;
    margin: 30px auto 0;
    padding: 12px;
    background: #e60000;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 17px;
    font-weight: bold;
    text-align: center;
    text-decoration: none;
    display: block;
    cursor: pointer;
    transition: 0.3s;
}
.back-btn:hover {
    background: #b30000;
}

/* No Appointments Message */
.no-appointments {
    text-align:center;
    color:#777;
    font-size:18px;
}
</style>
</head>
<body>

<div class="main">
<h2>My Appointments</h2>

<?php if($appointments){ ?>
<div class="cards">
    <?php foreach($appointments as $a){ ?>
    <div class="card">
        <h3><?= htmlspecialchars($a['service_name']) ?></h3>
        <p class="datetime"><?= date('F j, g:i A', strtotime($a['appointment_date'])) ?></p>
        <p>Doctor: Dr. <?= htmlspecialchars($a['doctor_name']) ?></p>
        <a class="delete" href="appointments.php?delete_id=<?= $a['id'] ?>" onclick="return confirm('Are you sure you want to delete this appointment?')">Delete</a>
    </div>
    <?php } ?>
</div>
<?php } else { ?>
<p class="no-appointments">No appointments found.</p>
<?php } ?>

<!-- Back to Dashboard Button -->
<a href="dashboard_patient.php" class="back-btn">← Back to Dashboard</a>

</div>

</body>
</html>