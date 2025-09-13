<?php
// db.php - MySQLi connection with error handling
declare(strict_types=1);

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'phonebook_db');

function get_mysqli(): mysqli {
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($mysqli->connect_errno) {
        // For production you might want to log the error instead of echoing
        http_response_code(500);
        die('Database connection failed: ' . htmlspecialchars($mysqli->connect_error));
    }
    // Set charset
    if (! $mysqli->set_charset('utf8mb4')) {
        // ignore or handle error
    }
    return $mysqli;
}

// Helper to close statement safely
function safe_close_stmt(?mysqli_stmt $stmt): void {
    if ($stmt) $stmt->close();
}
