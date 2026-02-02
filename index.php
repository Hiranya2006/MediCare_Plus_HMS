<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>MediCare Plus</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;}
body{background:#f8f8f8;}

/* Header */
header{
    background:#d32f2f;
    color:#fff;
    padding:30px 20px;
    text-align:center;
}

/* Center Menu */
.nav-center{
    display:flex;
    justify-content:center;
    gap:15px;
    flex-wrap:wrap;
}

.nav-center a{
    color:#fff;
    text-decoration:none;
    font-weight:600;
    padding:10px 22px;
    border-radius:50px;
    background:rgba(255,255,255,0.25);
    transition:0.3s;
}

.nav-center a:hover{
    background:#fff;
    color:#d32f2f;
    transform:scale(1.05);
}

/* Hero Section */
.hero{
    position:relative;
    width:90%;
    max-width:1000px;
    margin:40px auto;
    height:500px;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

.hero img{
    width:100%;
    height:100%;
    object-fit:cover;
}

/* Text Overlay Card */
.text-overlay{
    position:absolute;
    top:50%;
    left:50%;
    transform:translate(-50%, -50%);
    background:rgba(211,47,47,0.75);
    padding:40px 30px;
    border-radius:15px;
    text-align:center;
    color:#fff;
    width:80%;
}

.text-overlay h2{
    font-size:2.2em;
    margin-bottom:15px;
}

.text-overlay p{
    font-size:1.2em;
    margin-bottom:25px;
}

/* Button Container */
.btn-container{
    display:flex;
    justify-content:center;
    gap:20px;
    flex-wrap:wrap;
}

.btn-container button{
    padding:15px 35px;
    background:#fff;
    color:#d32f2f;
    border:none;
    border-radius:50px;
    font-size:1em;
    cursor:pointer;
    font-weight:bold;
    transition:0.3s;
}

.btn-container button:hover{
    background:#f44336;
    color:#fff;
}

/* Footer */
footer{
    text-align:center;
    padding:20px;
    background:#b71c1c;
    color:#fff;
    font-size:0.9em;
    margin-top:50px;
}
</style>
</head>
<body>

<header>
    <h1>MediCare Plus</h1>

    <div class="nav-center">
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="facilities.php">Facilities</a>
        <a href="contact.php">Contact Us</a>
    </div>
</header>

<!-- HERO SECTION -->
<div class="hero">
    <img src="https://t4.ftcdn.net/jpg/01/51/71/87/360_F_151718711_DqFYAW8pKmX3ayEYyzX2bhha9K0zmt3p.jpg">

    <div class="text-overlay">
        <h2>Caring for You, Every Step of the Way</h2>
        <p>Schedule visits, check reports, and chat with doctors online, anytime.</p>

        <div class="btn-container">
            <button onclick="window.location.href='register.php'">Get Started</button>
            <button onclick="window.location.href='login.php'">Patient Login</button>
            <button onclick="window.location.href='staff_login.php'">Staff Login</button>
        </div>
    </div>
</div>

<footer>
&copy; 2025 MediCare Plus. All Rights Reserved.
</footer>

</body>
</html>