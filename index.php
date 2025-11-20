<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/database.php';

$database = new Database();
$db = $database->getConnection();

$category = isset($_GET['category']) ? $_GET['category'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$query = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($category) {
    $query .= " AND category = ?";
    $params[] = $category;
}

if ($search) {
    $query .= " AND (name ILIKE ? OR description ILIKE ? OR brand ILIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

$query .= " ORDER BY created_at DESC";

$stmt = $db->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$user = getUser();
$cartCount = getCartItemCount();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nykaa Beauty - Your Beauty Destination</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>

    <div class="hero-banner">
        <div class="container">
            <h1>Discover Your Beauty</h1>
            <p>Explore our curated collection of premium cosmetics and skincare</p>
        </div>
    </div>

    <div class="container">
        <div class="filters-section">
            <div class="search-bar">
                <form method="GET" action="/">
                    <input type="text" name="search" placeholder="Search for products, brands..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit">Search</button>
                </form>
            </div>
            
            <div class="category-filters">
                <a href="/" class="filter-btn <?php echo $category == '' ? 'active' : ''; ?>">All Products</a>
                <a href="?category=Makeup" class="filter-btn <?php echo $category == 'Makeup' ? 'active' : ''; ?>">Makeup</a>
                <a href="?category=Skincare" class="filter-btn <?php echo $category == 'Skincare' ? 'active' : ''; ?>">Skincare</a>
            </div>
        </div>

        <div class="products-grid">
            <?php foreach ($products as $product): ?>
            <div class="product-card">
                <div class="product-image">
                    <img src="/images/products/<?php echo htmlspecialchars($product['image']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>
                <div class="product-info">
                    <div class="product-brand"><?php echo htmlspecialchars($product['brand']); ?></div>
                    <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 80)); ?>...</p>
                    <div class="product-footer">
                        <span class="product-price">$<?php echo number_format($product['price'], 2); ?></span>
                        <button class="add-to-cart-btn" onclick="addToCart(<?php echo $product['id']; ?>)">
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($products)): ?>
        <div class="no-products">
            <p>No products found. Try adjusting your search or filters.</p>
        </div>
        <?php endif; ?>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
    
    <script src="/js/main.js"></script>
</body>
</html>
