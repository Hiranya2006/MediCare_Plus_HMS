<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
    header("Location: login.php");
    exit;
}

include 'includes/db.php';
$patient_id = $_SESSION['user_id'];

// Handle receipt upload
$uploadMsg = '';
if (isset($_POST['upload_receipt'])) {
    $appointment_id = intval($_POST['appointment_id']);

    if (isset($_FILES['receipt']) && $_FILES['receipt']['error'] === 0) {
        $file = $_FILES['receipt'];
        $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $newName = 'receipt_' . $appointment_id . '_' . time() . '.' . $ext;
            $uploadDir = 'uploads/receipts/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $uploadPath = $uploadDir . $newName;

            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                // Delete old receipt if exists
                $stmtOld = $pdo->prepare("SELECT receipt FROM appointments WHERE id=? AND patient_id=?");
                $stmtOld->execute([$appointment_id, $patient_id]);
                $oldReceipt = $stmtOld->fetchColumn();
                if ($oldReceipt && file_exists($uploadDir . $oldReceipt)) unlink($uploadDir . $oldReceipt);

                // Update appointment with new receipt
                $stmt = $pdo->prepare("UPDATE appointments SET receipt=?, receipt_status='Pending' WHERE id=? AND patient_id=?");
                $stmt->execute([$newName, $appointment_id, $patient_id]);
                $uploadMsg = "Receipt uploaded successfully! Waiting for doctor confirmation.";
            } else {
                $uploadMsg = "Failed to upload file!";
            }
        } else {
            $uploadMsg = "Invalid file type! Only PDF, JPG, JPEG, PNG allowed.";
        }
    } else {
        $uploadMsg = "No file selected or file too large!";
    }
}

// Handle receipt deletion
if (isset($_GET['delete_id'])) {
    $del_id = intval($_GET['delete_id']);
    // Get the receipt file
    $stmtDel = $pdo->prepare("SELECT receipt FROM appointments WHERE id=? AND patient_id=?");
    $stmtDel->execute([$del_id, $patient_id]);
    $receiptFile = $stmtDel->fetchColumn();
    if ($receiptFile && file_exists('uploads/receipts/' . $receiptFile)) unlink('uploads/receipts/' . $receiptFile);

    // Remove receipt info from database
    $stmt = $pdo->prepare("UPDATE appointments SET receipt=NULL, receipt_status=NULL WHERE id=? AND patient_id=?");
    $stmt->execute([$del_id, $patient_id]);
    header("Location: billing.php");
    exit;
}

// Fetch patient's appointments
$stmt = $pdo->prepare("
    SELECT a.*, u.fullname AS doctor_name 
    FROM appointments a 
    JOIN users u ON a.doctor_id = u.id 
    WHERE a.patient_id=? 
    ORDER BY a.appointment_date DESC
");
$stmt->execute([$patient_id]);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Upload Receipts</title>
<style>
body{font-family:'Segoe UI',sans-serif;background:#f2f2f2;margin:0;padding:0;}
.container{max-width:900px;margin:40px auto;background:#fff;padding:25px;border-radius:12px;box-shadow:0 5px 20px rgba(0,0,0,0.1);}
h2{color:#e60000;text-align:center;margin-bottom:20px;}
.notice{background:#fff0f0;border:1px solid #e60000;padding:10px 15px;border-radius:5px;color:#e60000;margin-bottom:20px;}
table{width:100%;border-collapse:collapse;}
th,td{padding:12px;text-align:center;border-bottom:1px solid #ddd;}
th{background:#e60000;color:#fff;}
.status-pending{color:orange;font-weight:bold;}
.status-confirmed{color:green;font-weight:bold;}
.status-none{color:red;}
a.view, a.delete{padding:6px 12px;border-radius:5px;text-decoration:none;color:#fff;font-weight:bold;}
a.view{background:#3399ff;}
a.view:hover{background:#007acc;}
a.delete{background:#ff4d4d;}
a.delete:hover{background:#cc0000;}
form input[type=file]{padding:5px;}
form button{padding:8px 12px;background:#e60000;color:#fff;border:none;border-radius:5px;cursor:pointer;}
form button:hover{background:#b30000;}
.back-dashboard{display:inline-block;margin-top:20px;padding:12px 25px;background:#e60000;color:#fff;border-radius:6px;text-decoration:none;font-weight:bold;}
.back-dashboard:hover{background:#b30000;}
</style>
</head>
<body>
<div class="container">

<h2>Upload Receipts</h2>

<?php if ($uploadMsg) echo "<p class='notice'><strong>".htmlspecialchars($uploadMsg)."</strong></p>"; ?>

<?php if ($appointments) { ?>
<table>
<tr>
<th>Appointment ID</th>
<th>Doctor</th>
<th>Date & Time</th>
<th>Status</th>
<th>Upload Receipt</th>
<th>View Receipt</th>
<th>Delete Receipt</th>
</tr>
<?php foreach($appointments as $a) { ?>
<tr>
<td><?= $a['id'] ?></td>
<td><?= htmlspecialchars($a['doctor_name']) ?></td>
<td><?= date('Y-m-d H:i', strtotime($a['appointment_date'])) ?></td>
<td>
<?php 
if(isset($a['receipt_status'])) {
    if($a['receipt_status']=='Pending') echo "<span class='status-pending'>Pending</span>";
    elseif($a['receipt_status']=='Confirmed') echo "<span class='status-confirmed'>Confirmed</span>";
} else echo "<span class='status-none'>Not Uploaded</span>";
?>
</td>
<td>
<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="appointment_id" value="<?= $a['id'] ?>">
    <input type="file" name="receipt" required>
    <button type="submit" name="upload_receipt">Upload</button>
</form>
</td>
<td>
<?php if(!empty($a['receipt'])) { ?>
<a class="view" href="view_receipt.php?appointment_id=<?= $a['id'] ?>" target="_blank">View</a>
<?php } else { echo "-"; } ?>
</td>
<td>
<?php if(!empty($a['receipt'])) { ?>
<a class="delete" href="billing.php?delete_id=<?= $a['id'] ?>" onclick="return confirm('Are you sure you want to delete this receipt?');">Delete</a>
<?php } else { echo "-"; } ?>
</td>
</tr>
<?php } ?>
</table>
<?php } else { ?>
<p style="text-align:center;color:#777;">No appointments found.</p>
<?php } ?>

<a href="dashboard_patient.php" class="back-dashboard">Back to Dashboard</a>

</div>
</body>
</html>
