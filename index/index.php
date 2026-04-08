<?php
session_start();
if (!isset($_SESSION["name"])) header("location:../login.php");

$name   = $_SESSION["name"];
$gender = $_SESSION["gender"];
$phone  = $_SESSION["phone"];
$city   = $_SESSION["city"];
$email  = $_SESSION["email"];
$member = $_SESSION["member"];
setcookie("name", $name, time() + 3600, "../cookies/");

// Check for payment success
if (isset($_GET['payment']) && $_GET['payment'] === 'success') {
    $_SESSION['flash'] = [
        'type' => 'success',
        'message' => 'Payment successful! Your booking is confirmed. Thank you for choosing MovieBazaar!'
    ];
    
    // Clear booking session data
    unset($_SESSION["movie"]);
    unset($_SESSION["moviecode"]);
    unset($_SESSION["date"]);
    unset($_SESSION["time"]);
    unset($_SESSION["selectedSeats"]);
    unset($_SESSION["food"]);
    unset($_SESSION["foodAmount"]);
    unset($_SESSION["totalAmount"]);
    
    // Redirect to clean URL
    header("location:../index.php?r=index");
    exit();
}

// Include modern components
include __DIR__ . '/../includes/components/navbar.php';
include __DIR__ . '/../includes/components/movie-card.php';
include __DIR__ . '/../includes/components/footer.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>MovieBazaar — Home</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Icons -->
  <script src="https://kit.fontawesome.com/d3a7f46eb0.js" crossorigin="anonymous"></script>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <!-- Modern CSS -->
  <link rel="stylesheet" href="../css/modern.css">
  <link rel="icon" href="../img/logo2.png">

  <style>
    /* Hero Carousel */
    .hero-carousel {
      margin-top: 70px;
      position: relative;
    }
    
    .carousel-item {
      height: 75vh;
      position: relative;
    }
    
    .carousel-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      filter: brightness(50%);
    }
    
    .carousel-caption {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      text-align: center;
      width: 100%;
    }
    
    .carousel-caption h1 {
      font-family: var(--font-heading);
      font-size: 3.5rem;
      font-weight: 700;
      text-shadow: 0 4px 20px rgba(0,0,0,0.8);
      margin-bottom: var(--space-4);
      animation: fadeIn 1s ease-in;
    }
    
    .carousel-caption p {
      font-size: 1.3rem;
      max-width: 600px;
      margin: 0 auto var(--space-6);
      color: var(--light-300);
    }
    
    .hero-cta {
      display: inline-flex;
      gap: var(--space-4);
    }
    
    /* Membership Section */
    .membership-section {
      padding: var(--space-12) 0;
      background: linear-gradient(180deg, var(--dark) 0%, rgba(15,15,15,1) 100%);
    }
    
    .membership-cards {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: var(--space-6);
      max-width: 1000px;
      margin: 0 auto;
    }
    
    .member-card {
      background: var(--card-bg);
      border-radius: var(--radius-lg);
      padding: var(--space-8);
      text-align: center;
      border: 2px solid rgba(255,255,255,0.05);
      transition: all var(--transition-base);
      position: relative;
      overflow: hidden;
    }
    
    .member-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--secondary), var(--secondary));
    }
    
    .member-card.gold::before {
      background: linear-gradient(90deg, #ffd700, #ffed4e);
    }
    
    .member-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 50px rgba(229, 9, 20, 0.3);
      border-color: var(--primary);
    }
    
    .member-card img {
      width: 100px;
      height: 100px;
      margin-bottom: var(--space-4);
    }
    
    .member-card h3 {
      font-family: var(--font-heading);
      font-size: 2rem;
      margin-bottom: var(--space-4);
    }
    
    .member-card.gold h3 {
      color: #ffd700;
    }
    
    .member-card.silver h3 {
      color: #c0c0c0;
    }
    
    .member-benefits {
      list-style: none;
      padding: 0;
      margin: var(--space-6) 0;
      text-align: left;
    }
    
    .member-benefits li {
      display: flex;
      align-items: center;
      gap: var(--space-3);
      padding: var(--space-3);
      margin-bottom: var(--space-2);
      background: rgba(255,255,255,0.03);
      border-radius: var(--radius-md);
      color: var(--light-300);
    }
    
    .member-benefits i {
      color: var(--primary);
      font-size: 1.2rem;
    }
    
    @media (max-width: 768px) {
      .carousel-caption h1 {
        font-size: 2rem;
      }
      
      .membership-cards {
        grid-template-columns: 1fr;
      }
      
      .hero-cta {
        flex-direction: column;
      }
    }
  </style>
