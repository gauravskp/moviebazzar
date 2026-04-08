<?php
session_start();
$_SESSION["movie"] ="Stree2";
$_SESSION["moviecode"] = "Stree2";
if(!isset($_SESSION["name"]))
header("location:../login.php");
$name=$gender=$phone=$email=$city = "";
$name=$_SESSION["name"];
$gender=$_SESSION["gender"];
$phone=$_SESSION["phone"];
$city=$_SESSION["city"];
$email=$_SESSION["email"];
$gold=$_SESSION["member"];
$movie=$_SESSION["movie"];
$moviecode = $_SESSION["moviecode"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Login Page">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stree 2: Sarkate Ka Aatank</title>
    <link href='../css/style.css' rel="stylesheet">
    <link rel="icon" href="../img/logo2.png">
    <link href="https://fonts.googleapis.com/css2?family=Alegreya+Sans&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Oswald&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/d3a7f46eb0.js" crossorigin="anonymous"></script>
    <script src="../js/index.js"></script>
</head>
<body>
<?php if (!isset($flash)) $flash = null; include __DIR__ . '/../includes/flash.php'; ?>
    <header class="wholenavbar">
        <a id="top"></a>
        <nav class="navbar">
            <div class="logo"><img src="../img/logo2.png" alt="login" height="80" width="100" class="dwlogo"></div>
            <div class="item hover" id="a1"><a href="../index.php?r=index" class="remove-link">Home</a></div>
            <div class="item hover" id="a3"><a href="../dining/dining.php" class="remove-link">Dining</a></div>
            <div class="item hover" id="a4"><a href="../index.php?r=membership" class="remove-link">Membership</a></div>
            <div class="item" id="hiddenlogotitle">MovieBazaar</div>
            <div class="item hover" id="a5"><a href="../index.php?r=aboutus" class="remove-link">About Us</a></div>
            <div class="item welcome"><a href="../profile/profile.php" class="remove-link">Welcome 
            <?php 
            if($gold=="gold")
            echo "<div class='gold'>".$name."</div>";
            else if($gold=="silver")
            echo "<div class='silver'>".$name."</div>";
            else
            echo $name; ?></a></div>
            <div class="item"><i class="fas fa-sign-out-alt"></i><a href="../index.php?r=logout" class="logoutlink">Log Out</a></div>
        </nav>
    </header>
    <br><br><br><br>
    <main class="movie-desc">
        <div class="movie-title-flex">
            <h2 class="movie-name-title">Stree 2: Sarkate Ka Aatank</h2>
            <div class="book"><a href="../book/book.php" class="booklink">Book Tickets</a></div>
        </div>
        <div class="movie-flex">
            <img src="../img/movies/Stree2.jfif" alt="image" class="movie-image">
            <div class="movie-title-desc">
                <div class="category-flex">
                <div class="category-movie">Action</div>
                <div class="category-movie">Comedy</div>
                <div class="category-movie">Drama</div>
                </div>
                <div class="movie-about">
                    <h3 class="movie-about-title">About the Movie</h3>
                    After the events of Stree, the town of Chanderi is being haunted again. This time, women are mysteriously abducted by a terrifying headless entity. Once again, it's up to Vicky and his friends to save their town and loved ones.
                </div>
                <div class="runtime-dir">Duration : 2 hrs 27 min<br><br>Directed by: Amar Kaushik</div>
            </div>
        </div>
        <div class="cast-crew">
            <h2 class="cast-crew-title">
                Cast & Crew
            </h2>
            <div class="cast-flex">
                <div class="cast">
                    <img src="../img/movies/shraddhakapoor.jfif" alt="image" class="cast-photo" height="150" width="140">
                    <div class="cast-name">Shraddha kapoor</div>
                </div>
                <div class="cast">
                    <img src="../img/movies/Rajkumar_Rao.jfif" alt="image" class="cast-photo" height="150" width="140">
                    <div class="cast-name">Rajkummar Rao</div>
                </div>
                <div class="cast">
                    <img src="../img/movies/Pankaj_Tripathi.jfif" alt="image" class="cast-photo" height="150" width="140">
                    <div class="cast-name">Pankaj Tripathi
                    </div>
                </div>
            </div>
        </div>
        <div class="trailers">
            <h2 class="cast-crew-title">Trailers & Clips</h2>
            <iframe width="560" height="315" src="https://www.youtube.com/embed/KVnheXywIbY?si=_VL0munxG113yjPz" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen style="display: block; margin: 0 auto;"></iframe>
        </div>

    </main>
    <footer class="wholefooter">
       <div class="gototop"><a href="#top" class="gotop">Go Back To Top</a></div> 
       <div class="footer-container">
           <div class="to-flex">
            <h2 class="footer-title">
                MovieBazaar <br>
            </h2>
            <br><div class="address">
                <i class="fas fa-phone-alt"></i>
                <div class='the-actualadd'>+91 9876543210</div>
            </div>
            <br><div class="address">
                <i class="fas fa-envelope"></i>
                <div class='the-actualadd'><a href="mailto:donotreplyMovieBazaar@gmail.com" class="mail">MovieBazaar@gmail.com</a></div>
            </div>
            <br><div class="address">
                <i class="fas fa-map-marker-alt"></i>
                <div class='the-actualadd'><br>60 feet road near dmart<br>Mumbai<br>Bhayandar-401101<br>Maharashtra</div>
            </div>
            
           </div>
           <div class="to-flex">
               <br>
               <span class="equip"> Our Theatres are equipped with</span><br><br><br>
               <img src="../img/loginpage/dolby.png" alt="image"><br><br><br>
               <img src="../img/loginpage/imax.png" alt="image" class="imaxx" width="250"><br>
               <img src="../img/loginpage/fourdx.png" alt="image" width="250" height="100" class="fourdx"><br><br>
                <span class="diningpartner">Meet Our Dining Partners</span>
                <br><br><br>
                <div class="photoflex">
                    <img src="../img/loginpage/blackburger.png" alt="image" width="70" class="burger1">
                    <img src="../img/loginpage/blackdomino.png" alt="image" width="70">
                    <img src="../img/loginpage/blackstar.jfif" alt="image" width="70" class="star1">
                </div>
            </div>
            <div class="to-flex">
                <br>
                <div class="Subscribe">Subscribe To Our Newsletter</div>
                <input type="email" placeholder="Enter your email" class="subscribe-email"><br>
                <input type="submit" value= "Subscribe"  onclick="mail()" class="subbutton"><br>
                <div class="welovesocial">Because,We Love Social Media</div>
                <div class="theicons">
                    <a href="http://facebook.com" target="_blank" class="iconlink"><i class="fab icon fa-facebook-f"></i></a>
                    <a href="http://twitter.com" target="_blank" class="iconlink"><i class="fab icon fa-twitter"></i></a>
                    <a href="http://instagram.com" target="_blank" class="iconlink"><i class="fab icon fa-instagram"></i></a>
                    <a href="http://youtube.com" target="_blank" class="iconlink"><i class="fab icon fa-youtube"></i></a>
                </div>
                <div class="download-app">Download Our Official App<br>Now Available on</div>
                <div class="theicons">
                    <a href="https://play.google.com/store/apps" target="_blank" class="iconlink"><i class="fab store fa-google-play"></i></a>
                    <a href="https://www.apple.com/in/app-store/" target="_blank" class="iconlink"><i class="fab store fa-apple"></i></a>
                </div>
            </div>
       </div>
       <div class="copy-right">
            COPYRIGHT &copy; 2024 MOVIEBAZAAR. ALL RIGHTS RESERVED. Refer <a href="#" class="terms">Terms and Conditions</a>
       </div>
    </footer>
</body>
</html>