<?php
// Include on administrator pages (after includes/db.php).
// Anyone who is not logged in as an admin is sent to the login page.
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    // Redirect the browser; "need=admin" makes login.php explain why.
    header('Location: login.php?need=admin');
    // Stop here so the protected page is never printed.
    exit;
}
