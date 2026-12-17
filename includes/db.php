<?php
// Included at the top of every page.
// It starts the session and connects to the MySQL database.

// 1. Session cookie settings, then start the session.
// The session remembers who is logged in, using a cookie called PHPSESSID.
// httponly = JavaScript cannot read the cookie.
// samesite=Lax = the cookie is not sent with forms posted from other websites.
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

// 2. Database settings (XAMPP default: user "root" with no password).
// Server that runs MySQL (our own computer).
$host = 'localhost';
// MySQL account name.
$username = 'root';
// MySQL account password (empty by default in XAMPP).
$password = '';
// The database created by database/campus_events.sql.
$database = 'campus_events';

// 3. Connect to MySQL. Any SQL error stops the page with an error message.
// Make mysqli throw an exception when something goes wrong.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    // $conn is the connection that every page uses for its queries.
    $conn = mysqli_connect($host, $username, $password, $database);
    // utf8mb4 supports all characters, including symbols and emoji.
    mysqli_set_charset($conn, 'utf8mb4');
} catch (mysqli_sql_exception $error) {
    // Show a helpful message instead of the technical error details.
    die('Could not connect to the database. Start MySQL in XAMPP and import database/campus_events.sql.');
}
