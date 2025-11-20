<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/database.php';

requireLogin();

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'update') {
            $product_id = intval($_POST['product_id']);
            $quantity = intval($_POST['quantity']);
            
            if ($quantity <= 0) {
                unset($_SESSION['cart'][$product_id]);
            } else {
                $_SESSION['cart'][$product_id]['quantity'] = $quantity;
            }
        } elseif ($_POST['action'] == 'remove') {
            $product_id = intval($_POST['product_id']);
            unset($_SESSION['cart'][$product_id]);
        } elseif ($_POST['action'] == 'clear') {
            unset($_SESSION['cart']);
        }
    }
    header('Location: /cart.php');
    exit();
}

$cart_items = [];
$total = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $product_ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    
    $stmt = $db->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($product_ids);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($products as $product) {
        $quantity = $_SESSION['cart'][$product['id']]['quantity'];
        $subtotal = $product['price'] * $quantity;
        $total += $subtotal;
        
        $cart_items[] = [
            'product' => $product,
            'quantity' => $quantity,
            'subtotal' => $subtotal
        ];
    }
}

$user = getUser();
$cartCount = getCartItemCount();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Nykaa Beauty</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>

    <div class="container">
        <h1 class="page-title">Shopping Cart</h1>
        
        <?php if (empty($cart_items)): ?>
        <div class="empty-cart">
            <p>Your cart is empty</p>
            <a href="/" class="btn-primary">Continue Shopping</a>
        </div>
        <?php else: ?>
        <div class="cart-container">
            <div class="cart-items">
                <?php foreach ($cart_items as $item): ?>
                <div class="cart-item">
                    <img src="/images/products/<?php echo htmlspecialchars($item['product']['image']); ?>" 
                         alt="<?php echo htmlspecialchars($item['product']['name']); ?>">
                    <div class="cart-item-details">
                        <h3><?php echo htmlspecialchars($item['product']['name']); ?></h3>
                        <p class="cart-item-brand"><?php echo htmlspecialchars($item['product']['brand']); ?></p>
                        <p class="cart-item-price">$<?php echo number_format($item['product']['price'], 2); ?></p>
                    </div>
                    <div class="cart-item-quantity">
                        <form method="POST" action="/cart.php">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
                            <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" 
                                   min="1" max="99" onchange="this.form.submit()">
                        </form>
                    </div>
                    <div class="cart-item-subtotal">
                        $<?php echo number_format($item['subtotal'], 2); ?>
                    </div>
                    <form method="POST" action="/cart.php" class="cart-item-remove">
                        <input type="hidden" name="action" value="remove">
                        <input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
                        <button type="submit" class="btn-remove">×</button>
                    </form>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="cart-summary">
                <h3>Order Summary</h3>
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span>$<?php echo number_format($total, 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>Shipping:</span>
                    <span>Free</span>
                </div>
                <div class="summary-row summary-total">
                    <span>Total:</span>
                    <span>$<?php echo number_format($total, 2); ?></span>
                </div>
                
                <a href="/checkout.php" class="btn-primary btn-full">Proceed to Checkout</a>
                
                <form method="POST" action="/cart.php" style="margin-top: 10px;">
                    <input type="hidden" name="action" value="clear">
                    <button type="submit" class="btn-secondary btn-full">Clear Cart</button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
    
    <script src="/js/main.js"></script>
</body>
</html>
