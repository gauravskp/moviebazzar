<?php
session_start();
require_once __DIR__ . '/../includes/connection.php';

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
$date = $_SESSION["date"];
$time = $_SESSION["time"];
$moviecode = $_SESSION["moviecode"];
$food = $_SESSION["food"];
$allseats = array();
$billno = rand(10000,99999);
$ticketcount = 0;
$totalamt = 0;
$img = "";
$ticketstr = "";
$datestr = "";
$timestr = "";
if($moviecode=="endgame")
{
    $img = "endgame.jfif";
}
else{
    $img = $moviecode."jpg";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Login Page">
    <meta name="keywords" content="DreamWorld Cinemas,Movies">
    <meta name="author" content="Arunachalam M">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bill-MovieBazaar</title>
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
            <div class="item hover" id="a1"><a href="#" class="remove-link">Home</a></div>
            <div class="item hover" id="a3"><a href="#" class="remove-link">Dining</a></div>
            <div class="item hover" id="a4"><a href="../index.php?r=membership" class="remove-link">Membership</a></div>
            <div class="item" id="hiddenlogotitle">MOVIEBAZAAR</div>
            <div class="item hover" id="a5">About Us</div>
            <div class="item welcome">Welcome 
            <?php 
            if($gold=="gold")
            echo "<div class='gold'>".$name."</div>";
            else if($gold=="silver")
            echo "<div class='silver'>".$name."</div>";
            else
            echo $name; ?></div>
            <div class="item"><i class="fas fa-sign-out-alt"></i><a href="../index.php?r=logout" class="logoutlink">Log Out</a></div>
        </nav>
    </header>
    <br>
    <main class="booking-part1">
        <h2 class="booking-title">Bill</h2>
        <div class="whole-bill">
            <h2 class="bill-title">MOVIEBAZAAR</h2>
            <div class="bill-flex">
            <div class="bill-line">Movie Name : <?php echo $movie;?></div>
            <div class="bill-line">Date : <?php if($date=="aug2")
            {
            echo "August 2nd";
            $datestr = "August 2nd";
            }
        else if($date=="aug1")
        {
            echo "August 1st";
            $datestr = "August 1st";
        }
        else if($date=="aug3")
        {
            echo "August 3rd";
            $datestr = "August 3rd";
        }?>
        </div>
        <div class="bill-line">Show Time : <?php if($time=="morn")
        {
                            echo "4:30 PM";
                            $timestr = "4:30 PM";
        }
                            else
                            {
                                echo "7:30 PM";
                                $timestr = "7:30 PM";
                            }?></div>
        <div class="bill-line">Bill No : <?php echo $billno;?></div></div>
        <div class="bill-subtitle">Amount</div>
        <div class="bill-flexx">
        <div class="bill-line">Seats Selected : 
        <?php
        $topay = "select * from ".$date.$time.$moviecode." where paid='not' and name='".$name."'";
        $result=$conn->query($topay);
        if($result->num_rows>0)
        {
            while($row=$result->fetch_assoc())
            {
                $ticketcount = $ticketcount+1;
                if($row["seat"][0]=="1" && $row["seat"][1]!=0)
                {
                    echo "A".substr($row["seat"],1)." ";
                    $ticketstr = $ticketstr." "."A".substr($row["seat"],1)." ";
                    array_push($allseats,$row["seat"]);
                }
                else if($row["seat"][0]=="2")
                {
                    echo "B".substr($row["seat"],1)." ";
                    array_push($allseats,$row["seat"]);
                    $ticketstr = $ticketstr." "."B".substr($row["seat"],1)." ";
                }
                else if($row["seat"][0]=="3")
                {
                    echo "C".substr($row["seat"],1)." ";
                    array_push($allseats,$row["seat"]);
                    $ticketstr = $ticketstr." "."C".substr($row["seat"],1)." ";
                }
                else if($row["seat"][0]=="4")
                {
                    echo "D".substr($row["seat"],1)." ";
                    array_push($allseats,$row["seat"]);
                    $ticketstr = $ticketstr." "."D".substr($row["seat"],1)." ";
                }
                else if($row["seat"][0]=="5")
                {
                    echo "E".substr($row["seat"],1)." ";
                    array_push($allseats,$row["seat"]);
                    $ticketstr = $ticketstr." "."E".substr($row["seat"],1)." ";
                }
                else if($row["seat"][0]=="6")
                {
                    echo "F".substr($row["seat"],1)." ";
                    array_push($allseats,$row["seat"]);
                    $ticketstr = $ticketstr." "."F".substr($row["seat"],1)." ";
                }
                else if($row["seat"][0]=="7")
                {
                    echo "G".substr($row["seat"],1)." ";
                    array_push($allseats,$row["seat"]);
                    $ticketstr = $ticketstr." "."G".substr($row["seat"],1)." ";
                }
                else if($row["seat"][0]=="8")
                {
                    echo "H".substr($row["seat"],1)." ";
                    array_push($allseats,$row["seat"]);
                    $ticketstr = $ticketstr." "."H".substr($row["seat"],1)." ";
                }
                else if($row["seat"][0]=="9")
                {
                    echo "I".substr($row["seat"],1)." ";
                    array_push($allseats,$row["seat"]);
                    $ticketstr = $ticketstr." "."I".substr($row["seat"],1)." ";
                }
                else if($row["seat"][0]=="1" && $row["seat"][1]=="0")
                {
                    echo "J".substr($row["seat"],2)." ";
                    array_push($allseats,$row["seat"]);
                    $ticketstr = $ticketstr." "."J".substr($row["seat"],2)." ";
                }                
            }
        }
        echo "</div><div class='amt-disp'>&#8377;";
        echo $ticketcount*200;
        
        echo "</div></div>";
        $total = 0;
        if(isset($_SESSION["food"]))
        {
            echo "<div class='bill-line'>Food and Beverages : <div class='food-disp'>";
            foreach($food as $key)
            {
                $total = $total+(int)substr($key,0,3);
                echo substr($key,3)."<br>";
            }
            echo "<div class='food-amt-disp'>&#8377;";
            echo $total;
            echo "</div></div></div>";
        }
        else{
            echo "<br>";
        }
        $totalamt = $ticketcount*200+$total;
        $tax = $totalamt;
        if(isset($gold))
        {
            if($gold=="gold")
            {
                echo "<div class='another-flex'><div class='bill-line'>Gold Membership Discount(15%)</div>";
                echo "<div class='disp-bill'>-&#8377;";
                printf("%d",0.15*$totalamt);
                echo "</div></div>";
                $disc = 0.15*$totalamt;
                $totalamt = $totalamt-$disc;
            }
            else if($gold=="silver")
            {
                echo "<div class='another-flex'><div class='bill-line'>Silver Membership Discount(8%)</div>";
                echo "<div class='disp-bill'>-&#8377;";
                printf("%d",0.08*$totalamt);
                echo "</div></div>";
                $disc = 0.08*$totalamt;
                $totalamt = $totalamt-$disc;
            }
            else{
                echo "<br>";
            }
        }
        ?>
        <div class="bill-line">GST(18%)</div><div class="tax">&#8377;<?php printf("%d",0.18*$tax);
            
            $totalamt = $totalamt+0.18*$tax; ?></div>
        <?php
        // Persist computed values to session so payment flow uses the same final amount
+        $_SESSION['foodAmount'] = isset($total) ? (int)$total : 0;
        $_SESSION['totalAmount'] = (int) round($totalamt);
        ?>
        <br><div class="bill-line">Total Amount </div><div class="tax">&#8377;<?php printf("%d",$totalamt);?></div>
        
        <form method="POST" action="../payment/payment.php">
    <input type="submit" name="book" value="Confirm Booking" class="continue-button align4">
</form>

<div id="ans"></div>
</main>

    <footer class="wholefooter">
       <div class="gototop"><a href="#top" class="gotop">Go Back To Top</a></div> 
       <div class="footer-container">
           <div class="to-flex">
            <h2 class="footer-title">
                MovieBazaar<br>
            </h2>
            <br><div class="address">
                <i class="fas fa-phone-alt"></i>
                <div class='the-actualadd'>+91 9082264345</div>
            </div>
            <br><div class="address">
                <i class="fas fa-envelope"></i>
                <div class='the-actualadd'><a href="mailto:donotreplyMovieBazaar@gmail.com" class="mail">MovieBazaar@gmail.com</a></div>
            </div>
            <br><div class="address">
                <i class="fas fa-map-marker-alt"></i>
                <div class='the-actualadd'>60 feet road near dmart<br>Mumbai<br>Bhayandar-401101<br>Maharashtra</div>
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