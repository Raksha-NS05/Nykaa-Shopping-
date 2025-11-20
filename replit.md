# Nykaa Beauty Shopping Website

## Project Overview
A full-featured e-commerce shopping website inspired by Nykaa, built with PHP, HTML, CSS, and JavaScript. The website provides a complete online shopping experience for beauty and cosmetic products with user authentication, shopping cart, checkout, and payment processing.

## Features Implemented
- **User Authentication**: Complete registration and login system with session management
- **Product Catalog**: Browse beauty products (makeup, skincare) with images and detailed information
- **Shopping Cart**: Add/remove items, update quantities, view cart summary
- **Checkout System**: Customer information form with order summary
- **Bill Payment**: Payment page with order confirmation and success message
- **Search & Filter**: Search products by name/brand and filter by category
- **Responsive Design**: Nykaa-inspired pink gradient color scheme with modern UI

## Tech Stack
- **Backend**: PHP 8.4 with PDO for database operations
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Database**: PostgreSQL (Neon-backed)
- **Server**: PHP Built-in Development Server

## Project Structure
```
/public/               - Public web root
  /css/               - Stylesheets
  /js/                - JavaScript files
  /images/products/   - Product images
  /api/               - API endpoints (add to cart)
  index.php           - Main product catalog page
  login.php           - User login page
  register.php        - User registration page
  cart.php            - Shopping cart page
  checkout.php        - Checkout page
  payment.php         - Payment and order confirmation
/config/              - Configuration files
  database.php        - Database connection class
  init_db.php         - Database initialization script
/includes/            - Reusable PHP components
  session.php         - Session management functions
  header.php          - Site header template
  footer.php          - Site footer template
```

## Database Schema
- **users**: User accounts with credentials and profile info
- **products**: Product catalog with images, prices, categories
- **orders**: Customer orders with shipping information
- **order_items**: Individual items in each order

## Recent Changes (November 20, 2025)
- Initial project setup with PHP 8.4
- Created complete database schema with sample products
- Implemented user authentication system
- Built product catalog with search and filtering
- Added shopping cart functionality with AJAX
- Created checkout and payment flow
- Added responsive Nykaa-inspired styling
- Configured PHP development server workflow

## How to Use
1. **Browse Products**: Visit the homepage to see all available products
2. **Search/Filter**: Use the search bar or category filters to find specific products
3. **Register/Login**: Create an account to start shopping
4. **Add to Cart**: Click "Add to Cart" on any product
5. **Checkout**: Review cart, enter shipping information
6. **Payment**: Confirm payment and receive order confirmation

## Environment Variables
- DATABASE_URL: PostgreSQL connection string
- PGHOST, PGPORT, PGUSER, PGPASSWORD, PGDATABASE: Database credentials
- SESSION_SECRET: Session encryption key

## User Preferences
- None specified yet

## Future Enhancements
- Real payment gateway integration (Stripe/PayPal)
- User profile dashboard with order history
- Product reviews and ratings
- Wishlist functionality
- Admin panel for product management
- Email notifications
- Multiple product images
- Inventory tracking
