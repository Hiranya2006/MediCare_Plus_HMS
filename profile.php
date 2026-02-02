<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'patient'){
    header("Location: login.php");
    exit;
}

include 'includes/db.php';

$patient_id = $_SESSION['user_id'];

// Fetch user basic info
$user = $pdo->prepare("SELECT * FROM users WHERE id=?");
$user->execute([$patient_id]);
$user = $user->fetch();

// Fetch patient profile (or create if empty)
$profile = $pdo->prepare("SELECT * FROM patient_profile WHERE user_id=?");
$profile->execute([$patient_id]);
$profile = $profile->fetch();

if(!$profile){
    $create = $pdo->prepare("INSERT INTO patient_profile (user_id) VALUES (?)");
    $create->execute([$patient_id]);

    $profile = $pdo->prepare("SELECT * FROM patient_profile WHERE user_id=?");
    $profile->execute([$patient_id]);
    $profile = $profile->fetch();
}

$success = "";

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST'){

    // From users table
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];

    $updateUser = $pdo->prepare("UPDATE users SET fullname=?, email=? WHERE id=?");
    $updateUser->execute([$fullname, $email, $patient_id]);

    // From patient_profile table
    $address = $_POST['address'];
    $age = $_POST['age'];
    $weight = $_POST['weight'];
    $height = $_POST['height'];

    $profilePicPath = $profile['profile_pic'];

    if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === 0){
        $ext = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
        $filename = "uploads/" . uniqid() . "." . $ext;
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], $filename);
        $profilePicPath = $filename;
    }

    $updateProfile = $pdo->prepare("
        UPDATE patient_profile 
        SET address=?, age=?, weight=?, height=?, profile_pic=? 
        WHERE user_id=?
    ");
    $updateProfile->execute([$address, $age, $weight, $height, $profilePicPath, $patient_id]);

    $success = "Profile updated successfully!";

    // Refresh data
    $user['fullname'] = $fullname;
    $user['email'] = $email;
    $profile['address'] = $address;
    $profile['age'] = $age;
    $profile['weight'] = $weight;
    $profile['height'] = $height;
    $profile['profile_pic'] = $profilePicPath;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>
<style>
body{
    margin:0;
    background:#f5f5f5;
    font-family:'Segoe UI',sans-serif;
}
.main{
    margin:20px 250px;
}
form{
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 3px 7px rgba(0,0,0,0.2);
    max-width:600px;
}
label{font-weight:bold;margin-top:10px;display:block;}
input{width:100%;padding:8px;margin-top:5px;border:1px solid #ccc;border-radius:5px;}
button{
    margin-top:15px;
    padding:10px;
    background:#e60000;
    color:#fff;
    border:none;
    border-radius:5px;
    font-size:16px;
}
button:hover{background:#b30000;}
.profile-pic{
    width:130px;height:130px;border-radius:50%;object-fit:cover;border:3px solid #e60000;
}
.success{color:green;font-weight:bold;}
</style>
</head>
<body>

<div class="main">
<h2 style="color:#e60000;">My Profile</h2>

<?php if($success): ?>
<p class="success"><?= $success ?></p>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">

<?php if($profile['profile_pic']): ?>
    <img src="<?= $profile['profile_pic'] ?>" class="profile-pic">
<?php else: ?>
    <img src="assets/default.png" class="profile-pic">
<?php endif; ?>

<label>Full Name</label>
<input type="text" name="fullname" value="<?= $user['fullname'] ?>" required>

<label>Email</label>
<input type="email" name="email" value="<?= $user['email'] ?>" required>

<label>Address</label>
<input type="text" name="address" value="<?= $profile['address'] ?>">

<label>Age</label>
<input type="number" name="age" value="<?= $profile['age'] ?>">

<label>Weight (kg)</label>
<input type="number" step="0.1" name="weight" value="<?= $profile['weight'] ?>">

<label>Height (cm)</label>
<input type="number" step="0.1" name="height" value="<?= $profile['height'] ?>">

<label>Profile Picture</label>
<input type="file" name="profile_pic">

<button type="submit">Save Changes</button>

</form>
</div>

</body>
</html>