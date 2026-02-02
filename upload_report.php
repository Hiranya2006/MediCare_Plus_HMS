<?php
session_start();

// Only allow logged-in doctors
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    header("Location: login.php");
    exit;
}

include 'includes/db.php';

$doctor_id = intval($_SESSION['user_id']);
$patient_id = intval($_GET['patient_id'] ?? 0);

// Validate patient ID
if (!$patient_id) {
    die("Invalid patient.");
}

$success = $error = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $report_name = trim($_POST['report_name']);
    $report_date = trim($_POST['report_date']);
    $description = trim($_POST['description']);

    // Validate required fields
    if (empty($report_name) || empty($report_date)) {
        $error = "Please fill all required fields.";
    } else {
        // Handle file upload
        if (isset($_FILES['report_file']) && $_FILES['report_file']['error'] === 0) {
            $ext = strtolower(pathinfo($_FILES['report_file']['name'], PATHINFO_EXTENSION));
            $allowed = ['pdf', 'jpg', 'jpeg', 'png'];

            if (!in_array($ext, $allowed)) {
                $error = "Invalid file type. Only PDF, JPG, PNG allowed.";
            } else {
                // Create unique filename and move uploaded file
                $filename = "reports/" . uniqid() . "." . $ext;
                move_uploaded_file($_FILES['report_file']['tmp_name'], $filename);

                // Save report in database
                $stmt = $pdo->prepare("
                    INSERT INTO patient_reports
                    (doctor_id, patient_id, file_path, report_name, report_date, description)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $doctor_id,
                    $patient_id,
                    $filename,
                    $report_name,
                    $report_date,
                    $description
                ]);

                $success = "Report uploaded successfully!";
            }
        } else {
            $error = "Please select a file to upload.";
        }
    }
}

// Fetch patient info
$patient = $pdo->prepare("SELECT fullname FROM users WHERE id = ?");
$patient->execute([$patient_id]);
$patient = $patient->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Upload Patient Report</title>
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f5f5f5;
    margin: 0;
    padding: 0;
}
.container {
    max-width: 550px;
    margin: 50px auto;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 3px 7px rgba(0,0,0,0.2);
}
h2 {
    color: #e60000;
    text-align: center;
    margin-bottom: 20px;
}
label {
    font-weight: bold;
    margin-top: 10px;
    display: block;
}
input[type=text], input[type=date], textarea, input[type=file] {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 5px;
}
textarea {
    height: 100px;
    resize: none;
}
button {
    margin-top: 20px;
    padding: 12px;
    width: 100%;
    background: #e60000;
    color: #fff;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
}
button:hover {
    background: #b30000;
}
.success {
    color: green;
    text-align: center;
}
.error {
    color: red;
    text-align: center;
}
a.dashboard {
    display: block;
    text-align: center;
    margin-top: 15px;
    color: white;
    background: #ff0000;
    padding: 10px;
    border-radius: 5px;
    text-decoration: none;
}
a.dashboard:hover {
    background: #b30000;
}
</style>
</head>
<body>

<div class="container">

<h2>Upload Report for <?= htmlspecialchars($patient['fullname']) ?></h2>

<!-- Display success or error messages -->
<?php if ($success) echo "<p class='success'>$success</p>"; ?>
<?php if ($error) echo "<p class='error'>$error</p>"; ?>

<form method="post" enctype="multipart/form-data">
    <label>Report Name *</label>
    <input type="text" name="report_name" required>

    <label>Report Date *</label>
    <input type="date" name="report_date" value="<?= date('Y-m-d') ?>" required>

    <label>Description</label>
    <textarea name="description" placeholder="Write a short report description..."></textarea>

    <label>Upload File *</label>
    <input type="file" name="report_file" required>

    <button type="submit">Upload Report</button>
</form>

<a class="dashboard" href="dashboard_doctor.php">Back to Dashboard</a>

</div>

</body>
</html>