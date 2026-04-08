<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION["name"])) {
    header("location:../login.php");
    exit();
}

// Check if seat booking exists
if (!isset($_SESSION["selectedSeats"]) || !isset($_SESSION["totalAmount"])) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Please select seats first!'
    ];
    header("location:../index.php?r=seat");
    exit();
}

// Get session variables
$name = $_SESSION["name"];
$gold = $_SESSION["member"];
$movie = $_SESSION["movie"];
$selectedSeats = $_SESSION["selectedSeats"];
$seatAmount = $_SESSION["totalAmount"];

// Handle food submission
if (isset($_POST["submit"])) {
    $foodTotal = 0;
    $selectedFood = [];
    
    if (isset($_POST["food"]) && count($_POST["food"]) > 0) {
        foreach ($_POST["food"] as $item) {
            // Extract price and name from format: "150Popcorn (Small)"
            $price = (int)substr($item, 0, 3);
            $itemName = substr($item, 3);
            $foodTotal += $price;
            $selectedFood[] = $itemName;
        }
    }
    
    // Store food details in session
    $_SESSION['food'] = $selectedFood;
    $_SESSION['foodAmount'] = $foodTotal;
    $_SESSION['totalAmount'] = $seatAmount + $foodTotal;
    
    // Redirect to payment
    header("location:../index.php?r=payment");
    echo "<script>window.location.replace('../index.php?r=payment');</script>";
    exit();
}

