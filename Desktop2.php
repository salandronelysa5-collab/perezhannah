<?php
// Personal info variables
$name = "Perez Hannah Sophia A.";
$age = 19;
$address = "Langon Tungawan Z,S,P";
$zodiac = "Virgo";
$birthdate = "August 28, 2006";
$course = "BSIT 2ndyr";
$phone = "9363482663";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Me - <?php echo $name; ?></title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}

body {
  background-color: #fceeee;
}

.container {
  border: 4px solid black;
  max-width: 1200px;
  margin: 20px auto;
  background-color: #fff7f7;
}

.header {
  background-color: #e2fddf;
  padding: 15px 40px;
  border-bottom: 4px solid #6b4e00;
  position: relative;
}

.header nav {
  position: absolute;
  top: 15px;
  right: 40px;
}

.header nav a {
  color: black;
  text-decoration: none;
  margin-left: 25px;
  font-size: 14px;
}

.header h2 {
  text-align: center;
  color: #7d5800;
  margin-top: 30px;
}

.main {
  display: grid;
  grid-template-columns: 35% 65%;
  border-top: 4px solid #6b4e00;
}

.left {
  background-color: #ffefef;
  padding: 20px;
  border-right: 4px solid #6b4e00;
}

/* ✅ ROTATE PROFILE PICTURE SLIGHTLY TO THE RIGHT */
.left img.profile {
  display: block;
  width: 180px;
  height: 180px;
  border-radius: 50%;
  margin: 0 auto;
  object-fit: cover;
  border: 3px solid black;
  transform: rotate(10deg); /* rotate 10 degrees to the right */
  transition: transform 0.3s ease;
}

/* Optional: makes it straighten when hovered */
.left img.profile:hover {
  transform: rotate(0deg) scale(1.05);
}

.left .info {
  margin-top: 15px;
  line-height: 1.8;
}

.left .info b {
  color: black;
}

.left .info span {
  color: #b88a00;
}

.quote {
  text-align: center;
  margin-top: 20px;
}

.quote img {
  width: 150px;
}

.quote p {
  font-style: italic;
  font-size: 13px;
  background: white;
  display: inline-block;
  padding: 5px 10px;
  border-radius: 5px;
}

.music {
  margin-top: 20px;
  text-align: center;
}

.music img {
  width: 150px;
  border-radius: 10px;
}

.music p {
  font-weight: 600;
}

.right {
  padding: 20px;
}

.section {
  margin-bottom: 20px;
}

.section h3 {
  color: #7d5800;
  text-align: center;
  margin-bottom: 10px;
}

.sub-section {
  display: flex;
  justify-content: space-around;
  flex-wrap: wrap;
  text-align: center;
}

.sub-section img {
  width: 100px;
  height: 100px;
  border-radius: 10px;
  object-fit: cover;
}

.sub-section div {
  margin: 10px;
}

.sub-section p {
  margin-top: 5px;
  font-weight: bold;
  color: #7d5800;
}
</style>
</head>

<body>
<div class="container">
  <div class="header">
    <nav>
      <a href="Desktop1.php">HOME</a>
      <a href="#">ABOUT ME</a>
      <a href="Desktop3.php">BACKGROUND</a>
    </nav>
    <h2>★ ABOUT ME ★</h2>
  </div>

  <div class="main">
    <div class="left">
      <!-- ✅ Rotated profile picture -->
      <img src="233_1_-removebg-preview.png" class="profile" alt="Profile Picture">

      <div class="info">
        <p><b>NAME:</b> <span><?php echo $name; ?></span></p>
        <p><b>AGE:</b> <span><?php echo $age; ?></span></p>
        <p><b>ADDRESS:</b> <span><?php echo $address; ?></span></p>
        <p><b>ZODIAC SIGN:</b> <span><?php echo $zodiac; ?></span></p>
        <p><b>BIRTH DATE:</b> <span><?php echo $birthdate; ?></span></p>
        <p><b>YEAR & COURSE:</b> <span><?php echo $course; ?></span></p>
        <p><b>PHONE:</b> <span><?php echo $phone; ?></span></p>
      </div>

      <div class="quote">
        <img src="TY-removebg-preview (1).png" alt="Shrek">
        <p>“The best way to predict the future is to invent it.” — Alan Kay</p>
      </div>

      <div class="music">
        <p>MUSIC TASTE</p>
        <img src="bj-removebg-preview.png" alt="Stereo Love">
        <p>Stereo Love 🎵</p>
      </div>
    </div>

    <div class="right">
      <div class="section">
        <h3>FOODS / DRINKS</h3>
        <div class="sub-section">
          <div><img src="M-removebg-preview.png" alt=""><p>MOUNTAIN DEW</p></div>
          <div><img src="Shawarma.jpg" alt=""><p>SHAWARMA</p></div>
          <div><img src="pizza.jpg" alt=""><p>PIZZA</p></div>
        </div>
      </div>

      <div class="section">
        <h3>HOBBIES</h3>
        <div class="sub-section">
          <div><img src="image.png" alt=""><p>RUBIK’S</p></div>
          <div><img src="nah.webp" alt=""><p>GUITAR</p></div>
          <div><img src="fr.png" alt=""><p>DRAWING</p></div>
          <div><img src="OIP (8).webp" alt=""><p>SLEEPING</p></div>
        </div>
      </div>

      <div class="section">
        <h3>GAMES / SPORTS</h3>
        <div class="sub-section">
          <div><img src="bob2.webp" alt=""><p>ROBBERY BOB</p></div>
          <div><img src="gy.webp" alt=""><p>CHESS</p></div>
          <div><img src="pia.webp" alt=""><p>DART</p></div>
        </div>
      </div>

      <div class="section">
        <h3>SKILLS</h3>
        <div class="sub-section">
          <div><img src="adap.webp" alt=""><p>ADAPTIVITY</p></div>
          <div><img src="communicate.webp" alt=""><p>COMMUNICATION</p></div>
          <div><img src="note.jpeg" alt=""><p>TAKING NOTES</p></div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>