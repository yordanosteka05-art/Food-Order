<?php
require_once 'config.php';

class Database {
    private $conn;
    private static $instance = null;

    private function __construct() {
        try {
            $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }

            $this->conn->set_charset("utf8");

        } catch (Exception $e) {
            die("Database connection error: " . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->conn;
    }

    public function query($sql) {
        return $this->conn->query($sql);
    }

    public function prepare($sql) {
        return $this->conn->prepare($sql);
    }

    public function escape($string) {
        return $this->conn->real_escape_string($string);
    }

    public function getLastInsertId() {
        return $this->conn->insert_id;
    }

    public function getError() {
        return $this->conn->error;
    }

    public function close() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}

// Helper functions
function db() {
    return Database::getInstance()->getConnection();
}

function sanitize($data) {
    if (is_array($data)) {
        foreach ($data as $key => $value) {
            $data[$key] = sanitize($value);
        }
        return $data;
    }
    return trim(htmlspecialchars($data, ENT_QUOTES, 'UTF-8'));
}

function generateOrderCode() {
    $prefix = 'ORD';
    $timestamp = date('ymdHis');
    $random = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 4));
    return $prefix . $timestamp . $random;
}

function generateFoodCode($order_type) {
    $prefixes = [
        'delivery' => 'DEL',
        'dine_in' => 'DIN',
        'pickup' => 'PIC'
    ];

    $prefix = isset($prefixes[$order_type]) ? $prefixes[$order_type] : 'ORD';
    $timestamp = date('Hi'); // Hour and minute
    $random = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 3));
    return $prefix . $timestamp . $random;
}

function formatCurrency($amount) {
    return '$' . number_format($amount, 2);
}

function getOrderStatusBadge($status_id) {
    $statuses = [
        1 => ['label' => 'Pending', 'class' => 'badge-warning'],
        2 => ['label' => 'Confirmed', 'class' => 'badge-info'],
        3 => ['label' => 'Preparing', 'class' => 'badge-primary'],
        4 => ['label' => 'Ready', 'class' => 'badge-success'],
        5 => ['label' => 'Delivered', 'class' => 'badge-success'],
        6 => ['label' => 'Cancelled', 'class' => 'badge-danger']
    ];

    return isset($statuses[$status_id]) ? $statuses[$status_id] : ['label' => 'Unknown', 'class' => 'badge-secondary'];
}

function getOrderTypeLabel($type) {
    $types = [
        'delivery' => 'Delivery',
        'dine_in' => 'Dine In',
        'pickup' => 'Pick Up'
    ];

    return isset($types[$type]) ? $types[$type] : 'Unknown';
}

function getOrderTypeIcon($type) {
    $icons = [
        'delivery' => 'fas fa-truck',
        'dine_in' => 'fas fa-utensils',
        'pickup' => 'fas fa-shopping-bag'
    ];

    return isset($icons[$type]) ? $icons[$type] : 'fas fa-question';
}

// Session management functions
function requireAdminSession() {
    if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
        header("Location: login.php");
        exit;
    }
}

function requireKitchenSession() {
    if (!isset($_SESSION['kitchen_logged_in']) || !$_SESSION['kitchen_logged_in']) {
        header("Location: login.php");
        exit;
    }
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'];
}

function isKitchenLoggedIn() {
    return isset($_SESSION['kitchen_logged_in']) && $_SESSION['kitchen_logged_in'];
}

// Get current page for back button functionality
function getCurrentPage() {
    return basename($_SERVER['PHP_SELF']);
}

function getBackUrl() {
    $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';
    $current_page = getCurrentPage();

    // Define back URLs based on current page
    $back_urls = [
        'menu.php' => 'index.php',
        'cart.php' => 'menu.php',
        'order_confirmation.php' => 'cart.php',
        'track.php' => 'index.php',
        'manage_menu.php' => 'dashboard.php',
        'manage_orders.php' => 'dashboard.php',
        'reports.php' => 'dashboard.php',
        'manage_tables.php' => 'dashboard.php'
    ];

    if (isset($back_urls[$current_page])) {
        return $back_urls[$current_page];
    }

    // Default fallback
    return 'index.php';
}
?>
