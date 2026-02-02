<?php
include 'includes/db.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = 'patient';

    // Check if email already exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    if($stmt->rowCount() > 0){
        $error = "Email already registered. Please use a different email or login.";
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users(fullname,email,password_hash,role) VALUES(?,?,?,?)");
        if($stmt->execute([$fullname,$email,$password_hash,$role])){
            $success = "Registration successful! <a href='login.php'>Login here</a>";
        } else {
            $error = "Error occurred during registration!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - MediCare Plus</title>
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

.success{color:green;margin-bottom:10px;}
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
<a href="login.php">Login</a>
</nav>
</header>

<!-- Registration Form -->
<div class="form-container">
<h2>Patient Registration</h2>
<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
<?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
<form method="POST">
<input type="text" name="fullname" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Register</button>
</form>
<p>Already have an account? <a href="login.php">Login</a></p>
</div>

<div class="footer">
&copy; 2025 MediCare Plus. All Rights Reserved.
</div>

</body>
</html>