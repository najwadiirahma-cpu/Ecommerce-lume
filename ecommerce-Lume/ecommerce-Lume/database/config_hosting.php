<?php
/**
 * Hosting Configuration Template
 * Copy this file and rename to config.php in the database folder when deploying to hosting
 * Update the database credentials with your hosting provider's details
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database configuration - UPDATE THESE VALUES FOR YOUR HOSTING
define('DB_HOST', '127.0.0.1');  // Or your hosting's database host (e.g., 'localhost', 'mysql.yourdomain.com')
define('DB_USER', 'your_db_username');  // Your hosting database username
define('DB_PASS', 'your_db_password');  // Your hosting database password
define('DB_NAME', 'your_db_name');      // Your hosting database name

/**
 * Get MySQLi database connection
 * @return mysqli
 */
function getDBConnection() {
    static $conn = null;
    
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($conn->connect_error) {
            // For production, log error instead of displaying it
            error_log("Database Connection Error: " . $conn->connect_error);
            die("Unable to connect to database. Please try again later.");
        }
        
        // Set charset to utf8mb4
        $conn->set_charset("utf8mb4");
    }
    
    return $conn;
}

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
            // For production, log error instead of displaying it
            error_log("Database Connection Error: " . $e->getMessage());
            die("Unable to connect to database. Please try again later.");
        }
    }
    
    return $pdo;
}

// Create backward-compatible $conn variable
$conn = getDBConnection();

// Create a PDO connection instance for use in files that expect $db variable
$db = getPDOConnection();
?>
