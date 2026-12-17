<?php
// Include on pages that only logged-in users may open (after includes/db.php).
// Visitors who are not logged in are sent to the login page.
if (!isset($_SESSION['user_id'])) {
    // Redirect the browser; "need=login" makes login.php explain why.
    header('Location: login.php?need=login');
    // Stop here so the protected page is never printed.
    exit;
}
