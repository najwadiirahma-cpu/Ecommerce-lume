<?php
/**
 * Main Configuration File
 * Provides database connections for all project files
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database configuration
// Use 127.0.0.1 instead of localhost to avoid socket issues on some hosting environments
if (!defined('DB_HOST')) define('DB_HOST', '127.0.0.1');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');
if (!defined('DB_NAME')) define('DB_NAME', 'jewellery_shop');

// Base URL Configuration
if (!defined('BASE_URL')) {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    // Detect if running in a subdirectory (like /ecommerce-Lume)
    $script_dir = dirname($_SERVER['SCRIPT_NAME']);
    // Normalize slashes and remove trailing slash
    $base_path = rtrim(str_replace('\\', '/', $script_dir), '/');
    
    // In many hosting setups, we might want to manually set this if auto-detection fails
    // But for now, let's try to detect the root of the project.
    // However, since config is in /database/, we need to be careful.
    // A better approach for this project might be to look for the known folder name or just root if it's a subdomain.
    
    // Simple Auto-detection:
    // If we are on localhost, we likely have /ecommerce-Lume
    // If we are on lume.unaux.com, it's likely the root /
    
    if ($host === 'localhost' || $host === '127.0.0.1') {
        define('BASE_URL', $protocol . "://" . $host . "/ecommerce-Lume");
    } else {
        // Assume production root
        define('BASE_URL', $protocol . "://" . $host);
    }
}
$BASE_URL = BASE_URL; // Expose as variable for legacy support

if (!function_exists('getDBConnection')) {
    /**
     * Get MySQLi database connection
     * @return mysqli
     */
    function getDBConnection() {
        static $conn = null;
        
        if ($conn === null) {
            $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            
            if ($conn->connect_error) {
                die("Database Connection Failed: " . $conn->connect_error);
            }
            
            // Set charset to utf8mb4
            $conn->set_charset("utf8mb4");
        }
        
        return $conn;
    }
}

if (!function_exists('getPDOConnection')) {
    /**
     * Get PDO database connection
     * @return PDO
     */
    function getPDOConnection() {
        static $pdo = null;
        
        if ($pdo === null) {
            try {
                $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
                $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]);
            } catch (PDOException $e) {
                die("Database Connection Failed: " . $e->getMessage());
            }
        }
        
        return $pdo;
    }
}

// Create backward-compatible $conn variable for existing code
$conn = getDBConnection();

// Create a PDO connection instance for use in files that expect $db variable
$db = getPDOConnection();
?>
