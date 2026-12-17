<?php
// logout.php - Ends the session. It has no page of its own.

// Start the session and connect to the database ($conn).
include 'includes/db.php';

// Remove all session data and end the session, then go back to the login page.
// Empty $_SESSION, then delete the session on the server.
session_unset();
session_destroy();

// "logged_out=1" makes login.php show a goodbye message.
header('Location: login.php?logged_out=1');
// Nothing else should run after a redirect.
exit;
