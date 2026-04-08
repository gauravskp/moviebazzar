<?php
session_start();

// Check if user is logged in
if(!isset($_SESSION["name"])) {
    header("location:../login.php");
    exit();
}

$name = $_SESSION["name"];
$gold = $_SESSION["member"];

// Handle membership purchase
require_once __DIR__ . '/../includes/connection.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Membership pricing (can be adjusted)
$GOLD_PRICE = 1000; // ₹1000 for Gold
$SILVER_PRICE = 600; // ₹600 for Silver

if(isset($_POST["gold"])) {
    // If already gold, just notify
    if ($gold === 'gold') {
        $_SESSION['flash'] = [ 'type' => 'info', 'message' => 'You are already a Gold member.' ];
        header("Location: ../index.php?r=membership");
        exit();
    }

    // Set pending membership purchase in session and redirect to payment
    $_SESSION['membership_pending'] = 'gold';
    $_SESSION['membershipAmount'] = $GOLD_PRICE;
    header("Location: ../payment/payment.php");
    exit();
}

if(isset($_POST["silver"])) {
    if ($gold === 'silver') {
        $_SESSION['flash'] = [ 'type' => 'info', 'message' => 'You are already a Silver member.' ];
        header("Location: ../index.php?r=membership");
        exit();
    }

    $_SESSION['membership_pending'] = 'silver';
    $_SESSION['membershipAmount'] = $SILVER_PRICE;
    header("Location: ../payment/payment.php");
    exit();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Membership Plans">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membership - MovieBazaar</title>
    <link href='../css/style.css' rel="stylesheet">
    <link href='../css/modern.css' rel="stylesheet">
    <link rel="icon" href="../img/logo2.png">
    <script src="https://kit.fontawesome.com/d3a7f46eb0.js" crossorigin="anonymous"></script>
    <script src="../js/index.js"></script>
    <style>
        .membership-hero {
            background: linear-gradient(135deg, #1a1a1a 0%, rgba(229, 9, 20, 0.2) 100%);
            padding: var(--space-20) 0 var(--space-16);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .membership-hero::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 215, 0, 0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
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
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .hero-content p {
            font-size: 1.3rem;
            color: var(--light-400);
            max-width: 700px;
            margin: 0 auto var(--space-8);
        }
        
        .membership-badges {
            display: flex;
            justify-content: center;
            gap: var(--space-8);
            flex-wrap: wrap;
        }
        
        .badge-display {
            position: relative;
        }
        
        .badge-img {
            width: 250px;
            height: auto;
            filter: drop-shadow(0 10px 30px rgba(0, 0, 0, 0.5));
            transition: transform var(--transition-base);
        }
        
        .badge-img:hover {
            transform: scale(1.1) rotate(5deg);
        }
        
        .plans-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: var(--space-12) var(--space-6);
        }
        
        .plans-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
            gap: var(--space-10);
        }
        
        .plan-card {
            background: var(--card-bg);
            border-radius: var(--radius-xl);
            padding: var(--space-8);
            border: 2px solid rgba(255, 255, 255, 0.05);
            position: relative;
            overflow: hidden;
            transition: all var(--transition-base);
        }
        
        .plan-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, var(--accent-color), transparent);
        }
        
        .plan-card.gold::before {
            --accent-color: #FFD700;
        }
        
        .plan-card.silver::before {
            --accent-color: #C0C0C0;
        }
        
        .plan-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
        }
        
        .plan-card.gold:hover {
            border-color: rgba(255, 215, 0, 0.5);
        }
        
        .plan-card.silver:hover {
            border-color: rgba(192, 192, 192, 0.5);
        }
        
        .plan-header {
            text-align: center;
            margin-bottom: var(--space-6);
            padding-bottom: var(--space-6);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .plan-icon {
            font-size: 4rem;
            margin-bottom: var(--space-4);
        }
        
        .plan-card.gold .plan-icon {
            color: #FFD700;
            text-shadow: 0 0 20px rgba(255, 215, 0, 0.5);
        }
        
        .plan-card.silver .plan-icon {
            color: #C0C0C0;
            text-shadow: 0 0 20px rgba(192, 192, 192, 0.5);
        }
        
        .plan-name {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: var(--space-3);
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .plan-card.gold .plan-name {
            background: linear-gradient(135deg, #FFD700, #FFA500);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .plan-card.silver .plan-name {
            background: linear-gradient(135deg, #C0C0C0, #808080);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .plan-price {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--light);
            margin-bottom: var(--space-2);
        }
        
        .plan-period {
            color: var(--light-400);
            font-size: 1rem;
        }
        
        .plan-features {
            list-style: none;
            margin-bottom: var(--space-8);
        }
        
        .feature {
            display: flex;
            align-items: flex-start;
            gap: var(--space-4);
            padding: var(--space-4);
            margin-bottom: var(--space-3);
            background: var(--glass-bg);
            border-radius: var(--radius-md);
            transition: all var(--transition-fast);
        }
        
        .feature:hover {
            background: rgba(255, 255, 255, 0.05);
            transform: translateX(8px);
        }
        
        .feature-icon {
            font-size: 1.5rem;
            min-width: 30px;
        }
        
        .plan-card.gold .feature-icon {
            color: #FFD700;
        }
        
        .plan-card.silver .feature-icon {
            color: #C0C0C0;
        }
        
        .feature-text {
            flex: 1;
            color: var(--light-300);
            font-size: 1.05rem;
            line-height: 1.6;
        }
        
        .plan-button {
            width: 100%;
            padding: var(--space-5);
            font-size: 1.2rem;
            font-weight: 700;
            border: none;
            border-radius: var(--radius-md);
            cursor: pointer;
            transition: all var(--transition-base);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .plan-card.gold .plan-button {
            background: linear-gradient(135deg, #FFD700, #FFA500);
            color: #1a1a1a;
            box-shadow: 0 4px 20px rgba(255, 215, 0, 0.4);
        }
        
        .plan-card.gold .plan-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(255, 215, 0, 0.6);
        }
        
        .plan-card.silver .plan-button {
            background: linear-gradient(135deg, #C0C0C0, #808080);
            color: #1a1a1a;
            box-shadow: 0 4px 20px rgba(192, 192, 192, 0.4);
        }
        
        .plan-card.silver .plan-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(192, 192, 192, 0.6);
        }
        
        .plan-button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none !important;
        }
        
        .current-badge {
            position: absolute;
            top: var(--space-6);
            right: var(--space-6);
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
            padding: var(--space-2) var(--space-4);
            border-radius: var(--radius-full);
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            box-shadow: 0 4px 12px rgba(34, 197, 94, 0.4);
        }
        
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }
            
            .plans-grid {
                grid-template-columns: 1fr;
            }
            
            .badge-img {
                width: 180px;
            }
        }
    </style>
</head>
<body>
<?php 
// Get flash from session if available
$flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : null;
if ($flash) {
    unset($_SESSION['flash']); // Clear it after reading
}
include __DIR__ . '/../includes/flash.php'; 
require_once __DIR__ . '/../includes/components/navbar.php';
renderNavbar('membership', $name, $gold);
?>
    
    <div class="membership-hero">
        <div class="hero-content">
            <h1><i class="fas fa-crown"></i> Membership</h1>
            <p>Unlock exclusive benefits and premium experiences with MovieBazaar membership plans</p>
            
            <div class="membership-badges">
                <div class="badge-display">
                    <img src="../img/membership/goldcard.png" alt="Gold Card" class="badge-img">
                </div>
                <div class="badge-display">
                    <img src="../img/membership/silvercard.png" alt="Silver Card" class="badge-img">
                </div>
            </div>
        </div>
    </div>
    
    <div class="plans-container">
        <div class="plans-grid">
            <!-- Gold Membership -->
            <div class="plan-card gold">
                <?php if($gold == "gold"): ?>
                    <div class="current-badge">
                        <i class="fas fa-check-circle"></i> Current Plan
                    </div>
                <?php endif; ?>
                
                <div class="plan-header">
                    <div class="plan-icon">
                        <i class="fas fa-crown"></i>
                    </div>
                    <h2 class="plan-name">Gold</h2>
                    <div class="plan-price">₹999</div>
                    <div class="plan-period">per month</div>
                </div>
                
                <ul class="plan-features">
                    <li class="feature">
                        <i class="fas fa-couch feature-icon"></i>
                        <span class="feature-text">Access to Premium lounge for 2 hours</span>
                    </li>
                    <li class="feature">
                        <i class="fas fa-utensils feature-icon"></i>
                        <span class="feature-text">Gourmet Menu with Live Kitchen</span>
                    </li>
                    <li class="feature">
                        <i class="fas fa-ticket-alt feature-icon"></i>
                        <span class="feature-text">Separate Counter for Gold Members</span>
                    </li>
                    <li class="feature">
                        <i class="fas fa-hamburger feature-icon"></i>
                        <span class="feature-text">30% discount at Burger King™</span>
                    </li>
                    <li class="feature">
                        <i class="fas fa-tag feature-icon"></i>
                        <span class="feature-text">15% Discount for online ticket booking</span>
                    </li>
                    <li class="feature">
                        <i class="fas fa-film feature-icon"></i>
                        <span class="feature-text">Get a complimentary ticket every month</span>
                    </li>
                    <li class="feature">
                        <i class="fas fa-comment feature-icon"></i>
                        <span class="feature-text">Your name will be displayed in gold</span>
                    </li>
                </ul>
                
                <form method="POST">
                    <button type="submit" name="gold" class="plan-button" <?php echo $gold == "gold" ? "disabled" : ""; ?>>
                        <?php 
                        if($gold == "gold") {
                            echo "Current Plan";
                        } elseif($gold == "silver") {
                            echo "Upgrade to Gold";
                        } else {
                            echo "Become a Gold Member";
                        }
                        ?>
                    </button>
                </form>
            </div>
            
            <!-- Silver Membership -->
            <div class="plan-card silver">
                <?php if($gold == "silver"): ?>
                    <div class="current-badge">
                        <i class="fas fa-check-circle"></i> Current Plan
                    </div>
                <?php endif; ?>
                
                <div class="plan-header">
                    <div class="plan-icon">
                        <i class="fas fa-medal"></i>
                    </div>
                    <h2 class="plan-name">Silver</h2>
                    <div class="plan-price">₹499</div>
                    <div class="plan-period">per month</div>
                </div>
                
                <ul class="plan-features">
                    <li class="feature">
                        <i class="fas fa-couch feature-icon"></i>
                        <span class="feature-text">Access to lounge for 1 hour</span>
                    </li>
                    <li class="feature">
                        <i class="fas fa-utensils feature-icon"></i>
                        <span class="feature-text">Complimentary Snacks</span>
                    </li>
                    <li class="feature">
                        <i class="fas fa-hamburger feature-icon"></i>
                        <span class="feature-text">15% discount at Burger King™</span>
                    </li>
                    <li class="feature">
                        <i class="fas fa-tag feature-icon"></i>
                        <span class="feature-text">10% Discount for online ticket booking</span>
                    </li>
                    <li class="feature">
                        <i class="fas fa-gift feature-icon"></i>
                        <span class="feature-text">Birthday special surprise</span>
                    </li>
                    <li class="feature">
                        <i class="fas fa-comment feature-icon"></i>
                        <span class="feature-text">Your name will be displayed in silver</span>
                    </li>
                </ul>
                
                <form method="POST">
                    <button type="submit" name="silver" class="plan-button" <?php echo $gold == "silver" || $gold == "gold" ? "disabled" : ""; ?>>
                        <?php 
                        if($gold == "silver") {
                            echo "Current Plan";
                        } elseif($gold == "gold") {
                            echo "Already Gold Member";
                        } else {
                            echo "Become a Silver Member";
                        }
                        ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <?php
    require_once __DIR__ . '/../includes/components/footer.php';
    renderFooter('../');
    ?>
</body>
</html>
