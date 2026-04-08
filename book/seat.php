<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION["name"])) {
    header("location:../login.php");
    exit();
}

// Check if booking details exist (date and time from book.php)
if (!isset($_SESSION["date"]) || !isset($_SESSION["time"]) || !isset($_SESSION["movie"]) || !isset($_SESSION["moviecode"])) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Please select date and time first!'
    ];
    header("location:book.php");
    exit();
}

// Database connection
require_once __DIR__ . '/../includes/connection.php';

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get session variables
$name = $_SESSION["name"];
$gender = $_SESSION["gender"];
$phone = $_SESSION["phone"];
$city = $_SESSION["city"];
$email = $_SESSION["email"];
$gold = $_SESSION["member"];
$movie = $_SESSION["movie"];
$date = $_SESSION["date"];
$time = $_SESSION["time"];
$moviecode = $_SESSION["moviecode"];

// Create seats table if it doesn't exist
$tableName = $date . $time . $moviecode;
$createTableSQL = "CREATE TABLE IF NOT EXISTS `" . $tableName . "` (
    seat VARCHAR(10) PRIMARY KEY,
    booked VARCHAR(50) DEFAULT 'not',
    name VARCHAR(100) DEFAULT NULL,
    paid VARCHAR(50) DEFAULT 'not',
    payment_id VARCHAR(255) DEFAULT NULL
)";

