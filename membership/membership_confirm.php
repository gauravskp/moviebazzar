<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/connection.php';

// Read JSON body to accept payment_id
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
$payment_id = isset($data['payment_id']) ? trim($data['payment_id']) : '';

if(!isset($_SESSION['name'])) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit();
}

if(!isset($_SESSION['membership_pending']) || empty($_SESSION['membership_pending'])) {
    echo json_encode(['status' => 'error', 'message' => 'No membership pending']);
    exit();
}

$name = $_SESSION['name'];
$to = $_SESSION['membership_pending'];

// Only allow 'gold' or 'silver'
if(!in_array($to, ['gold', 'silver'], true)) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid membership']);
    exit();
}

if (empty($payment_id)) {
    echo json_encode(['status' => 'error', 'message' => 'Missing payment id']);
    exit();
}

// Start transaction: update user membership and record payment
$conn->begin_transaction();
try {
    $stmt = $conn->prepare("UPDATE login SET Member = ? WHERE Name = ?");
    if(!$stmt) throw new Exception('Prepare failed');
    $stmt->bind_param('ss', $to, $name);
    if(!$stmt->execute()) throw new Exception('DB update failed');
    $stmt->close();

    // Ensure payments table exists
    $createPayments = "CREATE TABLE IF NOT EXISTS payments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_name VARCHAR(255),
        payment_id VARCHAR(255),
        amount INT,
        type VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    if (!$conn->query($createPayments)) throw new Exception('Failed to ensure payments table');

    $amount = isset($_SESSION['membershipAmount']) ? (int)$_SESSION['membershipAmount'] : 0;
    $pstmt = $conn->prepare("INSERT INTO payments (user_name, payment_id, amount, type) VALUES (?, ?, ?, 'membership')");
    if (!$pstmt) throw new Exception('Prepare failed for payment insert');
    $pstmt->bind_param('ssi', $name, $payment_id, $amount);
    if (!$pstmt->execute()) throw new Exception('Failed to insert payment record');
    $pstmt->close();

    $conn->commit();

    $_SESSION['member'] = $to;
    unset($_SESSION['membership_pending']);
    unset($_SESSION['membershipAmount']);
    echo json_encode(['status' => 'ok', 'message' => 'Membership updated']);
    exit();
} catch (Exception $ex) {
    $conn->rollback();
    echo json_encode(['status' => 'error', 'message' => $ex->getMessage()]);
    exit();
}

