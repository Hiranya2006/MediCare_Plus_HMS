<?php
session_start();

// Access control
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor'){
    header("Location: login.php");
    exit;
}

include 'includes/db.php';
$doctor_id = intval($_SESSION['user_id']);

// Fetch doctor info
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$doctor_id]);
$doctor = $stmt->fetch();

// Force logout if user not found
if(!$doctor){
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

$success = "";

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $specialization = $_POST['specialization'];
    $experience = $_POST['experience'];

    $profilePicPath = $doctor['profile_pic'] ?? '';

    if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === 0){
        $ext = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
        $filename = "uploads/" . uniqid() . "." . $ext;
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], $filename);
        $profilePicPath = $filename;
    }

    $update = $pdo->prepare("UPDATE users SET fullname=?, email=?, specialization=?, experience=?, profile_pic=? WHERE id=?");
    $update->execute([$fullname, $email, $specialization, $experience, $profilePicPath, $doctor_id]);

    $success = "Profile updated successfully!";

    // Refresh doctor data
    $doctor['fullname'] = $fullname;
    $doctor['email'] = $email;
    $doctor['specialization'] = $specialization;
    $doctor['experience'] = $experience;
    $doctor['profile_pic'] = $profilePicPath;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Doctor Profile - Medicare Plus</title>
<style>
body{
    margin:0;
    font-family:'Segoe UI',Arial,sans-serif;
    background:#f5f5f5;
}
.main{
    margin:20px auto;
    max-width:600px;
}
form{
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 3px 7px rgba(0,0,0,0.2);
}
label{
    font-weight:bold;
    margin-top:10px;
    display:block;
}
input{
    width:100%;
    padding:8px;
    margin-top:5px;
    border:1px solid #ccc;
    border-radius:5px;
}
.profile-pic{
    width:130px;
    height:130px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid #e60000;
    display:block;
    margin:0 auto 15px;
}
.success{
    color:green;
    font-weight:bold;
    text-align:center;
    margin-bottom:15px;
}
h2{
    color:#e60000;
    text-align:center;
    margin-bottom:20px;
}
.actions{
    text-align:center;
    margin-top:20px;
}
button, .dashboard-btn{
    padding:10px 20px;
    font-size:16px;
    border:none;
    border-radius:5px;
    cursor:pointer;
    font-weight:bold;
    margin:5px 5px 0 0;
}
button{
    background:#e60000;
    color:#fff;
}
button:hover{
    background:#b30000;
}
.dashboard-btn{
    background:#e60000;
    color:#fff;
    text-decoration:none;
}
.dashboard-btn:hover{
    background:#b30000;
}
</style>
</head>
<body>

<div class="main">
<h2>My Profile</h2>

<?php if($success): ?>
<p class="success"><?= $success ?></p>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">

<?php if(!empty($doctor['profile_pic'])): ?>
    <img src="<?= $doctor['profile_pic'] ?>" class="profile-pic">
<?php else: ?>
    <img src="assets/default.png" class="profile-pic">
<?php endif; ?>

<label>Full Name</label>
<input type="text" name="fullname" value="<?= htmlspecialchars($doctor['fullname']) ?>" required>

<label>Email</label>
<input type="email" name="email" value="<?= htmlspecialchars($doctor['email']) ?>" required>

<label>Specialization</label>
<input type="text" name="specialization" value="<?= htmlspecialchars($doctor['specialization'] ?? '') ?>">

<label>Experience</label>
<input type="text" name="experience" value="<?= htmlspecialchars($doctor['experience'] ?? '') ?>">

<label>Profile Picture</label>
<input type="file" name="profile_pic">

<div class="actions">
    <button type="submit">Save Changes</button>
    <a href="dashboard_doctor.php" class="dashboard-btn">Dashboard</a>
</div>

</form>
</div>

</body>
</html>