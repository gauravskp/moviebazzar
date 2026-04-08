<?php
session_start();
if(!isset($_SESSION["name"]))
header("location:../login.php");
$name=$gender=$phone=$email=$city = "";
$name=$_SESSION["name"];
$gender=$_SESSION["gender"];
$phone=$_SESSION["phone"];
$city=$_SESSION["city"];
$email=$_SESSION["email"];
$member=$_SESSION["member"];

// Include modern components
include __DIR__ . '/../includes/components/navbar.php';
include __DIR__ . '/../includes/components/footer.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="About MovieBazaar - World-class cinema experience">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us — MovieBazaar</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Modern CSS -->
    <link rel="stylesheet" href="../css/modern.css">
    <link rel="icon" href="../img/logo2.png">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/d3a7f46eb0.js" crossorigin="anonymous"></script>

    <style>
        body {
            background: var(--dark);
            color: var(--light);
        }
        
        /* Hero Section */
        .about-hero {
            height: 60vh;
            background: url('../img/aboutus/aboutus1.jpg') center/cover no-repeat;
            position: relative;
            margin-top: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        
        .about-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(229, 9, 20, 0.7), rgba(10, 10, 10, 0.8));
        }
        
        .about-hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            padding: var(--space-6);
        }
        
        .about-hero h1 {
            font-family: var(--font-heading);
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: var(--space-4);
            text-shadow: 0 4px 20px rgba(0,0,0,0.8);
        }
        
        .about-hero p {
            font-size: 1.3rem;
            color: var(--light-300);
        }
        
        /* Feature Cards */
        .features-section {
            padding: var(--space-12) 0;
        }
        
        .feature-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            padding: var(--space-8);
            height: 100%;
            border: 1px solid rgba(255,255,255,0.05);
            transition: all var(--transition-base);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 50px rgba(229, 9, 20, 0.3);
            border-color: var(--primary);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            margin-bottom: var(--space-4);
        }
        
        .feature-card h3 {
            font-family: var(--font-heading);
            font-size: 1.5rem;
            margin-bottom: var(--space-3);
            color: var(--primary);
        }
        
        .feature-card p {
            color: var(--light-400);
            line-height: 1.8;
        }
        
        /* Tech Section */
        .tech-section {
            padding: var(--space-12) 0;
            background: linear-gradient(180deg, rgba(15,15,15,1) 0%, var(--dark) 100%);
        }
        
        .tech-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: var(--space-6);
            margin-top: var(--space-8);
        }
        
        .tech-item {
            text-align: center;
            padding: var(--space-6);
            background: var(--glass-bg);
            border-radius: var(--radius-lg);
            transition: all var(--transition-base);
        }
        
        .tech-item:hover {
            background: var(--glass-bg-hover);
            transform: scale(1.05);
        }
        
        .tech-item img {
            max-width: 200px;
            height: auto;
            margin-bottom: var(--space-4);
            filter: brightness(1.2);
        }
        
        /* Terms Section */
        .terms-section {
            padding: var(--space-12) 0;
        }
        
        .terms-content {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            padding: var(--space-8);
            border-left: 4px solid var(--primary);
        }
        
        .terms-content h2 {
            font-family: var(--font-heading);
            color: var(--primary);
            margin-bottom: var(--space-6);
        }
        
        .terms-list {
            list-style: none;
            padding: 0;
            counter-reset: term-counter;
        }
        
        .terms-list li {
            counter-increment: term-counter;
            margin-bottom: var(--space-4);
            padding-left: var(--space-10);
            position: relative;
            color: var(--light-300);
            line-height: 1.8;
        }
        
        .terms-list li::before {
            content: counter(term-counter);
            position: absolute;
            left: 0;
            width: 40px;
            height: 40px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: white;
        }
        
        @media (max-width: 768px) {
            .about-hero h1 {
                font-size: 2.5rem;
            }
            
            .tech-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<?php if (!isset($flash)) $flash = null; include __DIR__ . '/../includes/flash.php'; ?>
<?php renderNavbar('aboutus', $name, $member); ?>

<!-- Hero Section -->
<section class="about-hero">
    <div class="about-hero-content">
        <h1>MovieBazaar</h1>
        <p>Experience cinema like never before with world-class technology and premium comfort</p>
    </div>
</section>

<!-- Features Section -->
<section class="features-section">
    <div class="container">
        <div style="text-align: center; margin-bottom: var(--space-10);">
            <h2 class="heading-xl" style="color: var(--primary); margin-bottom: var(--space-3);">
                Why Choose MovieBazaar?
            </h2>
            <p class="text-lg text-muted" style="max-width: 700px; margin: 0 auto;">
                We're committed to providing an unparalleled cinema experience with cutting-edge technology and exceptional service
            </p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-volume-up"></i>
                    </div>
                    <h3>Dolby Atmos® 7.1 Surround</h3>
                    <p>Our theatres are equipped with the latest Dolby Atmos® 7.1 Surround sound system, making the audio deeper, more precise, and truly immersive. Experience every whisper and explosion like never before.</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-film"></i>
                    </div>
                    <h3>IMAX & 4DX Experience</h3>
                    <p>A revolutionary cinematic experience that stimulates all your senses. From crystal-clear IMAX visuals to motion-synchronized 4DX seats, we bring movies to life in ways you've never imagined.</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-couch"></i>
                    </div>
                    <h3>Premium Seating</h3>
                    <p>Relax in our ergonomically designed recliner seats with ample legroom and adjustable positions. Enjoy ultimate comfort throughout your movie experience with cup holders and personal trays.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Technology Section -->
<section class="tech-section">
    <div class="container">
        <div style="text-align: center; margin-bottom: var(--space-8);">
            <h2 class="heading-xl" style="color: var(--primary);">
                <i class="fas fa-trophy"></i> World-Class Technology
            </h2>
            <p class="text-lg text-muted">Our theatres are equipped with the finest cinematic technology</p>
        </div>
        
        <div class="tech-grid">
            <div class="tech-item">
                <img src="../img/loginpage/dolby.png" alt="Dolby Atmos">
                <p class="text-muted">Immersive 3D Surround Sound</p>
            </div>
            <div class="tech-item">
                <img src="../img/loginpage/imax.png" alt="IMAX">
                <p class="text-muted">Crystal Clear Giant Screens</p>
            </div>
            <div class="tech-item">
                <img src="../img/loginpage/fourdx.png" alt="4DX">
                <p class="text-muted">Motion Synchronized Experience</p>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: var(--space-10);">
            <h3 class="heading-lg" style="color: var(--secondary); margin-bottom: var(--space-6);">
                <i class="fas fa-utensils"></i> Our Dining Partners
            </h3>
            <div style="display: flex; justify-content: center; gap: var(--space-8); flex-wrap: wrap;">
                <img src="../img/loginpage/blackburger.png" alt="Burger King" style="width: 100px; filter: brightness(1.2);">
                <img src="../img/loginpage/blackdomino.png" alt="Dominos" style="width: 100px; filter: brightness(1.2);">
                <img src="../img/loginpage/blackstar.jfif" alt="Starbucks" style="width: 100px; filter: brightness(1.2); border-radius: 50%;">
            </div>
        </div>
    </div>
</section>

<!-- Terms & Conditions Section -->
<section class="terms-section">
    <div class="container">
        <div class="terms-content">
            <h2><i class="fas fa-file-contract"></i> Terms and Conditions</h2>
            <p class="text-muted" style="margin-bottom: var(--space-6);">
                Please read the following terms carefully before booking your tickets:
            </p>
            
            <ol class="terms-list">
                <li>Children aged 3 and above will require a separate ticket.</li>
                <li>Items like carry bags, outside eatables, helmets, and large handbags are not allowed inside the theatres and are strictly prohibited.</li>
                <li>Items like laptops, cameras, knives, lighters, match boxes, cigarettes, firearms, and all types of inflammable objects are strictly prohibited.</li>
                <li>The user must ensure the correctness of all details of the booking before finally booking their tickets. MovieBazaar will accept no responsibility and will not issue a refund for wrong bookings that are the fault of the user. The Portal shall not cancel any bookings once the transaction is completed.</li>
                <li>Once the booking has been processed, the user will receive a confirmation email with all the relevant details. MovieBazaar is not responsible and will not issue a refund to the user for selecting the wrong tickets.</li>
                <li>3D glasses will be available at the cinema for 3D films and must be returned before you exit the premises. 3D Glasses are chargeable (refundable/non-refundable) as per individual cinema policies.</li>
                <li>Memberships once purchased (GOLD or SILVER) cannot be refunded. If a user is found to be violating membership rules, their membership shall be immediately revoked and they will be banned from becoming a member for 6 months.</li>
            </ol>
        </div>
    </div>
</section>

<?php renderFooter(); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
</html>