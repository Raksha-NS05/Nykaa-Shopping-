<header class="site-header">
    <div class="container">
        <div class="header-content">
            <div class="logo">
                <a href="/">
                    <h2>Nykaa Beauty</h2>
                </a>
            </div>
            
            <nav class="main-nav">
                <a href="/">Home</a>
                <a href="?category=Makeup">Makeup</a>
                <a href="?category=Skincare">Skincare</a>
            </nav>
            
            <div class="header-actions">
                <?php if ($user): ?>
                    <span class="user-greeting">Hello, <?php echo htmlspecialchars($user['username']); ?>!</span>
                    <a href="/cart.php" class="cart-link">
                        <span class="cart-icon">🛒</span>
                        <span class="cart-count"><?php echo $cartCount; ?></span>
                    </a>
                    <a href="/logout.php" class="btn-logout">Logout</a>
                <?php else: ?>
                    <a href="/login.php" class="btn-login">Login</a>
                    <a href="/register.php" class="btn-register">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>
