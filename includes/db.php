<?php
// Included at the top of every page.
// It starts the session and connects to the MySQL database.

// 1. Session cookie settings, then start the session.
// The session remembers who is logged in, using a cookie called PHPSESSID.
// httponly = JavaScript cannot read the cookie.
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

// 2. Database settings (XAMPP default: user "root" with no password).
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'campus_events';

// 3. Connect to MySQL. Any SQL error stops the page with an error message.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = mysqli_connect($host, $username, $password, $database);
    mysqli_set_charset($conn, 'utf8mb4');
} catch (mysqli_sql_exception $error) {
    die('Could not connect to the database. Start MySQL in XAMPP and import database/campus_events.sql.');
}

// 4. Helper functions for printing pages (escaping, category colours, icons, barcodes).
require_once __DIR__ . '/helpers.php';
