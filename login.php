<?php
session_start();
include 'includes/db.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $email=$_POST['email'];
    $password=$_POST['password'];
    $stmt=$pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user=$stmt->fetch();
    if($user && password_verify($password,$user['password_hash'])){
        $_SESSION['user_id']=$user['id'];
        $_SESSION['role']=$user['role'];
        if($user['role']=='admin') header('Location: dashboard_admin.php');
        elseif($user['role']=='doctor') header('Location: dashboard_doctor.php');
        else header('Location: dashboard_patient.php');
    } else {
        $error="Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - MediCare Plus</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;}
body{background:#f8f8f8; display:flex; flex-direction:column; min-height:100vh;}

/* Header */
header{
    background: #d32f2f;
    color:#fff;
    padding:30px 20px;
    text-align:center;
}

header h1{
    font-size:2.5em;
    margin-bottom:10px;
}

/* Navigation */
nav{
    display:flex;
    justify-content:center;
    gap:20px;
    margin-top:15px;
}

nav a{
    color:#fff;
    text-decoration:none;
    font-weight:600;
    padding:10px 20px;
    border-radius:30px;
    background: rgba(255,255,255,0.2);
    transition:0.3s;
}

nav a:hover{
    background:#fff;
    color:#d32f2f;
    transform:scale(1.05);
}

/* Form Container */
.form-container{
    max-width:400px;
    margin:60px auto 40px;
    padding:30px 20px;
    background:#fff;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    text-align:center;
}

.form-container h2{
    color:#d32f2f;
    margin-bottom:20px;
}

.form-container input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:8px;
}

.form-container button{
    width:100%;
    padding:12px;
    background:#d32f2f;
    color:#fff;
    border:none;
    border-radius:50px;
    cursor:pointer;
    font-weight:600;
    margin-top:10px;
    transition:0.3s;
}

.form-container button:hover{
    background:#b71c1c;
}

.error{color:red;margin-bottom:10px;}

/* Footer */
.footer{
    text-align:center;
    padding:20px;
    background:#b71c1c;
    color:#fff;
    font-size:0.9em;
    margin-top:auto;
}
</style>
</head>
<body>

<header>
<h1>MediCare Plus</h1>
<nav>
<a href="index.php">Home</a>
<a href="about.php">About Us</a>
<a href="facilities.php">Facilities</a>
<a href="contact.php">Contact Us</a>
<a href="register.php">Register</a>
</nav>
</header>

<!-- Login Form -->
<div class="form-container">
<h2>Login</h2>
<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
<form method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
</form>
<p>Don't have an account? <a href="register.php">Register</a></p>
</div>

<div class="footer">
&copy; 2025 MediCare Plus. All Rights Reserved.
</div>

</body>
</html>