</head>

<body>
<?php renderNavbar('home', $name, $member); ?>


<!-- Hero Carousel -->
<div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
  </div>
  
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="../img/slider/pic1.jpg" class="d-block w-100" alt="Cinema Experience">
      <div class="carousel-caption">
        <h1>Feel the Magic of Cinema</h1>
        <p>Experience movies like never before with state-of-the-art technology and premium comfort</p>
        <div class="hero-cta">
          <a href="#now-showing" class="btn btn-primary btn-lg">
            <i class="fas fa-ticket-alt"></i> Book Now
          </a>
          <a href="../index.php?r=membership" class="btn btn-outline btn-lg">
            <i class="fas fa-crown"></i> Get Membership
          </a>
        </div>
      </div>
    </div>
    <div class="carousel-item">
      <img src="../img/slider/pic2.jpg" class="d-block w-100" alt="Premium Experience">
      <div class="carousel-caption">
        <h1>Premium Experience, Every Time</h1>
        <p>Enjoy luxury seating, gourmet dining, and exclusive benefits</p>
        <div class="hero-cta">
          <a href="../index.php?r=dining" class="btn btn-primary btn-lg">
            <i class="fas fa-utensils"></i> Explore Dining
          </a>
        </div>
      </div>
    </div>
    <div class="carousel-item">
      <img src="../img/slider/pic3.jpg" class="d-block w-100" alt="Movies Come Alive">
      <div class="carousel-caption">
        <h1>Where Movies Come Alive</h1>
        <p>Immerse yourself in stunning visuals and crystal-clear surround sound</p>
        <div class="hero-cta">
          <a href="#now-showing" class="btn btn-primary btn-lg">
            <i class="fas fa-film"></i> See What's Playing
          </a>
        </div>
      </div>
    </div>
  </div>
  
  <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<!-- Now Showing Section -->
<section id="now-showing" class="container" style="padding: var(--space-12) var(--space-4);">
  <div style="text-align: center; margin-bottom: var(--space-8);">
    <h2 class="heading-xl" style="color: var(--primary); margin-bottom: var(--space-3);">
      <i class="fas fa-film"></i> Now Showing
    </h2>
    <p class="text-lg text-muted" style="max-width: 600px; margin: 0 auto;">
      Catch the latest blockbusters and fan favorites in our premium theaters
    </p>
  </div>
  
  <?php
  $movies = [
    [
      'title' => 'Stree 2: Sarkate Ka Aatank',
      'image' => '../img/movies/Stree2.jfif',
      'rating' => '8.2',
      'genre' => 'Horror, Comedy',
      'duration' => '2h 27m',
      'language' => 'Hindi',
      'link' => '../index.php?r=movie-stree2',
      'cast' => ['Rajkummar Rao', 'Shraddha Kapoor', 'Pankaj Tripathi']
    ],
    [
      'title' => 'Yudhra',
      'image' => '../img/movies/yudhra.jpg',
      'rating' => '7.5',
      'genre' => 'Action, Thriller',
      'duration' => '2h 15m',
      'language' => 'Hindi',
      'link' => '../index.php?r=movie-yudhra',
      'cast' => ['Siddhant Chaturvedi', 'Malavika Mohanan', 'Raghav Juyal']
    ],
    [
      'title' => 'Veer Zaara',
      'image' => '../img/movies/veerzaara.jpg',
      'rating' => '8.9',
      'genre' => 'Romance, Drama',
      'duration' => '3h 12m',
      'language' => 'Hindi',
      'link' => '../index.php?r=movie-veerzaara',
      'cast' => ['Shah Rukh Khan', 'Preity Zinta', 'Rani Mukerji']
    ],
    [
      'title' => 'Pushpa 2: The Rule',
      'image' => '../img/movies/Pushpa_2-_The_Rule.jpg',
      'rating' => '8.7',
      'genre' => 'Action, Drama',
      'duration' => '2h 45m',
      'language' => 'Telugu, Hindi',
      'link' => '../index.php?r=movie-pushpa2',
      'cast' => ['Allu Arjun', 'Rashmika Mandanna', 'Fahadh Faasil']
    ]
  ];
  
  renderMovieGrid($movies, 4);
  ?>
