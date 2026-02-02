<?php
session_start();
include 'includes/db.php';

// ENSURE PATIENT IS LOGGED IN
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
    header("Location: login.php");
    exit;
}

$patientId = intval($_SESSION['user_id']);
$feedbackMessage = "";

// HANDLE FEEDBACK SUBMISSION
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'], $_POST['doctor_id'], $_POST['rating'])) {
    $doctorId = intval($_POST['doctor_id']);
    $comment  = trim($_POST['comment']);
    $rating   = intval($_POST['rating']);

    // Validate inputs
    if ($doctorId > 0 && $comment !== '' && $rating >= 1 && $rating <= 5) {
        $stmt = $pdo->prepare("
            INSERT INTO feedback (doctor_id, patient_id, comment, rating) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$doctorId, $patientId, $comment, $rating]);
        $feedbackMessage = "Feedback and rating submitted successfully!";
    } else {
        $feedbackMessage = "Error: Please fill all fields correctly.";
    }
}

// FETCH PATIENT INFO
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$patientId]);
$patient = $stmt->fetch(PDO::FETCH_ASSOC);

// If patient not found, destroy session
if (!$patient) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

// FETCH NOTIFICATIONS & PENDING RECEIPTS
$msgCountQuery = $pdo->prepare("
    SELECT COUNT(*) 
    FROM messages 
    WHERE receiver_id = ? AND is_read = 0
");
$msgCountQuery->execute([$patientId]);
$newMessageCount = (int)$msgCountQuery->fetchColumn();

$pendingReceiptQuery = $pdo->prepare("
    SELECT COUNT(*) 
    FROM bills 
    WHERE patient_id = ? AND (receipt IS NULL OR receipt = '')
");
$pendingReceiptQuery->execute([$patientId]);
$pendingReceiptCount = (int)$pendingReceiptQuery->fetchColumn();

// FETCH HEALTH REPORTS
$reportQuery = $pdo->prepare("
    SELECT pr.id, pr.file_path, pr.uploaded_at, u.fullname AS doctor_name
    FROM patient_reports pr
    JOIN users u ON pr.doctor_id = u.id
    WHERE pr.patient_id = ?
    ORDER BY pr.uploaded_at DESC
");
$reportQuery->execute([$patientId]);
$reports = $reportQuery->fetchAll(PDO::FETCH_ASSOC);

// FETCH DOCTORS FOR FEEDBACK DROPDOWN
$doctors = $pdo->query("SELECT id, fullname FROM users WHERE role='doctor' ORDER BY fullname")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Medicare Plus - Patient Dashboard</title>
<style>
body {
    margin:0;
    font-family:'Segoe UI',Arial,sans-serif;
    background:#f8f8f8;
}

/* HEADER */
.header {
    text-align:center;
    padding:40px 20px;
    background:white;
    border-bottom:4px solid #e60000;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
}
.logo {
    width:110px;
    height:110px;
    background:#e60000;
    display:flex;
    justify-content:center;
    align-items:center;
    border-radius:50%;
    margin:0 auto;
    box-shadow:0 4px 15px rgba(0,0,0,0.2);
}
.logo span {
    font-size:60px;
    font-weight:bold;
    color:white;
}
.header h1 { margin-top:15px; font-size:38px; color:#e60000; }
.header p { font-size:20px; color:#333; }

/* CARDS */
.cards {
    max-width:1150px;
    margin:40px auto;
    display:flex;
    flex-wrap:wrap;
    gap:25px;
    justify-content:center;
}
.card {
    padding:25px;
    width:260px;
    border-radius:18px;
    text-align:center;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
    transition:0.3s ease;
    color:white;
}
.card:hover {
    transform:scale(1.05);
    box-shadow:0 6px 22px rgba(0,0,0,0.18);
}
.card h3 { margin-bottom:10px; font-size:22px; }
.card a {
    text-decoration:none;
    display:inline-block;
    margin-top:12px;
    padding:10px 18px;
    border-radius:6px;
    font-weight:bold;
    color:white;
}
.card.book { background:#ff6666; } 
.card.book a { background:white; color:#ff3333; }
.card.appointments { background:#66b3ff; } 
.card.appointments a { background:white; color:#0059b3; }
.card.records { background:#66cc99; } 
.card.records a { background:white; color:#26734d; }
.card.messages { background:#ffcc66; } 
.card.messages a { background:white; color:#e69900; }
.card.billing { background:#cc99ff; } 
.card.billing a { background:white; color:#9933ff; }
.card.profile { background:#ff6699; } 
.card.profile a { background:white; color:#cc0066; }
.card.rating { background:#00b3b3; } 
.card.rating a { background:white; color:#007373; }

/* LOGOUT BUTTON */
.logout-button {
    text-align:center;
    margin:40px 0;
}
.logout-button a {
    padding:10px 30px;
    background:#333;
    color:white;
    font-size:18px;
    text-decoration:none;
    border-radius:30px;
}

/* MODAL */
.modal {
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.6);
    z-index:99999;
}
.modal-content {
    background:white;
    width:400px;
    padding:25px;
    margin:8% auto;
    border-radius:15px;
    animation:fadeIn .3s ease;
}
@keyframes fadeIn { from {opacity:0; transform:scale(.9);} to {opacity:1; transform:scale(1);} }
.close { float:right; cursor:pointer; font-size:28px; color:#e60000; }

/* FORM FIELDS */
textarea {
    width:100%;
    height:100px;
    padding:10px;
    border-radius:8px;
    border:1px solid #ccc;
    resize:none;
    font-size:15px;
}
select,input[type=number] {
    width:100%;
    padding:10px;
    margin-top:8px;
    border-radius:6px;
    border:1px solid #ccc;
}
button {
    width:100%;
    padding:10px;
    margin-top:12px;
    background:#e60000;
    border:none;
    border-radius:8px;
    font-size:17px;
    color:white;
    cursor:pointer;
}
button:hover { background:#b30000; }

/* FEEDBACK MESSAGES */
.success-msg { text-align:center; color:green; font-weight:bold; margin:15px 0; }
.error-msg { text-align:center; color:red; font-weight:bold; margin:15px 0; }

</style>
</head>
<body>

<!-- HEADER -->
<div class="header">
    <div class="logo"><span>+</span></div>
    <h1>Medicare Plus</h1>
    <p>Welcome, <?= htmlspecialchars($patient['fullname']) ?></p>
</div>

<!-- FEEDBACK MESSAGE -->
<?php if($feedbackMessage): ?>
<p class="<?= strpos($feedbackMessage,'success')!==false ? 'success-msg':'error-msg' ?>">
    <?= htmlspecialchars($feedbackMessage) ?>
</p>
<?php endif; ?>

<!-- DASHBOARD CARDS -->
<div class="cards">
    <div class="card profile">
        <h3>My Profile</h3>
        <p>Update your personal information.</p>
        <a href="profile.php">Edit</a>
    </div>
    <div class="card book">
        <h3>Book Appointment</h3>
        <p>Schedule your doctor visit.</p>
        <a href="book_appointment.php">Book Now</a>
    </div>
    <div class="card appointments">
        <h3>Appointments</h3>
        <p>View and manage appointments.</p>
        <a href="appointments.php">Open</a>
    </div>
    <div class="card records">
        <h3>Health Reports</h3>
        <p>Download your medical reports.</p>
        <a href="patient_reports.php">View Reports (<?= count($reports) ?>)</a>
    </div>
    <div class="card messages">
        <h3>Messages</h3>
        <p><?= ($newMessageCount>0) ? "$newMessageCount new messages" : "No new messages" ?></p>
        <a href="chat.php">Open</a>
    </div>
    <div class="card billing">
        <h3>Payments</h3>
        <p><?= ($pendingReceiptCount>0) ? "$pendingReceiptCount receipts missing" : "All receipts submitted" ?></p>
        <a href="billing.php">Open</a>
    </div>
    <div class="card rating">
        <h3>Rate Doctor</h3>
        <p>Rate your doctor after appointment.</p>
        <a href="#" onclick="openFeedback()">Rate & Feedback</a>
    </div>
</div>

<!-- LOGOUT -->
<div class="logout-button"><a href="logout.php">Logout</a></div>

<!-- FEEDBACK MODAL -->
<div id="feedbackModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeFeedback()">&times;</span>
        <h2 style="text-align:center;color:#e60000;">Feedback & Rating</h2>
        <form method="post">
            <label for="doctor_id">Select Doctor:</label>
            <select name="doctor_id" required>
                <?php foreach($doctors as $doc): ?>
                <option value="<?= $doc['id'] ?>"><?= htmlspecialchars($doc['fullname']) ?></option>
                <?php endforeach; ?>
            </select>
            <label for="comment">Feedback:</label>
            <textarea name="comment" placeholder="Type your feedback here..." required></textarea>
            <label for="rating">Rating (1 to 5):</label>
            <input type="number" name="rating" min="1" max="5" required>
            <button type="submit">Submit</button>
        </form>
    </div>
</div>

<script>
function openFeedback() { document.getElementById("feedbackModal").style.display="block"; }
function closeFeedback() { document.getElementById("feedbackModal").style.display="none"; }
window.onclick = function(event) {
    let modal = document.getElementById("feedbackModal");
    if(event.target === modal) { modal.style.display = "none"; }
}
</script>

</body>
</html>