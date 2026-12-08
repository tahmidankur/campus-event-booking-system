<?php
// Shared top part of every page: <head>, site title and main navigation.
// Each page sets $pageTitle before including this file.

// The file name of the page being shown, e.g. "events.php". Used to highlight the menu link.
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo htmlspecialchars($pageTitle); ?> | Campus Event Booking System</title>
    <link rel="stylesheet" href="assets/styles.css" />
    <script src="assets/app.js" defer></script>
  </head>
  <body>
    <a class="skip" href="#main">Skip to content</a>
    <header>
      <a class="site-title" href="index.php"><span class="brand-icon" aria-hidden="true">C</span>Campus Events</a>
      <nav aria-label="Main navigation">
        <a href="index.php" <?php if ($currentPage == 'index.php') echo 'aria-current="page"'; ?>>Home</a>
        <a href="events.php" <?php if ($currentPage == 'events.php') echo 'aria-current="page"'; ?>>Events</a>
        <a href="my-bookings.php" <?php if ($currentPage == 'my-bookings.php') echo 'aria-current="page"'; ?>>My Bookings</a>
        <details class="account-menu">
          <?php if (isset($_SESSION['user_id'])): ?>
            <!-- Logged in: show the user's name and account links -->
            <summary><?php echo htmlspecialchars($_SESSION['user_name']); ?></summary>
            <div class="account-links">
              <a href="profile.php">My profile</a>
              <?php if ($_SESSION['role'] == 'admin'): ?>
                <a href="admin.php">Admin dashboard</a>
              <?php endif; ?>
              <a href="logout.php">Log out</a>
            </div>
          <?php else: ?>
            <!-- Not logged in -->
            <summary>Account</summary>
            <div class="account-links">
              <a href="login.php">Log in</a>
              <a href="register.php">Create account</a>
              <a href="reset-password.php">Reset password</a>
            </div>
          <?php endif; ?>
        </details>
      </nav>
    </header>