</section>

<!-- Membership Section -->
<section class="membership-section">
  <div class="container">
    <div style="text-align: center; margin-bottom: var(--space-10);">
      <h2 class="heading-xl" style="color: var(--primary); margin-bottom: var(--space-3);">
        <i class="fas fa-crown"></i> Exclusive Membership Plans
      </h2>
      <p class="text-lg text-muted" style="max-width: 700px; margin: 0 auto;">
        Unlock premium benefits, exclusive lounges, and special discounts with our membership plans
      </p>
    </div>
    
    <div class="membership-cards">
      <div class="member-card gold">
        <img src="../img/membership/gold.png" alt="Gold Membership">
        <h3>Gold Membership</h3>
        <p class="text-muted">Premium tier with maximum benefits</p>
        
        <ul class="member-benefits">
          <li>
            <i class="fas fa-couch"></i>
            <span>Premium Lounge Access (2 hours before show)</span>
          </li>
          <li>
            <i class="fas fa-utensils"></i>
            <span>Complimentary Gourmet Menu Selection</span>
          </li>
          <li>
            <i class="fas fa-ticket-alt"></i>
            <span>Priority Booking & Dedicated Counter</span>
          </li>
          <li>
            <i class="fas fa-hamburger"></i>
            <span>30% Off at Burger King & Domino's</span>
          </li>
          <li>
            <i class="fas fa-coffee"></i>
            <span>20% Off at Starbucks</span>
          </li>
          <li>
            <i class="fas fa-gift"></i>
            <span>Birthday Special Vouchers</span>
          </li>
        </ul>
        
        <a href="../index.php?r=membership" class="btn btn-primary" style="width: 100%; margin-top: var(--space-4);">
          <i class="fas fa-crown"></i> Upgrade to Gold
        </a>
      </div>
      
      <div class="member-card silver">
        <img src="../img/membership/silver.png" alt="Silver Membership">
        <h3>Silver Membership</h3>
        <p class="text-muted">Great value with essential perks</p>
        
        <ul class="member-benefits">
          <li>
            <i class="fas fa-couch"></i>
            <span>Premium Lounge Access (1 hour before show)</span>
          </li>
          <li>
            <i class="fas fa-utensils"></i>
            <span>Access to Gourmet Menu</span>
          </li>
          <li>
            <i class="fas fa-ticket-alt"></i>
            <span>Silver Counter Priority Booking</span>
          </li>
          <li>
            <i class="fas fa-hamburger"></i>
            <span>15% Off at Burger King & Domino's</span>
          </li>
          <li>
            <i class="fas fa-coffee"></i>
            <span>10% Off at Starbucks</span>
          </li>
          <li>
            <i class="fas fa-tags"></i>
            <span>Special Seasonal Offers</span>
          </li>
        </ul>
        
        <a href="../index.php?r=membership" class="btn btn-outline" style="width: 100%; margin-top: var(--space-4);">
          <i class="fas fa-star"></i> Upgrade to Silver
        </a>
      </div>
    </div>
  </div>
</section>

<?php renderFooter(); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
