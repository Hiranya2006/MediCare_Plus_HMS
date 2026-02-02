<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Facilities - MediCare Plus</title>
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

/* Hero-style image */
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

/* Content text */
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
<h1>Our Facilities - MediCare Plus</h1>
<nav>
<a href="index.php">Home</a>
<a href="about.php">About Us</a>
<a href="contact.php">Contact Us</a>
<a href="register.php">Register</a>
<a href="login.php">Login</a>
</nav>
</header>

<!-- Hero-style image -->
<div class="hero-image">
<img src="https://cdn.pixabay.com/photo/2022/12/12/02/39/doctor-7650023_640.png" alt="Our Facilities">
</div>

<!-- Content -->
<div class="main-content">
<h2>Our Facilities</h2>
<p>MediCare Plus combines modern medical facilities with cutting-edge technology to deliver exceptional healthcare services. By bringing together skilled doctors, 
    advanced medical equipment, and user-friendly digital tools, we ensure every patient receives accurate diagnoses, effective treatments, and a seamless healthcare 
    experience tailored to their needs.</p>

<h2>Advanced Equipment</h2>
<p>Our facilities use advanced technology, from diagnostic imaging to lab testing, to provide precise and reliable assessments of patient health. This ensures
     accurate monitoring, faster results, and better-informed medical decisions, allowing patients to receive timely, high-quality care with confidence and peace of mind.</p>

<h2>Specialized Departments</h2>
<p>We have dedicated departments for cardiology, neurology, pediatrics, and more, each staffed with skilled and experienced professionals. Our teams are committed to
     providing personalized care, addressing a wide range of health concerns, and ensuring that every patient receives expert attention tailored to their unique medical needs.</p>


<h2>Specialized Doctors</h2>
<ol>
  <ul>Dr. Savinthi Fonseka (Cardiology)</ul>
  <ul>Dr. Nihal Perera (Pediatrics)</ul>
  <ul>Dr. Kasun Jayasinghe (Blood test)</ul>
  <ul>Dr. Anusha Fernando (X-ray)</ul>
  <ul>Dr. Sampath de Silva (General consultation)</ul>
  <ul>More........</ul>
</ol>
<button onclick="window.location.href='index.php'">Back to Home</button>
</div>

<footer>
&copy; 2025 MediCare Plus. All Rights Reserved.
</footer>

</body>
</html>