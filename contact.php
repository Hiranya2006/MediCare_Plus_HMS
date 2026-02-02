<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us - MediCare Plus</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    body, html { height: 100%; }

    header {
      background: #d32f2f;
      color: #fff;
      padding: 20px;
      text-align: center;
    }
    header h1 { font-size: 2em; }

    nav {
      display: flex;
      justify-content: center;
      gap: 15px;
      flex-wrap: wrap;
      margin-top: 10px;
    }
    nav a {
      color: #fff;
      text-decoration: none;
      font-weight: 600;
      padding: 8px 15px;
      border-radius: 30px;
      background: rgba(255,255,255,0.2);
      transition: 0.3s;
    }
    nav a:hover {
      background: #fff;
      color: #d32f2f;
      transform: scale(1.05);
    }

    .main-content {
      position: relative;
      height: 80vh;
      background: url('https://cdn.pixabay.com/photo/2015/02/26/15/40/doctor-650534_640.jpg') no-repeat center center;
      background-size: cover;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .overlay {
      background: rgba(211, 47, 47, 0.7);
      padding: 30px 25px;
      border-radius: 15px;
      text-align: center;
      color: #fff;
      width: 80%;
      max-width: 600px;
    }

    .overlay h2 { font-size: 2em; margin-bottom: 15px; }
    .overlay p { font-size: 1em; margin-bottom: 20px; line-height: 1.5; }

    form {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    input, textarea {
      padding: 12px;
      border-radius: 10px;
      border: 1px solid #ccc;
      width: 100%;
    }
    button {
      padding: 12px 30px;
      border-radius: 50px;
      border: none;
      background: #d32f2f;
      color: #fff;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover { background: #b71c1c; }

    footer {
      text-align: center;
      padding: 15px;
      background: #b71c1c;
      color: #fff;
      font-size: 0.9em;
    }
  </style>
</head>
<body>

  <header>
    <h1>Contact Us - MediCare Plus</h1>
    <nav>
      <a href="index.php">Home</a>
      <a href="about.php">About Us</a>
      <a href="facilities.php">Facilities</a>
      <a href="register.php">Register</a>
      <a href="login.php">Login</a>
    </nav>
  </header>

  <div class="main-content">
    <div class="overlay">
      <h2>Get in Touch</h2>
      <p>Have questions or need assistance? Fill out the form below, and our team will respond soon.</p>
      <form action="#" method="post">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
        <button type="submit">Send Message</button>
      </form>
    </div>
  </div>

  <footer>
    &copy; 2025 MediCare Plus. All Rights Reserved.
  </footer>

</body>
</html>