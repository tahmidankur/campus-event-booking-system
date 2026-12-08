<?php
// Include on administrator pages (after includes/db.php).
// Anyone who is not logged in as an admin is sent to the login page.
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php?need=admin');
    exit;
}
