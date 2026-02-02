<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
    header("Location: login.php");
    exit;
}

include 'includes/db.php';
$patient_id = intval($_SESSION['user_id']);

// Fetch patient reports
$stmt = $pdo->prepare("
    SELECT pr.*, u.fullname AS doctor_name 
    FROM patient_reports pr
    JOIN users u ON pr.doctor_id = u.id
    WHERE pr.patient_id = ?
    ORDER BY pr.id DESC
");
$stmt->execute([$patient_id]);
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>My Health Reports</title>
<style>
body {
    font-family:'Segoe UI',sans-serif;
    background:#f5f5f5;
    margin:0;
    padding:20px;
}
.container {
    max-width:900px;
    margin:0 auto;
    background:#fff;
    padding:25px;
    border-radius:10px;
    box-shadow:0 3px 7px rgba(0,0,0,0.2);
}
h2 {
    color:#e60000;
    text-align:center;
    margin-bottom:25px;
}
table {
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}
th, td {
    padding:12px;
    border:1px solid #ddd;
    text-align:left;
}
th {
    background:#e60000;
    color:white;
}
tr:nth-child(even) {
    background:#f9f9f9;
}
a.download {
    padding:8px 12px;
    background:#e60000;
    color:white;
    border-radius:5px;
    text-decoration:none;
}
a.download:hover {
    background:#b30000;
}
.desc {
    color:#444;
    font-size:14px;
}
.dashboard-btn {
    display:block;
    width:200px;
    margin:25px auto 0;
    text-align:center;
    background:#e60000;
    color:white;
    padding:12px;
    border-radius:6px;
    text-decoration:none;
    font-size:16px;
}
.dashboard-btn:hover {
    background:#b30000;
}
</style>
</head>
<body>

<div class="container">

<h2>My Health Reports</h2>

<?php if($reports): ?>
<table>
<tr>
    <th>Report Name</th>
    <th>Description</th>
    <th>Report Date</th>
    <th>Doctor</th>
    <th>Download</th>
</tr>

<?php foreach($reports as $r): ?>
<tr>
    <td><?= htmlspecialchars($r['report_name']) ?></td>

    <td class="desc">
        <?= nl2br(htmlspecialchars($r['description'])) ?: "<i>No description</i>" ?>
    </td>

    <td>
        <?= htmlspecialchars(date('F j, Y', strtotime($r['report_date']))) ?>
    </td>

    <td><?= htmlspecialchars($r['doctor_name']) ?></td>

    <td>
        <a class="download" href="download_report.php?id=<?= $r['id'] ?>">Download</a>
    </td>
</tr>
<?php endforeach; ?>

</table>

<?php else: ?>
<p style="text-align:center; color:#444; font-size:16px;">No reports available.</p>
<?php endif; ?>

<!-- DASHBOARD BUTTON -->
<a href="dashboard_patient.php" class="dashboard-btn">Back to Dashboard</a>

</div>
</body>
</html>