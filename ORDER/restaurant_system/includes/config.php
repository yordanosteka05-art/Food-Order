<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'restaurant_management');

// Application Configuration
define('APP_NAME', 'Restaurant Management System');
define('APP_URL', 'http://localhost/restaurant_system');

// Session Configuration
define('ADMIN_PASSWORD', 'admin123'); // Simple password for demo
define('KITCHEN_PASSWORD', 'kitchen123'); // Simple password for demo

// Order Types
define('ORDER_DELIVERY', 'delivery');
define('ORDER_DINE_IN', 'dine_in');
define('ORDER_PICKUP', 'pickup');

// Order Statuses
define('STATUS_PENDING', 1);
define('STATUS_CONFIRMED', 2);
define('STATUS_PREPARING', 3);
define('STATUS_READY', 4);
define('STATUS_DELIVERED', 5);
define('STATUS_CANCELLED', 6);

// File Upload Configuration
define('UPLOAD_PATH', '../assets/images/');
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif']);

// Contact Information
define('CONTACT_PHONE', '+1 (234) 567-890');
define('CONTACT_EMAIL', 'info@restaurant.com');
define('CONTACT_ADDRESS', '123 Main Street, City, State 12345');

// Business Hours
define('BUSINESS_HOURS', 'Mon-Sun: 11:00 AM - 10:00 PM');
?>