if ($conn->query($createTableSQL) === TRUE) {
    // Check if table is empty (newly created), then populate with 100 seats
    $checkSQL = "SELECT COUNT(*) as count FROM `" . $tableName . "`";
    $result = $conn->query($checkSQL);
    $row = $result->fetch_assoc();
    
    if ($row['count'] == 0) {
        // Insert 100 seats (10 rows x 10 columns)
        for ($i = 1; $i <= 10; $i++) {
            for ($j = 1; $j <= 10; $j++) {
                $seatNumber = $i . $j;
                $insertSQL = "INSERT INTO `" . $tableName . "` (seat, booked, name, paid) VALUES ('" . $seatNumber . "', 'not', NULL, 'not')";
                $conn->query($insertSQL);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Select Your Seats">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seat Selection - MovieBazaar</title>
    <link href='../css/style.css' rel="stylesheet">
    <link href='../css/modern.css' rel="stylesheet">
    <link rel="icon" href="../img/logo2.png">
    <script src="https://kit.fontawesome.com/d3a7f46eb0.js" crossorigin="anonymous"></script>
    <script src="../js/index.js"></script>
    <style>
        .seat-selection-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: var(--space-12) var(--space-6);
        }
        
        .seat-header {
            text-align: center;
            margin-bottom: var(--space-10);
        }
        
        .seat-header h1 {
            font-size: 2.5rem;
            color: var(--light);
            margin-bottom: var(--space-4);
        }
        
        .seat-header p {
            color: var(--light-400);
            font-size: 1.05rem;
        }
        
        .seat-legend {
            display: flex;
            justify-content: center;
            gap: var(--space-8);
            flex-wrap: wrap;
            margin-bottom: var(--space-8);
            padding: var(--space-6);
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            gap: var(--space-3);
            font-size: 1rem;
            color: var(--light-300);
        }
        
        .legend-item i {
            font-size: 1.5rem;
        }
        
        .legend-item.available i {
            color: var(--light-400);
        }
        
        .legend-item.selected i {
            color: #22c55e;
        }
        
        .legend-item.booked i {
            color: var(--primary);
        }
        
        .pricing-info {
            text-align: center;
            padding: var(--space-5);
            background: rgba(229, 9, 20, 0.1);
            border-radius: var(--radius-md);
            margin-bottom: var(--space-8);
            border: 1px solid rgba(229, 9, 20, 0.2);
        }
        
        .pricing-info span {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--light);
        }
        
        .screen-area {
            text-align: center;
            margin-bottom: var(--space-12);
        }
        
        .screen {
            width: 80%;
            max-width: 800px;
            margin: 0 auto var(--space-8);
            padding: var(--space-4);
            background: linear-gradient(180deg, rgba(229, 9, 20, 0.3) 0%, transparent 100%);
            border-radius: var(--radius-lg) var(--radius-lg) 100px 100px;
            color: var(--light-400);
            font-size: 1.1rem;
            font-weight: 600;
            border: 2px solid rgba(229, 9, 20, 0.3);
            box-shadow: 0 8px 40px rgba(229, 9, 20, 0.2);
        }
        
        .seats-container {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            padding: var(--space-8);
            border: 1px solid rgba(255, 255, 255, 0.05);
            overflow-x: auto;
        }
        
        .seats-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: var(--space-3);
            margin: 0 auto;
        }
        
        .seats-table td {
            text-align: center;
            padding: var(--space-2);
        }
        
        .row-label {
            font-weight: 700;
            color: var(--primary);
            font-size: 1.1rem;
            padding-right: var(--space-4) !important;
        }
        
        .column-label {
            font-weight: 600;
            color: var(--light-400);
            font-size: 0.9rem;
            padding-bottom: var(--space-3) !important;
        }
        
        .seat {
            font-size: 2rem;
            cursor: pointer;
            transition: all var(--transition-fast);
            color: var(--light-400);
        }
        
        .seat:hover:not(.booked-seat) {
            transform: scale(1.2);
            color: #22c55e;
        }
        
        .seat.selected-seat {
            color: #22c55e;
            animation: seatPulse 0.3s ease;
        }
        
        .seat.booked-seat {
            color: var(--primary);
            cursor: not-allowed;
            opacity: 0.6;
        }
        
        @keyframes seatPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.3); }
        }
        
        .booking-summary {
            position: sticky;
            bottom: 0;
            background: var(--card-bg);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding: var(--space-6);
            margin-top: var(--space-8);
            border-radius: var(--radius-lg);
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.5);
        }
        
        .summary-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: var(--space-6);
            flex-wrap: wrap;
        }
        
        .selected-seats-info {
            flex: 1;
        }
        
        .selected-seats-label {
            font-size: 0.9rem;
            color: var(--light-400);
            margin-bottom: var(--space-2);
        }
        
        .selected-seats-list {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--light);
        }
        
        .total-price {
            text-align: center;
            padding: var(--space-4) var(--space-6);
            background: rgba(229, 9, 20, 0.1);
            border-radius: var(--radius-md);
        }
        
        .total-price-label {
            font-size: 0.9rem;
            color: var(--light-400);
            margin-bottom: var(--space-2);
        }
        
        .total-price-amount {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
        }
        
        .continue-btn {
            padding: var(--space-5) var(--space-10);
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            font-size: 1.1rem;
            font-weight: 700;
            border: none;
            border-radius: var(--radius-md);
            cursor: pointer;
            transition: all var(--transition-base);
            box-shadow: 0 4px 16px rgba(229, 9, 20, 0.3);
            display: flex;
            align-items: center;
            gap: var(--space-3);
        }
        
        .continue-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(229, 9, 20, 0.5);
        }
        
        .continue-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        @media (max-width: 768px) {
            .seat-header h1 {
                font-size: 2rem;
            }
            
            .seat-legend {
                gap: var(--space-4);
            }
            
            .seat {
                font-size: 1.5rem;
            }
            
            .summary-content {
                flex-direction: column;
                text-align: center;
            }
            
            .continue-btn {
                width: 100%;
                justify-content: center;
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
    
    <div class="seat-selection-container">
        <div class="seat-header">
            <h1><i class="fas fa-couch" style="color: var(--primary);"></i> Select Your Seats</h1>
            <p>Choose your preferred seats for the best viewing experience</p>
        </div>
        
        <div class="seat-legend">
            <div class="legend-item available">
                <i class="fas fa-couch"></i>
                <span>Available</span>
            </div>
            <div class="legend-item selected">
                <i class="fas fa-couch"></i>
                <span>Selected</span>
            </div>
            <div class="legend-item booked">
                <i class="fas fa-couch"></i>
                <span>Booked</span>
            </div>
        </div>
        
        <div class="pricing-info">
            <i class="fas fa-ticket-alt"></i>
            <span>&#8377;200 per ticket</span>
        </div>
        
        <div class="screen-area">
            <div class="screen">
                <i class="fas fa-film"></i> SCREEN THIS WAY <i class="fas fa-film"></i>
            </div>
        </div>
        
        <div class="seats-container">
            <form method="POST" name="allseat" id="seatForm">
                <table class="seats-table">
                    <?php
                    $k = "A";
                    echo "<tr><td></td>";
                    for ($col = 1; $col <= 10; $col++) {
                        if ($col == 3 || $col == 7) {
                            echo "<td></td>";
                        }
                        echo "<td class='column-label'>" . $col . "</td>";
                    }
                    echo "</tr>";
                    
                    for ($i = 1; $i <= 10; $i++) {
                        echo "<tr><td class='row-label'>" . $k . "</td>";
                        for ($j = 1; $j <= 10; $j++) {
                            // Add aisle spacing
                            if ($j == 3 || $j == 7) {
                                echo "<td></td>";
                            }
                            
                            $seatNumber = $i . $j;
                            $tocheck = "SELECT * FROM " . $date . $time . $moviecode . " WHERE seat='" . $seatNumber . "'";
                            $result = $conn->query($tocheck);

                            if (!$result) {
                                // Table might not exist, show as available
                                echo "<td>
                                    <input type='checkbox' name='seat[]' id='seat" . $seatNumber . "' value='" . $seatNumber . "' hidden>
                                    <i class='fas fa-couch seat' id='icon" . $seatNumber . "' onclick='toggleSeat(\"" . $seatNumber . "\")'></i>
                                </td>";
                                continue;
                            }

                            // Check if seat exists in database
                            if ($result->num_rows > 0) {
                                $row = $result->fetch_assoc();
                                $isBooked = ($row["booked"] != "not");
                                $seatClass = $isBooked ? "fas fa-couch seat booked-seat" : "fas fa-couch seat";
                                $onclick = $isBooked ? "" : "onclick='toggleSeat(\"" . $seatNumber . "\")'";
                                
                                echo "<td>
                                    <input type='checkbox' name='seat[]' id='seat" . $seatNumber . "' value='" . $seatNumber . "' hidden>
                                    <i class='" . $seatClass . "' id='icon" . $seatNumber . "' " . $onclick . "></i>
                                </td>";
                            } else {
                                // Seat doesn't exist in DB, show as available
                                echo "<td>
                                    <input type='checkbox' name='seat[]' id='seat" . $seatNumber . "' value='" . $seatNumber . "' hidden>
                                    <i class='fas fa-couch seat' id='icon" . $seatNumber . "' onclick='toggleSeat(\"" . $seatNumber . "\")'></i>
                                </td>";
                            }
                        }
                        echo "</tr>";
                        $k = chr(ord($k) + 1);
                    }
                    ?>
                </table>
                
                <div class="booking-summary">
                    <div class="summary-content">
                        <div class="selected-seats-info">
                            <div class="selected-seats-label">Selected Seats:</div>
                            <div class="selected-seats-list" id="selectedSeatsDisplay">No seats selected</div>
                        </div>
                        
                        <div class="total-price">
                            <div class="total-price-label">Total Amount</div>
                            <div class="total-price-amount">
                                &#8377;<span id="totalPrice">0</span>
                            </div>
                        </div>
                        
                        <button type="submit" name="submit" class="continue-btn" id="continueBtn" disabled>
                            <i class="fas fa-arrow-right"></i>
                            Continue
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        let selectedSeats = [];
        const pricePerTicket = 200;
        
        function toggleSeat(seatId) {
            const checkbox = document.getElementById('seat' + seatId);
            const icon = document.getElementById('icon' + seatId);
            
            if (checkbox.checked) {
                // Deselect
                checkbox.checked = false;
                icon.classList.remove('selected-seat');
                selectedSeats = selectedSeats.filter(s => s !== seatId);
            } else {
                // Select
                checkbox.checked = true;
                icon.classList.add('selected-seat');
                selectedSeats.push(seatId);
            }
            
            updateSummary();
        }
        
        function updateSummary() {
            const selectedSeatsDisplay = document.getElementById('selectedSeatsDisplay');
            const totalPriceDisplay = document.getElementById('totalPrice');
            const continueBtn = document.getElementById('continueBtn');
            
            if (selectedSeats.length === 0) {
                selectedSeatsDisplay.textContent = 'No seats selected';
                continueBtn.disabled = true;
            } else {
                selectedSeatsDisplay.textContent = selectedSeats.join(', ');
                continueBtn.disabled = false;
            }
            
            const totalPrice = selectedSeats.length * pricePerTicket;
            totalPriceDisplay.textContent = totalPrice;
        }
        
        // Prevent form submission if no seats selected
        document.getElementById('seatForm').addEventListener('submit', function(e) {
            if (selectedSeats.length === 0) {
                e.preventDefault();
                alert('Please select at least one seat');
            }
        });
    </script>
    
    <?php
    if (isset($_POST["submit"]) && isset($_POST["seat"])) {
        if (count($_POST["seat"]) > 0) {
            foreach ($_POST["seat"] as $item) {
                $stmt = $conn->prepare("UPDATE " . $date . $time . $moviecode . " SET booked='booked', name =? WHERE seat=?");
                $stmt->bind_param("ss", $name, $item);
                $stmt->execute();
                $stmt->close();
            }
            $_SESSION['selectedSeats'] = $_POST["seat"];
            $_SESSION['totalAmount'] = count($_POST["seat"]) * 200;
            
            // Redirect to food selection using router
            header("location:../index.php?r=food");
            echo "<script>window.location.replace('../index.php?r=food');</script>";
            exit();
        }
    }
    $conn->close();
    
    require_once __DIR__ . '/../includes/components/footer.php';
    renderFooter('../');
    ?>
</body>
</html>