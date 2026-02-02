<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About Us - MediCare Plus</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;}

/* Body */
body{
    background:#f8f8f8;
    display:flex;
    flex-direction:column;
    min-height:100vh;
}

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

/* Hero-style image section */
.hero-image{
    position: relative;
    width: 90%;
    max-width: 1000px;
    height: 400px;
    margin: 40px auto;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

.hero-image img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
}

/* Main content text */
.main-content{
    max-width:900px;
    margin:20px auto 40px;
    padding:0 20px;
    text-align:center;
}

.main-content h2{
    font-size:2em;
    margin-bottom:20px;
    color:#d32f2f;
}

.main-content p{
    font-size:1.1em;
    color:#555;
    line-height:1.7em;
    margin-bottom:25px;
}

/* Button */
button{
    padding:15px 35px;
    font-size:1em;
    background: #d32f2f;
    color:#fff;
    border:none;
    border-radius:50px;
    cursor:pointer;
    font-weight:600;
    transition:0.3s;
}

button:hover{
    background:#b71c1c;
}

/* Footer */
footer{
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
<h1>About Us - MediCare Plus</h1>
<nav>
<a href="index.php">Home</a>
<a href="facilities.php">Facilities</a>
<a href="contact.php">Contact Us</a>
<a href="register.php">Register</a>
<a href="login.php">Login</a>
</nav>
</header>

<!-- Hero-style image section -->
<div class="hero-image">
<img src="https://static.vecteezy.com/system/resources/thumbnails/002/658/283/small/wooden-ball-with-word-health-concept-photo.jpg" alt="About MediCare">
</div>

<!-- Text content -->
<div class="main-content">
<h2>Who We Are</h2>
<p>MediCare Plus goes beyond traditional healthcare by making your medical needs simple and stress-free. With our platform, patients can easily schedule appointments 
    with doctors at their convenience, view and download medical reports instantly, and stay in touch with healthcare professionals through secure messaging. We prioritize not
     only quality care but also a seamless experience, so you can focus on your health without unnecessary delays. By integrating modern technology with compassionate healthcare,
      MediCare Plus ensures that patients feel supported, informed, and empowered every step of the way. Your wellbeing is our top priority, anytime, anywhere.</p>

<h2>Our Mission</h2>
<p>Our mission is to make healthcare simple, caring, and accessible for everyone. We connect patients with trusted doctors and specialists while ensuring a secure,
     reliable digital platform. By combining expert care with modern technology, we empower patients to manage their health confidently, conveniently, and with peace of mind.</p>

<h2>Our Vision</h2>
<p>We envision a future where healthcare is effortless and patient-centered, allowing everyone to manage their health through technology. By minimizing unnecessary hospital
     visits and providing easy access to medical support, we aim to empower individuals to take charge of their well-being and make informed health decisions confidently.</p>

<button onclick="window.location.href='index.php'">Back to Home</button>
</div>

<footer>
&copy; 2025 MediCare Plus. All Rights Reserved.
</footer>

</body>
</html>