// Food items array
$foodItems = [
    ['name' => 'Popcorn (Small)', 'price' => 150, 'image' => 'popcorn1.png'],
    ['name' => 'Popcorn (Large)', 'price' => 200, 'image' => 'popcorn2.png'],
    ['name' => 'Coke', 'price' => 60, 'image' => 'cocola1.png'],
    ['name' => 'Diet Coke', 'price' => 80, 'image' => 'cocola2.png'],
    ['name' => 'Chicken Burger', 'price' => 180, 'image' => 'burger.png'],
    ['name' => 'Veg Pizza', 'price' => 200, 'image' => 'pizza.png'],
    ['name' => 'Pepsi (Small)', 'price' => 60, 'image' => 'pepsi.png'],
    ['name' => 'Pepsi', 'price' => 100, 'image' => 'pepsi2.png'],
    ['name' => 'Veg Sandwich', 'price' => 120, 'image' => 'sandwich.png'],
    ['name' => 'Chicken Sub', 'price' => 180, 'image' => 'sub.png'],
    ['name' => 'Sprite', 'price' => 80, 'image' => 'sprite.png'],
    ['name' => 'Donut', 'price' => 120, 'image' => 'donut.png'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Food and Beverages">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food & Beverages - MovieBazaar</title>
    <link href='../css/style.css' rel="stylesheet">
    <link href='../css/modern.css' rel="stylesheet">
    <link rel="icon" href="../img/logo2.png">
    <script src="https://kit.fontawesome.com/d3a7f46eb0.js" crossorigin="anonymous"></script>
    <script src="../js/index.js"></script>
    <style>
        .food-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: var(--space-12) var(--space-6);
        }
        
        .food-header {
            text-align: center;
            margin-bottom: var(--space-10);
        }
        
        .food-header h1 {
            font-size: 2.5rem;
            color: var(--light);
            margin-bottom: var(--space-4);
        }
        
        .food-header p {
            color: var(--light-400);
            font-size: 1.05rem;
        }
        
        .booking-summary-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            padding: var(--space-6);
            margin-bottom: var(--space-8);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: var(--space-4);
        }
        
        .summary-item {
            display: flex;
            align-items: center;
            gap: var(--space-3);
            padding: var(--space-4);
            background: var(--glass-bg);
            border-radius: var(--radius-md);
        }
        
        .summary-item i {
            font-size: 1.5rem;
            color: var(--primary);
        }
        
        .summary-label {
            font-size: 0.85rem;
            color: var(--light-400);
        }
        
        .summary-value {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--light);
        }
        
        .food-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: var(--space-6);
            margin-bottom: var(--space-8);
        }
        
        .food-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            padding: var(--space-5);
            border: 2px solid rgba(255, 255, 255, 0.05);
            transition: all var(--transition-base);
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        
        .food-card.selected {
            border-color: var(--primary);
            box-shadow: 0 0 20px rgba(229, 9, 20, 0.3);
            transform: scale(1.02);
        }
        
        .food-card:hover {
            transform: translateY(-4px);
            border-color: rgba(229, 9, 20, 0.3);
        }
        
        .food-image {
            width: 140px;
            height: 140px;
            object-fit: contain;
            margin-bottom: var(--space-3);
        }
        
        .food-name {
            font-size: 1.05rem;
            font-weight: 600;
            color: var(--light);
            margin-bottom: var(--space-2);
            min-height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .food-price {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: var(--space-3);
        }
        
        .add-button {
            width: 100%;
            padding: var(--space-3);
            background: var(--glass-bg);
            color: var(--light);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: var(--radius-md);
            font-weight: 600;
            cursor: pointer;
            transition: all var(--transition-base);
        }
        
        .add-button:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }
        
        .add-button.added {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border-color: #22c55e;
            color: white;
        }
        
        .checkout-section {
            position: sticky;
            bottom: 0;
            background: var(--card-bg);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding: var(--space-6);
            border-radius: var(--radius-lg);
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.5);
        }
        
        .checkout-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: var(--space-6);
            flex-wrap: wrap;
        }
        
        .order-summary {
            flex: 1;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: var(--space-6);
        }
        
        .summary-column {
            text-align: center;
            padding: var(--space-3);
            background: rgba(255, 255, 255, 0.02);
            border-radius: var(--radius-md);
        }
        
        .summary-column-label {
            font-size: 0.85rem;
            color: var(--light-400);
            margin-bottom: var(--space-2);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .summary-column-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--light);
        }
        
        .checkout-button {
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
        
        .checkout-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(229, 9, 20, 0.5);
        }
        
        .skip-food {
            text-align: center;
            margin-top: var(--space-4);
        }
        
        .skip-link {
            color: var(--light-400);
            text-decoration: underline;
            cursor: pointer;
            transition: color var(--transition-fast);
        }
        
        .skip-link:hover {
            color: var(--primary);
        }
        
        @media (max-width: 768px) {
            .food-grid {
                grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
                gap: var(--space-4);
            }
            
            .food-card {
                padding: var(--space-4);
            }
            
            .food-image {
                width: 100px;
                height: 100px;
            }
            
            .food-name {
                font-size: 0.95rem;
                min-height: 40px;
            }
            
            .food-price {
                font-size: 1.2rem;
            }
            
            .checkout-content {
                flex-direction: column;
                text-align: center;
            }
            
            .order-summary {
                width: 100%;
                grid-template-columns: 1fr;
                gap: var(--space-3);
            }
            
            .checkout-button {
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
    
    <div class="food-container">
        <div class="food-header">
            <h1><i class="fas fa-utensils" style="color: var(--primary);"></i> Food & Beverages</h1>
            <p>Enhance your movie experience with delicious snacks and drinks</p>
        </div>
        
        <div class="booking-summary-card">
            <div class="summary-grid">
                <div class="summary-item">
                    <i class="fas fa-film"></i>
                    <div>
                        <div class="summary-label">Movie</div>
                        <div class="summary-value"><?php echo htmlspecialchars($movie); ?></div>
                    </div>
                </div>
                <div class="summary-item">
                    <i class="fas fa-couch"></i>
                    <div>
                        <div class="summary-label">Seats</div>
                        <div class="summary-value"><?php echo implode(', ', $selectedSeats); ?></div>
                    </div>
                </div>
                <div class="summary-item">
                    <i class="fas fa-ticket-alt"></i>
                    <div>
                        <div class="summary-label">Ticket Amount</div>
                        <div class="summary-value">&#8377;<?php echo $seatAmount; ?></div>
                    </div>
                </div>
            </div>
        </div>
        
        <form method="POST" id="foodForm">
            <div class="food-grid">
                <?php foreach ($foodItems as $index => $item): 
                    $itemId = 'item' . ($index + 1);
                    $value = sprintf('%03d', $item['price']) . $item['name'];
                ?>
                    <div class="food-card" id="card<?php echo $itemId; ?>">
                        <img src="../img/food/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="food-image">
                        <div class="food-name"><?php echo $item['name']; ?></div>
                        <div class="food-price">&#8377;<?php echo $item['price']; ?></div>
                        <button type="button" class="add-button" id="btn<?php echo $itemId; ?>" onclick="toggleFood('<?php echo $itemId; ?>', <?php echo $item['price']; ?>)">
                            <i class="fas fa-plus"></i> Add
                        </button>
                        <input type="checkbox" id="<?php echo $itemId; ?>" name="food[]" value="<?php echo $value; ?>" hidden>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="checkout-section">
                <div class="checkout-content">
                    <div class="order-summary">
                        <div class="summary-column">
                            <div class="summary-column-label">Tickets</div>
                            <div class="summary-column-value">₹<span id="ticketAmount"><?php echo $seatAmount; ?></span></div>
                        </div>
                        <div class="summary-column">
                            <div class="summary-column-label">Food & Beverages</div>
                            <div class="summary-column-value">₹<span id="foodAmount">0</span></div>
                        </div>
                        <div class="summary-column">
                            <div class="summary-column-label">Total Amount</div>
                            <div class="summary-column-value" style="color: var(--primary); font-size: 1.8rem;">₹<span id="totalAmount"><?php echo $seatAmount; ?></span></div>
                        </div>
                    </div>
                    
                    <button type="submit" name="submit" class="checkout-button">
                        <i class="fas fa-arrow-right"></i>
                        Proceed to Payment
                    </button>
                </div>
                <div class="skip-food">
                    <a href="javascript:void(0)" onclick="skipFood()" class="skip-link">Skip and continue without food</a>
                </div>
            </div>
        </form>
    </div>
    
    <script>
        let foodTotal = 0;
        const ticketAmount = <?php echo $seatAmount; ?>;
        
        function toggleFood(itemId, price) {
            const checkbox = document.getElementById(itemId);
            const button = document.getElementById('btn' + itemId);
            const card = document.getElementById('card' + itemId);
            
            if (checkbox.checked) {
                // Remove item
                checkbox.checked = false;
                button.innerHTML = '<i class="fas fa-plus"></i> Add';
                button.classList.remove('added');
                card.classList.remove('selected');
                foodTotal -= price;
            } else {
                // Add item
                checkbox.checked = true;
                button.innerHTML = '<i class="fas fa-check"></i> Added';
                button.classList.add('added');
                card.classList.add('selected');
                foodTotal += price;
            }
            
            updateTotal();
        }
        
        function updateTotal() {
            document.getElementById('foodAmount').textContent = foodTotal;
            document.getElementById('totalAmount').textContent = ticketAmount + foodTotal;
        }
        
        function skipFood() {
            document.getElementById('foodForm').submit();
        }
    </script>
    
    <?php
    require_once __DIR__ . '/../includes/components/footer.php';
    renderFooter('../');
    ?>
</body>
</html>
