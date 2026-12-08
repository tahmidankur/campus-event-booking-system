<?php
include 'includes/db.php';

// Remove all session data and end the session, then go back to the login page.
session_unset();
session_destroy();

header('Location: login.php?logged_out=1');
exit;
