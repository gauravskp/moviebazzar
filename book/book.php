<?php
session_start();

// Check if user is logged in
if(!isset($_SESSION["name"])) {
    header("location:../login.php");
    exit();
}

// Handle form submission BEFORE any HTML output
if(isset($_POST["date"]) && isset($_POST["time"]))
{
    // Store booking details in session
    $_SESSION["date"] = $_POST["date"];
    $_SESSION["time"] = $_POST["time"];
    
    // Redirect to seat selection
    // Use router URL to ensure proper routing
    header("location:../index.php?r=seat");
    echo '<script>window.location.href="../index.php?r=seat";</script>';
    echo '<noscript><meta http-equiv="refresh" content="0;url=../index.php?r=seat"></noscript>';
    exit();
}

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
    <meta name="description" content="Book Movie Tickets">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book <?php echo htmlspecialchars($movie); ?> - MovieBazaar</title>
    <link href='../css/style.css' rel="stylesheet">
    <link href='../css/modern.css' rel="stylesheet">
    <link rel="icon" href="../img/logo2.png">
    <script src="https://kit.fontawesome.com/d3a7f46eb0.js" crossorigin="anonymous"></script>
    <script src="../js/index.js"></script>
    <style>
        .booking-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: var(--space-12) var(--space-6);
        }
        
        .booking-header {
            text-align: center;
            margin-bottom: var(--space-10);
        }
        
        .booking-header h1 {
            font-size: 2.5rem;
            color: var(--light);
            margin-bottom: var(--space-3);
        }
        
        .booking-header p {
            color: var(--light-400);
            font-size: 1.05rem;
        }
        
        .booking-grid {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: var(--space-8);
            align-items: start;
        }
        
        .booking-form-section {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            padding: var(--space-8);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .movie-summary-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.05);
            position: sticky;
            top: 100px;
        }
        
        .movie-summary-poster {
            width: 100%;
            height: 500px;
            object-fit: cover;
        }
        
        .movie-summary-info {
            padding: var(--space-6);
        }
        
        .movie-summary-info h3 {
            font-size: 1.5rem;
            color: var(--light);
            margin-bottom: var(--space-4);
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: var(--space-3) 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            color: var(--light-300);
        }
        
        .summary-item:last-child {
            border-bottom: none;
        }
        
        .summary-label {
            font-weight: 600;
            color: var(--light-400);
        }
        
        .summary-value {
            color: var(--light);
        }
        
        .form-section {
            margin-bottom: var(--space-8);
        }
        
        .form-section h3 {
            font-size: 1.3rem;
            color: var(--primary);
            margin-bottom: var(--space-5);
            display: flex;
            align-items: center;
            gap: var(--space-3);
        }
        
        .date-options {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: var(--space-4);
            margin-bottom: var(--space-6);
        }
        
        .date-option {
            position: relative;
            cursor: pointer;
        }
        
        .date-option input[type="radio"] {
            position: absolute;
            opacity: 0;
        }
        
        .date-option-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: var(--space-5);
            background: rgba(255, 255, 255, 0.03);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: var(--radius-md);
            transition: all var(--transition-base);
            text-align: center;
        }
        
        .date-option input[type="radio"]:checked + .date-option-label {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(229, 9, 20, 0.3);
        }
        
        .date-option-label:hover {
            border-color: var(--primary);
            background: rgba(229, 9, 20, 0.1);
        }
        
        .date-day {
            font-size: 0.85rem;
            color: var(--light-400);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: var(--space-2);
        }
        
        .date-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--light);
        }
        
        .time-options {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: var(--space-4);
        }
        
        .time-option {
            position: relative;
            cursor: pointer;
        }
        
        .time-option input[type="radio"] {
            position: absolute;
            opacity: 0;
        }
        
        .time-option-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-3);
            padding: var(--space-5);
            background: rgba(255, 255, 255, 0.03);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: var(--radius-md);
            transition: all var(--transition-base);
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--light);
        }
        
        .time-option input[type="radio"]:checked + .time-option-label {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(229, 9, 20, 0.3);
        }
        
        .time-option-label:hover {
            border-color: var(--primary);
            background: rgba(229, 9, 20, 0.1);
        }
        
        .submit-btn {
            width: 100%;
            padding: var(--space-6);
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            font-size: 1.2rem;
            font-weight: 700;
            border: none;
            border-radius: var(--radius-md);
            cursor: pointer;
            transition: all var(--transition-base);
            box-shadow: 0 4px 16px rgba(229, 9, 20, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-3);
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(229, 9, 20, 0.5);
        }
        
        .submit-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }
        
        @media (max-width: 968px) {
            .booking-grid {
                grid-template-columns: 1fr;
            }
            
            .movie-summary-card {
                position: static;
                order: -1;
            }
            
            .movie-summary-poster {
                height: 400px;
            }
        }
        
        @media (max-width: 768px) {
            .booking-header h1 {
                font-size: 2rem;
            }
            
            .date-options {
                grid-template-columns: 1fr;
            }
            
            .time-options {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <script>
        function validateBooking() {
            const date = document.querySelector('input[name="date"]:checked');
            const time = document.querySelector('input[name="time"]:checked');
            
            if (!date || !time) {
                alert('Please select both date and time');
                return false;
            }
            
            return true;
        }
    </script>
</head>
<body>
<?php 
if (!isset($flash)) $flash = null; 
include __DIR__ . '/../includes/flash.php'; 
require_once __DIR__ . '/../includes/components/navbar.php';
renderNavbar('home', $name, $gold);
?>
    
    <div class="booking-container">
        <div class="booking-header">
            <h1><i class="fas fa-ticket-alt" style="color: var(--primary);"></i> Book Your Tickets</h1>
            <p>Select your preferred date and showtime</p>
        </div>
        
        <div class="booking-grid">
            <div class="booking-form-section">
                <form method="POST" name="bookingdetails" onsubmit="return validateBooking()">
                    <div class="form-section">
                        <h3>
                            <i class="fas fa-calendar-alt"></i>
                            Select Date
                        </h3>
                        <div class="date-options">
                            <div class="date-option">
                                <input type="radio" id="date1" name="date" value="aug1" required>
                                <label for="date1" class="date-option-label">
                                    <span class="date-day">Thursday</span>
                                    <span class="date-number">OCT 3</span>
                                </label>
                            </div>
                            <div class="date-option">
                                <input type="radio" id="date2" name="date" value="aug2" required>
                                <label for="date2" class="date-option-label">
                                    <span class="date-day">Friday</span>
                                    <span class="date-number">OCT 4</span>
                                </label>
                            </div>
                            <div class="date-option">
                                <input type="radio" id="date3" name="date" value="aug3" required>
                                <label for="date3" class="date-option-label">
                                    <span class="date-day">Saturday</span>
                                    <span class="date-number">OCT 5</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h3>
                            <i class="fas fa-clock"></i>
                            Select Showtime
                        </h3>
                        <div class="time-options">
                            <div class="time-option">
                                <input type="radio" id="time1" name="time" value="morn" required>
                                <label for="time1" class="time-option-label">
                                    <i class="fas fa-sun"></i>
                                    4:30 PM
                                </label>
                            </div>
                            <div class="time-option">
                                <input type="radio" id="time2" name="time" value="even" required>
                                <label for="time2" class="time-option-label">
                                    <i class="fas fa-moon"></i>
                                    7:30 PM
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-arrow-right"></i>
                        Continue to Seat Selection
                    </button>
                </form>
            </div>
            
            <div class="movie-summary-card">
                <?php 
                $imageExtension = ($moviecode == "Stree2") ? ".jfif" : ".jpg";
                echo "<img class='movie-summary-poster' src='../img/movies/{$moviecode}{$imageExtension}' alt='" . htmlspecialchars($movie) . "'>";
                ?>
                <div class="movie-summary-info">
                    <h3><?php echo htmlspecialchars($movie); ?></h3>
                    <div class="summary-item">
                        <span class="summary-label"><i class="fas fa-building"></i> Theatre</span>
                        <span class="summary-value">Maxus Mall</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label"><i class="fas fa-film"></i> Movie</span>
                        <span class="summary-value"><?php echo htmlspecialchars($movie); ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label"><i class="fas fa-user"></i> Name</span>
                        <span class="summary-value"><?php echo htmlspecialchars($name); ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label"><i class="fas fa-crown"></i> Membership</span>
                        <span class="summary-value">
                            <?php 
                            if($gold=="gold")
                                echo '<span style="color: #FFD700; font-weight: 700;">GOLD Member</span>';
                            else if($gold=="silver")
                                echo '<span style="color: #C0C0C0; font-weight: 700;">SILVER Member</span>';
                            else
                                echo "Regular";
                            ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php
    require_once __DIR__ . '/../includes/components/footer.php';
    renderFooter('../');
    ?>
</body>
</html>
