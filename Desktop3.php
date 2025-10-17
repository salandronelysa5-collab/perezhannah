<?php
// background.php
$title = "Background";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $title; ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
    }

    body {
      display: flex;
      height: 100vh;
      background-color: #f2f2f2;
    }

    /* Left section - Pink Panther side */
    .left {
      width: 48%;
      background-color: #ffeded;
      display: flex;
      justify-content: center;
      align-items: center;
      padding-left: 40px;
    }

    .left img {
      width: 78%;
      height: auto;
      transform: scaleX(-1); /* Face right */
    }

    /* Right section - Background info */
    .right {
      width: 52%;
      background-color: #95b876;
      padding: 40px 50px;
      position: relative;
    }

    /* Navigation menu */
    nav {
      position: absolute;
      top: 20px;
      right: 40px;
    }

    nav a {
      text-decoration: none;
      color: #2a2a2a;
      margin-left: 20px;
      font-size: 13.5px;
      font-weight: 500;
    }

    nav a:hover {
      text-decoration: underline;
    }

    /* Page heading */
    h1 {
      text-align: center;
      color: #a96400;
      margin-top: 60px;
      font-size: 26px;
      font-weight: 700;
      letter-spacing: 1px;
    }

    /* Main info box */
    .content-box {
        position: absolute;
      background-color: #d8edc0;
      border-radius: 20px;
      width: 92%;
      margin: 50px auto 0 auto;
      padding: 25px 35px;
      box-shadow: 0 0 5px rgba(0,0,0,0.15);
      bottom: 50px;
    }

    h2 {
      color: #996600;
      font-size: 16px;
      font-weight: 700;
      margin-bottom: 8px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .timeline, .achievement {
      margin-top: 20px;
      line-height: 1.6;
    }

    .timeline p, .achievement p {
      font-size: 15px;
      color: #222;
      margin-bottom: 12px;
    }

    hr {
      border: none;
      border-top: 1px solid #6b8e23;
      margin: 10px 0;
      width: 100%;
    }

    /* Rabbit image bottom left */
    .rabbit {
      position: absolute;
      bottom: 25px;
      left: 55px;
      width: 70px;
      height: auto;
    }
    
    
  </style>
</head>

<body>
  <!-- LEFT SIDE -->
  <div class="left">
    <img src="panther2-removebg-preview (1).png" alt="Pink Panther"> <!-- Replace with your actual image -->
  </div>

  <!-- RIGHT SIDE -->
  <div class="right">
    <nav>
      <a href="Desktop1.php">HOME</a>
      <a href="Desktop.php">ABOUT ME</a>
      <a href="background.php">BACKGROUND</a>

      
    </nav>

    <h1>BACKGROUND</h1>

    <div class="content-box">
      <h2>EDUCATIONAL TIMELINE</h2>
      <div class="timeline">
        <p>1 year in Preschool<br>2009–2010</p><hr>
        <p>6 years in Elementary School<br>2011–2018</p><hr>
        <p>4 years in High School<br>2018–2023</p><hr>
        <p>Present: 2nd year college student pursuing Bachelor of Science in Computer Technology</p>
      </div>

      <div class="achievement">
        <h2>ACHIEVEMENT</h2>
        <p>HIGH SCHOOL ACHIEVEMENT<br>
        &gt; With Honors (11th grade, 2nd Sem to 12th grade, both semesters)</p>
      </div>
    </div>
  </div>
</body>
</html>