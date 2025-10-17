<?php
$name = "PEREZ HANNAH SOPHIA A.";
$title = "Personal Portfolio";
$intro = "Hi I’m Hannah Sophia Perez and I’m taking the course of Bachelor of Science in Computer Technology.";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $title; ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background-color: #3a3a3a;
      font-family: 'Poppins', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .container {
      width: 1100px;
      height: 650px;
      display: flex;
      position: relative;
      overflow: hidden;
    }

    /* LEFT SECTION */
    .left {
      width: 50%;
      background-color: #fdeff1;
      position: relative;
      border-right: 1px solid #c8c8c8;
    }

    /* RIGHT SECTION */
    .right {
      width: 50%;
      background-color: #e1ffe2;
      position: relative;
      padding: 60px 80px;
    }

    /* CENTER IMAGE BOX */
    .image-box {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background-color: #b8e3b0;
      padding: 25px 35px 35px 35px;
      text-align: center;
      z-index: 10;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      border-radius: 12px;
      height: px;
    }

    /* IMAGE FLIPPED RIGHT */
    .image-box img {
      width: 230px;
      border-radius: 10px;
      transform: scaleX(-1);
    }

    /* HELLOSAIMO on TOP of the image */
    .image-box h1 {
      font-family: 'Playfair Display', serif;
      color: white;
      margin-bottom: 10px;
      letter-spacing: 1px;
      font-size: 28px;
    }

    /* JUST A HUMAN BEING — top of the green box */
    .human {
      position: absolute;
      top: calc(48% - 220px);
      left: 45%;
      transform: translateX(-50%);
      color: #6a5821;
      font-weight: 700;
      font-size: 15px;
      z-index: 11;
      letter-spacing: 1px;
    }

    /* @HANNAH — side of the green box */
    .tag {
      position: absolute;
      top: 30%;
      left: calc(50% - 180px);
      transform: translateY(-50%) rotate(180deg);
      writing-mode: vertical-rl;
      font-size: 13px;
      letter-spacing: 3px;
      color: #8b6c23;
      font-weight: 600;
      z-index: 11;
    }

    /* NAVIGATION */
    nav {
      position: absolute;
      top: 30px;
      right: 50px;
    }

    nav a {
      text-decoration: none;
      color: #4a4a00;
      margin-left: 25px;
      font-size: 14px;
      font-family: 'Poppins', sans-serif;
    }

    /* RIGHT TEXT SECTION */
    .right h3 {
        position: absolute;
      font-size: 13px;
      color: #71611f;
      font-weight: 500;
      letter-spacing: 0.5px;
      margin-top: 100px;
      right: 200px;
      bottom: 400px;
      
    
    }

    .right h1 {
        position: absolute;
      font-family: 'Playfair Display', serif;
      font-size: 36px;
      color: #7b5b00;
      line-height: 1;
      margin-top: 5px;
      right: 184px;
      bottom: 350px;
    }

    .right h2 {
        position: absolute;
      font-size: 28px;
      color: #9b7500;
      font-weight: 400;
      margin-top: -5px;
      letter-spacing: 0.5px;
      bottom: 300px;
      right: 220px;
    }

    .right p {
        position: absolute;
      color: #8a7b26;
      font-size: 13px;
      margin-top: 15px;
      line-height: 1.6;
      max-width: 420px;
      bottom: 250px;
      right: -50px;
    }

    /* SOCIAL ICONS */
    .socials {
      position: absolute;
      bottom: 40px;
      left: 100px;
      display: flex;
      gap: 70px;
      align-items: center;
    }

    .socials a {
      text-decoration: none;
      color: #826800;
      font-size: 13px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .socials i {
      background-color: #826800;
      color: white;
      border-radius: 50%;
      padding: 9px;
      font-size: 14px;
      margin-bottom: 5px;
    }
  </style>
</head>

<body>
  <div class="container">
    <!-- LEFT SIDE -->
    <div class="left"></div>

    <!-- TEXTS POSITIONED AROUND IMAGE -->
    <div class="human">JUST A HUMAN BEING</div>
    <div class="tag">@HANNAH</div>

    <!-- IMAGE BOX CENTERED BETWEEN -->
    <div class="image-box">
      <h1>HELLOSAIMO</h1>
      <img src="233_1_-removebg-preview.png" alt="Hannah">
    </div>

    <!-- RIGHT SIDE -->
    <div class="right">
      <nav>
        <a href="#">HOME</a>
        <a href="Desktop2.php">ABOUT ME</a>
        <a href="Desktop3.php">BACKGROUND</a>
      </nav>

      <h3><?php echo $name; ?></h3>
      <h1><b>PERSONAL</b></h1>
      <h2>PORTFOLIO</h2>

      <p><?php echo $intro; ?></p>

      <div class="socials">
        <a href="#"><i class="fab fa-facebook-f"></i>HanNah PeRez</a>
        <a href="#"><i class="fab fa-twitter"></i>Perezhannah</a>
        <a href="#"><i class="fab fa-youtube"></i>@perezhannahso</a>
      </div>
    </div>
  </div>
</body>
</html>