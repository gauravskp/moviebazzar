<?php
session_start();
$name=$gender=$phone=$email=$city = "";
$name=$_SESSION["name"];
$gender=$_SESSION["gender"];
$phone=$_SESSION["phone"];
$city=$_SESSION["city"];
$email=$_SESSION["email"];
$gold=$_SESSION["member"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="User Profile">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $name;?>'s Profile - MovieBazaar</title>
    <link href='../css/style.css' rel="stylesheet">
    <link href='../css/modern.css' rel="stylesheet">
    <link rel="icon" href="../img/logo2.png">
    <script src="https://kit.fontawesome.com/d3a7f46eb0.js" crossorigin="anonymous"></script>
    <script src="../js/index.js"></script>
    <style>
        .profile-hero {
            background: linear-gradient(135deg, var(--dark) 0%, rgba(229, 9, 20, 0.1) 100%);
            /* Use safe, responsive paddings to avoid extremely large values from theme variables */
            padding: 80px 0 48px;
            margin-top: 70px; /* space for sticky navbar */
            text-align: center;
            position: relative;
            overflow: hidden;
            box-sizing: border-box;
            width: 100%;
        }
        
        .profile-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 50%, rgba(229, 9, 20, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }
        
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto var(--space-6);
            font-size: 3rem;
            font-weight: 700;
            color: white;
            box-shadow: 0 8px 32px rgba(229, 9, 20, 0.3);
            position: relative;
            z-index: 1;
            flex-shrink: 0;
        }
        
        .profile-hero h1 {
            font-size: 2.5rem;
            color: var(--light);
            margin-bottom: var(--space-3);
            position: relative;
            z-index: 1;
            max-width: calc(100% - 40px);
            margin-left: auto;
            margin-right: auto;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .profile-hero .membership-badge {
            display: inline-flex;
            align-items: center;
            gap: var(--space-2);
            padding: var(--space-3) var(--space-6);
            background: var(--glass-bg);
            border-radius: var(--radius-full);
            font-weight: 600;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            max-width: 90%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .profile-hero .membership-badge.gold {
            background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
            color: #000;
        }
        
        .profile-hero .membership-badge.silver {
            background: linear-gradient(135deg, #C0C0C0 0%, #808080 100%);
            color: #000;
        }
        
        .profile-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 32px 20px;
            width: calc(100% - 40px);
        }
        
        .profile-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: var(--space-6);
            margin-bottom: var(--space-8);
        }
        
        .profile-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            padding: var(--space-6);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all var(--transition-base);
        }
        
        .profile-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(229, 9, 20, 0.2);
            border-color: var(--primary);
        }
        
        .profile-card-header {
            display: flex;
            align-items: center;
            gap: var(--space-4);
            margin-bottom: var(--space-5);
            padding-bottom: var(--space-4);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .profile-card-icon {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-md);
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: white;
        }
        
        .profile-card-title {
            font-size: 0.9rem;
            color: var(--light-400);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }
        
        .profile-card-value {
            font-size: 1.2rem;
            color: var(--light);
            font-weight: 500;
            line-height: 1.4;
        }
        
        .action-buttons {
            display: flex;
            gap: var(--space-4);
            flex-wrap: wrap;
        }
        
        .btn-primary,
        .btn-secondary {
            flex: 1;
            min-width: 200px;
            padding: var(--space-5) var(--space-8);
            border-radius: var(--radius-md);
            font-size: 1.05rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-3);
            transition: all var(--transition-base);
            border: none;
            cursor: pointer;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            box-shadow: 0 4px 16px rgba(229, 9, 20, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(229, 9, 20, 0.4);
            color: white;
        }
        
        .btn-secondary {
            background: var(--glass-bg);
            color: var(--light);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .btn-secondary:hover {
            background: var(--glass-bg-hover);
            border-color: var(--primary);
            color: var(--primary);
            transform: translateY(-2px);
        }
        
        @media (max-width: 768px) {
            .profile-hero h1 {
                font-size: 2rem;
            }
            
            .profile-avatar {
                width: 100px;
                height: 100px;
                font-size: 2.5rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn-primary,
            .btn-secondary {
                min-width: 100%;
            }
        }
    </style>
</head>
<body>
<?php 
if (!isset($flash)) $flash = null; 
include __DIR__ . '/../includes/flash.php'; 
require_once __DIR__ . '/../includes/components/navbar.php';
renderNavbar('home', $name, $gold);
?>
    
    <div class="profile-hero">
        <div class="profile-avatar">
            <?php echo strtoupper(substr($name, 0, 1)); ?>
        </div>
        <h1><?php echo htmlspecialchars($name); ?>'s Profile</h1>
        <?php 
        if (!isset($gold) || $gold === "none") {
            echo '<div class="membership-badge"><i class="fas fa-user"></i> Regular Member</div>';
        } elseif ($gold === "gold") {
            echo '<div class="membership-badge gold"><i class="fas fa-crown"></i> GOLD Member</div>';
        } else {
            echo '<div class="membership-badge silver"><i class="fas fa-medal"></i> SILVER Member</div>';
        }
        ?>
    </div>
    
    <div class="profile-container">
        <div class="profile-grid">
            <div class="profile-card">
                <div class="profile-card-header">
                    <div class="profile-card-icon">
                        <i class="<?php echo $gender === 'Male' ? 'fas fa-mars' : 'fas fa-venus'; ?>"></i>
                    </div>
                    <div class="profile-card-title">Gender</div>
                </div>
                <div class="profile-card-value"><?php echo htmlspecialchars($gender); ?></div>
            </div>
            
            <div class="profile-card">
                <div class="profile-card-header">
                    <div class="profile-card-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div class="profile-card-title">Phone Number</div>
                </div>
                <div class="profile-card-value"><?php echo htmlspecialchars($phone); ?></div>
            </div>
            
            <div class="profile-card">
                <div class="profile-card-header">
                    <div class="profile-card-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="profile-card-title">Email Address</div>
                </div>
                <div class="profile-card-value" style="word-break: break-word;"><?php echo htmlspecialchars($email); ?></div>
            </div>
            
            <div class="profile-card">
                <div class="profile-card-header">
                    <div class="profile-card-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="profile-card-title">City</div>
                </div>
                <div class="profile-card-value"><?php echo htmlspecialchars($city); ?></div>
            </div>
        </div>
        
        <div class="action-buttons">
            <a href="../index.php?r=index" class="btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Back to Home
            </a>
        </div>
    </div>
    
    <?php
    
    require_once __DIR__ . '/../includes/components/footer.php';
    renderFooter('../');
    ?>
</body>
</html>