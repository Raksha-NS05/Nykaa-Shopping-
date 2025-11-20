<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/database.php';

requireLogin();

if (!isset($_SESSION['last_order_id'])) {
    header('Location: /');
    exit();
}

$database = new Database();
$db = $database->getConnection();

$order_id = $_SESSION['last_order_id'];

$stmt = $db->prepare("SELECT o.*, 
                      (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count
                      FROM orders o WHERE o.id = ? AND o.user_id = ?");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header('Location: /');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_payment'])) {
    $stmt = $db->prepare("UPDATE orders SET status = 'completed' WHERE id = ?");
    $stmt->execute([$order_id]);
    
    unset($_SESSION['last_order_id']);
    
    header('Location: /payment.php?success=1');
    exit();
}

$success = isset($_GET['success']);

$user = getUser();
$cartCount = getCartItemCount();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Nykaa Beauty</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>

    <div class="container">
        <?php if ($success): ?>
        <div class="payment-success">
            <div class="success-icon">✓</div>
            <h1>Payment Successful!</h1>
            <p>Your order has been placed successfully.</p>
            <p>Order ID: <strong>#<?php echo str_pad($order_id, 6, '0', STR_PAD_LEFT); ?></strong></p>
            <p>A confirmation email has been sent to <?php echo htmlspecialchars($order['shipping_email']); ?></p>
            <div class="success-actions">
                <a href="/" class="btn-primary">Continue Shopping</a>
            </div>
        </div>
        <?php else: ?>
        <h1 class="page-title">Payment</h1>
        
        <div class="payment-container">
            <div class="payment-details">
                <h2>Order Details</h2>
                <div class="order-info">
                    <p><strong>Order ID:</strong> #<?php echo str_pad($order_id, 6, '0', STR_PAD_LEFT); ?></p>
                    <p><strong>Total Amount:</strong> $<?php echo number_format($order['total_amount'], 2); ?></p>
                    <p><strong>Items:</strong> <?php echo $order['item_count']; ?> item(s)</p>
                </div>
                
                <h3>Shipping Information</h3>
                <div class="shipping-info">
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($order['shipping_name']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($order['shipping_email']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['shipping_phone']); ?></p>
                    <p><strong>Address:</strong> <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
                </div>
            </div>
            
            <div class="payment-method">
                <h2>Payment Method</h2>
                <p class="payment-note">This is a demo payment page. In a real application, you would integrate with a payment gateway like Stripe or PayPal.</p>
                
                <div class="payment-options">
                    <div class="payment-option active">
                        <input type="radio" id="card" name="payment" checked>
                        <label for="card">Credit/Debit Card</label>
                    </div>
                    <div class="payment-option">
                        <input type="radio" id="upi" name="payment">
                        <label for="upi">UPI</label>
                    </div>
                    <div class="payment-option">
                        <input type="radio" id="netbanking" name="payment">
                        <label for="netbanking">Net Banking</label>
                    </div>
                </div>
                
                <div class="bill-summary">
                    <h3>Bill Summary</h3>
                    <div class="bill-row">
                        <span>Order Total:</span>
                        <span>$<?php echo number_format($order['total_amount'], 2); ?></span>
                    </div>
                    <div class="bill-row">
                        <span>Delivery Charges:</span>
                        <span>Free</span>
                    </div>
                    <div class="bill-row bill-total">
                        <span>Amount Payable:</span>
                        <span>$<?php echo number_format($order['total_amount'], 2); ?></span>
                    </div>
                </div>
                
                <form method="POST" action="/payment.php">
                    <button type="submit" name="confirm_payment" class="btn-primary btn-full">
                        Confirm Payment
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
