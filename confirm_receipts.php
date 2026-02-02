<?php
session_start();

// Only logged-in doctors can access this page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    header("Location: login.php");
    exit;
}

include 'includes/db.php';
$doctor_id = intval($_SESSION['user_id']);

// Handle receipt confirmation when doctor clicks "Confirm"
if (isset($_GET['confirm_id'])) {
    $confirm_id = intval($_GET['confirm_id']);

    $stmt = $pdo->prepare("
        UPDATE appointments
        SET receipt_status = 'Confirmed'
        WHERE id = ? AND doctor_id = ? AND receipt_status = 'Pending'
    ");
    $stmt->execute([$confirm_id, $doctor_id]);

    // Redirect back to refresh the list
    header("Location: confirm_receipts.php");
    exit;
}

// Fetch all pending receipts for this doctor
$stmt = $pdo->prepare("
    SELECT a.id, a.appointment_date, a.receipt,
           u.fullname AS patient_name, s.name AS service_name
    FROM appointments a
    JOIN users u ON a.patient_id = u.id
    JOIN services s ON a.service_id = s.id
    WHERE a.doctor_id = ? AND a.receipt_status = 'Pending'
    ORDER BY a.appointment_date ASC
");
$stmt->execute([$doctor_id]);
$pendingReceipts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Confirm Patient Receipts</title>
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f2f2f2;
    padding: 20px;
}
.container {
    max-width: 900px;
    margin: 20px auto;
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}
h2 {
    text-align: center;
    color: #e60000;
    margin-bottom: 20px;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    padding: 12px;
    text-align: center;
    border: 1px solid #ddd;
}
th {
    background: #e60000;
    color: white;
}
tr:nth-child(even) {
    background: #f9f9f9;
}
a.confirm, a.view {
    padding: 6px 12px;
    border-radius: 5px;
    color: white;
    text-decoration: none;
    font-weight: bold;
}
a.confirm {
    background: #33cc66;
}
a.confirm:hover {
    background: #28a745;
}
a.view {
    background: #3399ff;
}
a.view:hover {
    background: #007acc;
}
.back {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 20px;
    background: #e60000;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
}
.back:hover {
    background: #b30000;
}
.notice {
    background: #e0ffe0;
    border: 1px solid #33cc66;
    padding: 10px;
    margin-bottom: 20px;
    border-radius: 5px;
    color: #006600;
    text-align: center;
}
</style>
</head>
<body>
<div class="container">

<h2>Confirm Patient Receipts</h2>

<?php if ($pendingReceipts): ?>
    <table>
        <thead>
            <tr>
                <th>Appointment Date</th>
                <th>Patient</th>
                <th>Service</th>
                <th>Receipt</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pendingReceipts as $r): ?>
            <tr>
                <!-- Format date nicely -->
                <td><?= date('F j, g:i A', strtotime($r['appointment_date'])) ?></td>
                <td><?= htmlspecialchars($r['patient_name']) ?></td>
                <td><?= htmlspecialchars($r['service_name']) ?></td>
                <td>
                    <?php if (!empty($r['receipt'])): ?>
                        <a href="uploads/receipts/<?= htmlspecialchars($r['receipt']) ?>" target="_blank" class="view">View</a>
                    <?php else: ?>
                        No receipt
                    <?php endif; ?>
                </td>
                <td>
                    <?php if (!empty($r['receipt'])): ?>
                        <a href="confirm_receipts.php?confirm_id=<?= $r['id'] ?>" class="confirm" onclick="return confirm('Confirm this receipt?');">Confirm</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p style="text-align:center;color:#777;">No pending receipts.</p>
<?php endif; ?>

<a href="dashboard_doctor.php" class="back">Back to Dashboard</a>

</div>
</body>
</html>
