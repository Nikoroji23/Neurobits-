# NeuroBit Labs - E-Commerce Website

A complete PHP/MySQL e-commerce website for electronics and microcontroller components.

## Features

### Customer Features
- **Homepage** with featured products and categories
- **Product Catalog** with category filtering
- **Product Detail Pages** with full descriptions
- **Shopping Cart** (database-persisted for logged-in users)
- **User Registration & Login**
- **Checkout System** with order tracking
- **User Profile** with order history
- **Newsletter Subscription**

### Admin Features
- **Dashboard** with statistics (products, orders, revenue)
- **Product Management** (Add, Edit, Delete products)
- **Order Management** (View orders, update status)
- **Stock monitoring**

## Database Setup

1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database named `neurodata`
3. Import the `neurodata.sql` file

## Installation

1. **Copy files to XAMPP htdocs folder:**
   ```
   Copy the entire neurobit folder to C:\xampp\htdocs\
   ```

2. **Start XAMPP services:**
   - Start Apache
   - Start MySQL

3. **Access the website:**
   ```
   http://localhost/neurobit/
   ```

## Default Login Credentials

### Admin Account
- **Email:** admin@neurobit.labs
- **Password:** password

### Regular User Account
- **Email:** user@example.com
- **Password:** password

## File Structure

```
neurobit/
├── admin/                  # Admin panel
│   ├── index.php          # Admin dashboard
│   ├── products.php       # Manage products
│   ├── product-add.php    # Add new product
│   ├── product-edit.php   # Edit product
│   ├── orders.php         # Manage orders
│   └── order-view.php     # View order details
├── ajax/                   # AJAX endpoints
│   ├── cart-items.php     # Get cart items
│   ├── cart-add.php       # Add to cart
│   ├── cart-update.php    # Update cart quantity
│   ├── cart-remove.php    # Remove from cart
│   └── newsletter.php     # Newsletter subscription
├── img/                    # Product images
├── config.php             # Database configuration
├── index.php              # Homepage
├── login.php              # Login page
├── register.php           # Registration page
├── logout.php             # Logout handler
├── product.php            # Product detail page
├── cart.php               # Shopping cart page
├── checkout.php           # Checkout page
├── profile.php            # User profile page
├── style.css              # Stylesheet
├── neurodata.sql          # Database dump
└── README.md              # This file
```

## Database Tables

- **users** - User accounts
- **products** - Product catalog
- **cart** - Shopping cart items
- **orders** - Customer orders
- **order_items** - Order line items
- **newsletter** - Newsletter subscribers

## Technologies Used

- PHP 8.0+
- MySQL/MariaDB
- HTML5/CSS3
- JavaScript (Vanilla)
- Font Awesome Icons

## Customization

### Adding New Products
1. Login as admin
2. Go to Admin Panel → Products
3. Click "Add Product"
4. Fill in product details and upload image

### Changing Colors/Theme
Edit the CSS variables in `style.css`:
```css
:root {
  --primary: #2563EB;
  --secondary: #00F5FF;
  /* ... more variables */
}
```

## Troubleshooting

### Database Connection Error
- Check that MySQL is running in XAMPP
- Verify database name is `neurodata`
- Check username/password in `config.php`

### Images Not Showing
- Ensure the `img/` folder has read permissions
- Check that image files exist in the folder

### Cart Not Working
- Make sure sessions are enabled in PHP
- Clear browser cookies and cache

## License

This project is for educational purposes.

## Support

For issues or questions, please contact the developer.
