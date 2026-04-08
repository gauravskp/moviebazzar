<?php
session_start();

// Check if user is logged in
if(!isset($_SESSION["name"])) {
    header("location:../login.php");
    exit();
}

$name = $_SESSION["name"];
$gold = $_SESSION["member"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Dining Partners">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dining - MovieBazaar</title>
    <link href='../css/style.css' rel="stylesheet">
    <link href='../css/modern.css' rel="stylesheet">
    <link rel="icon" href="../img/logo2.png">
    <script src="https://kit.fontawesome.com/d3a7f46eb0.js" crossorigin="anonymous"></script>
    <script src="../js/index.js"></script>
    <style>
        .dining-hero {
            background: linear-gradient(135deg, var(--dark) 0%, rgba(229, 9, 20, 0.1) 100%);
            padding: var(--space-20) 0 var(--space-12);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .dining-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 50% 50%, rgba(229, 9, 20, 0.15) 0%, transparent 70%);
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
        }
        
        .hero-content h1 {
            font-size: 3.5rem;
            color: var(--light);
            margin-bottom: var(--space-4);
            font-weight: 800;
        }
        
        .hero-content p {
            font-size: 1.3rem;
            color: var(--light-400);
            max-width: 600px;
            margin: 0 auto;
        }
        
        .partners-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: var(--space-12) var(--space-6);
        }
        
        .partner-card {
            background: var(--card-bg);
            border-radius: var(--radius-xl);
            padding: 0;
            margin-bottom: var(--space-12);
            border: 1px solid rgba(255, 255, 255, 0.05);
            overflow: hidden;
            transition: all var(--transition-base);
        }
        
        .partner-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
            border-color: rgba(229, 9, 20, 0.3);
        }
        
        .partner-banner {
            width: 100%;
            height: 400px;
            object-fit: cover;
            display: block;
        }
        
        .partner-content {
            padding: var(--space-8);
        }
        
        .partner-header {
            display: flex;
            align-items: center;
            gap: var(--space-4);
            margin-bottom: var(--space-6);
        }
        
        .partner-logo {
            width: 80px;
            height: 80px;
            object-fit: contain;
            background: white;
            padding: var(--space-3);
            border-radius: var(--radius-lg);
        }
        
        .partner-name {
            flex: 1;
        }
        
        .partner-name h2 {
            font-size: 2rem;
            color: var(--light);
            margin-bottom: var(--space-2);
        }
        
        .partner-tagline {
            font-size: 1rem;
            color: var(--primary);
            font-weight: 600;
            font-style: italic;
        }
        
        .partner-description {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--light-300);
            margin-bottom: var(--space-6);
        }
        
        .partner-features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: var(--space-4);
            margin-bottom: var(--space-6);
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            gap: var(--space-3);
            padding: var(--space-4);
            background: var(--glass-bg);
            border-radius: var(--radius-md);
        }
        
        .feature-item i {
            font-size: 1.5rem;
            color: var(--primary);
        }
        
        .visit-link {
            display: inline-flex;
            align-items: center;
            gap: var(--space-3);
            padding: var(--space-4) var(--space-8);
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            font-weight: 700;
            border-radius: var(--radius-md);
            transition: all var(--transition-base);
            box-shadow: 0 4px 16px rgba(229, 9, 20, 0.3);
        }
        
        .visit-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(229, 9, 20, 0.5);
        }
        
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }
            
            .partner-banner {
                height: 250px;
            }
            
            .partner-header {
                flex-direction: column;
                text-align: center;
            }
            
            .partner-features {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<?php 
if (!isset($flash)) $flash = null; 
include __DIR__ . '/../includes/flash.php'; 
require_once __DIR__ . '/../includes/components/navbar.php';
renderNavbar('dining', $name, $gold);
?>
    
    <div class="dining-hero">
        <div class="hero-content">
            <h1><i class="fas fa-utensils"></i> Dining Partners</h1>
            <p>Enjoy delicious meals from our premium food partners while you watch your favorite movies</p>
        </div>
    </div>
    
    <div class="partners-container">
        <!-- Starbucks -->
        <div class="partner-card">
            <img src="../img/dining/star3.png" alt="Starbucks" class="partner-banner">
            <div class="partner-content">
                <div class="partner-header">
                    <img src="../img/dining/starbucks.png" alt="Starbucks Logo" class="partner-logo">
                    <div class="partner-name">
                        <h2>MovieBazaar × Starbucks</h2>
                        <p class="partner-tagline">"It's just a moment in time – one hand reaching over the counter to present a cup to another"</p>
                    </div>
                </div>
                
                <p class="partner-description">
                    Delicious, handcrafted beverages and great-tasting food. The secret to making life better. 
                    Amazing coffees from around the world. Handcrafted beverages to discover and enjoy. 
                    We love bringing you these things. Experience premium coffee and snacks that perfectly complement your movie experience.
                </p>
                
                <div class="partner-features">
                    <div class="feature-item">
                        <i class="fas fa-coffee"></i>
                        <span>Handcrafted Beverages</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-birthday-cake"></i>
                        <span>Delicious Pastries</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-star"></i>
                        <span>Premium Quality</span>
                    </div>
                </div>
                
                <a href="https://www.starbucks.in/" target="_blank" class="visit-link">
                    <i class="fas fa-external-link-alt"></i>
                    Visit Starbucks
                </a>
            </div>
        </div>
        
        <!-- Dominos -->
        <div class="partner-card">
            <img src="../img/dining/dominos.png" alt="Dominos" class="partner-banner">
            <div class="partner-content">
                <div class="partner-header">
                    <img src="../img/dining/dominofood.jpg" alt="Dominos Logo" class="partner-logo">
                    <div class="partner-name">
                        <h2>MovieBazaar × Domino's Pizza</h2>
                        <p class="partner-tagline">"Delivering happiness, one slice at a time"</p>
                    </div>
                </div>
                
                <p class="partner-description">
                    Domino's Pizza is the biggest pizza delivery company in the United States and a worldwide leader with 17,100 stores in over 90 countries. 
                    Our menu features pizza, pasta, oven-baked sandwiches, chicken wings, boneless chicken, salads, breadsticks, cheesesticks, 
                    and a variety of delicious desserts. Experience the authentic Domino's flavor at MovieBazaar.
                </p>
                
                <div class="partner-features">
                    <div class="feature-item">
                        <i class="fas fa-pizza-slice"></i>
                        <span>Fresh Hot Pizza</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-clock"></i>
                        <span>Quick Service</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-drumstick-bite"></i>
                        <span>Wings & Sides</span>
                    </div>
                </div>
                
                <a href="https://www.dominos.co.in/" target="_blank" class="visit-link">
                    <i class="fas fa-external-link-alt"></i>
                    Visit Domino's
                </a>
            </div>
        </div>
        
        <!-- Burger King -->
        <div class="partner-card">
            <img src="../img/dining/burger2.jfif" alt="Burger King" class="partner-banner">
            <div class="partner-content">
                <div class="partner-header">
                    <img src="../img/loginpage/burgerkingcolor.jpg" alt="Burger King Logo" class="partner-logo">
                    <div class="partner-name">
                        <h2>MovieBazaar × Burger King</h2>
                        <p class="partner-tagline">"Great Food Comes First"</p>
                    </div>
                </div>
                
                <p class="partner-description">
                    Our restaurants are known for serving high-quality, great-tasting, and affordable food. 
                    Founded in 1954, BURGER KING® is the second largest fast food hamburger chain in the world 
                    with about 18,000 restaurants operating in more than 100 countries. Enjoy flame-grilled perfection 
                    that makes every movie experience even better.
                </p>
                
                <div class="partner-features">
                    <div class="feature-item">
                        <i class="fas fa-hamburger"></i>
                        <span>Flame-Grilled Burgers</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-fire"></i>
                        <span>Made Fresh Daily</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-tag"></i>
                        <span>Special Offers</span>
                    </div>
                </div>
                
                <a href="https://www.burgerking.in/" target="_blank" class="visit-link">
                    <i class="fas fa-external-link-alt"></i>
                    Visit Burger King
                </a>
            </div>
        </div>
    </div>
    
    <?php
    require_once __DIR__ . '/../includes/components/footer.php';
    renderFooter('../');
    ?>
</body>
</html>
