<?php
require_once 'database.php';

$database = new Database();
$db = $database->getConnection();

try {
    $db->exec("CREATE TABLE IF NOT EXISTS users (
        id SERIAL PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100),
        phone VARCHAR(20),
        address TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS products (
        id SERIAL PRIMARY KEY,
        name VARCHAR(200) NOT NULL,
        description TEXT,
        price DECIMAL(10, 2) NOT NULL,
        category VARCHAR(50),
        image VARCHAR(255),
        stock INTEGER DEFAULT 0,
        brand VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS orders (
        id SERIAL PRIMARY KEY,
        user_id INTEGER REFERENCES users(id),
        total_amount DECIMAL(10, 2) NOT NULL,
        status VARCHAR(50) DEFAULT 'pending',
        shipping_address TEXT,
        shipping_name VARCHAR(100),
        shipping_phone VARCHAR(20),
        shipping_email VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS order_items (
        id SERIAL PRIMARY KEY,
        order_id INTEGER REFERENCES orders(id) ON DELETE CASCADE,
        product_id INTEGER REFERENCES products(id),
        quantity INTEGER NOT NULL,
        price DECIMAL(10, 2) NOT NULL
    )");

    $stmt = $db->query("SELECT COUNT(*) FROM products");
    $count = $stmt->fetchColumn();

    if ($count == 0) {
        $products = [
            ['Luxury Matte Lipstick', 'Long-lasting matte finish lipstick in vibrant pink', 24.99, 'Makeup', 'luxury_lipstick_cosm_4c138808.jpg', 50, 'Nykaa Cosmetics'],
            ['Velvet Rose Lipstick', 'Creamy velvet texture with rose undertones', 22.99, 'Makeup', 'luxury_lipstick_cosm_24bd969a.jpg', 45, 'Nykaa Cosmetics'],
            ['Bold Red Lip Color', 'Classic bold red for every occasion', 26.99, 'Makeup', 'luxury_lipstick_cosm_99c870f5.jpg', 40, 'Glamour Studio'],
            ['Nude Elegance Lipstick', 'Perfect nude shade for daily wear', 21.99, 'Makeup', 'luxury_lipstick_cosm_f5977fe7.jpg', 55, 'Nykaa Cosmetics'],
            ['Berry Bliss Lip Color', 'Rich berry shade with satin finish', 23.99, 'Makeup', 'luxury_lipstick_cosm_d71db00e.jpg', 48, 'Beauty Luxe'],
            
            ['Hydrating Face Moisturizer', 'Deep hydration with vitamin E and aloe vera', 34.99, 'Skincare', 'skincare_moisturizer_d78ed018.jpg', 60, 'Nykaa Naturals'],
            ['Anti-Aging Night Cream', 'Reduces fine lines and wrinkles overnight', 45.99, 'Skincare', 'skincare_moisturizer_12f64e30.jpg', 35, 'Age Defying'],
            ['Daily Glow Moisturizer', 'Lightweight formula for radiant skin', 29.99, 'Skincare', 'skincare_moisturizer_3bce85fa.jpg', 70, 'Glow Skincare'],
            ['Vitamin C Brightening Cream', 'Brightens and evens skin tone', 39.99, 'Skincare', 'skincare_moisturizer_986144e2.jpg', 42, 'Radiance Plus'],
            ['Sensitive Skin Soother', 'Gentle formula for sensitive skin types', 32.99, 'Skincare', 'skincare_moisturizer_e3901b59.jpg', 50, 'Nykaa Naturals'],
            
            ['Shimmer Eye Palette', '12 stunning shades with shimmer and matte', 42.99, 'Makeup', 'makeup_eyeshadow_pal_2b081d01.jpg', 38, 'Colorista'],
            ['Nude Essential Palette', 'Everyday neutral shades for any look', 38.99, 'Makeup', 'makeup_eyeshadow_pal_9dc462d3.jpg', 45, 'Nykaa Cosmetics'],
            ['Smokey Eyes Collection', 'Perfect for creating dramatic smokey eyes', 44.99, 'Makeup', 'makeup_eyeshadow_pal_0315de54.jpg', 32, 'Drama Eyes'],
            ['Sunset Glow Palette', 'Warm sunset-inspired shades', 40.99, 'Makeup', 'makeup_eyeshadow_pal_41512024.jpg', 40, 'Sunset Beauty'],
            ['Professional Makeup Kit', 'Complete eyeshadow collection for pros', 49.99, 'Makeup', 'makeup_eyeshadow_pal_91adf625.jpg', 28, 'Pro Makeup']
        ];

        $stmt = $db->prepare("INSERT INTO products (name, description, price, category, image, stock, brand) 
                              VALUES (?, ?, ?, ?, ?, ?, ?)");
        
        foreach ($products as $product) {
            $stmt->execute($product);
        }
    }

    echo "Database initialized successfully!";
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
