<?php
// Expects $title (page title). Pages call require 'includes/bootstrap.php' first.
$user = current_user();
$here = basename($_SERVER['SCRIPT_NAME']);
$site = setting('site_name', 'Campus Events');
$cur  = fn(string $page) => $here === $page ? ' aria-current="page"' : '';
$flash = take_flash();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= e($title ?? 'Home') ?> | Campus Event Booking System</title>
  <link rel="stylesheet" href="assets/styles.css" />
  <script src="assets/app.js" defer></script>
</head>
<body>
  <a class="skip" href="#main">Skip to content</a>
  <header>
    <a class="site-title" href="index.php"><span class="brand-icon" aria-hidden="true"><?= e(mb_substr($site, 0, 1)) ?></span><?= e($site) ?></a>
    <nav aria-label="Main navigation">
      <a href="index.php"<?= $cur('index.php') ?>>Home</a>
      <a href="events.php"<?= $cur('events.php') ?>>Events</a>
      <a href="my-bookings.php"<?= $cur('my-bookings.php') ?>>My Bookings</a>
      <?php if ($user && $user['role'] === 'admin'): ?>
        <a href="admin.php"<?= $cur('admin.php') ?>>Admin</a>
      <?php endif; ?>
      <details class="account-menu">
        <summary><?= $user ? e($user['name']) : 'Account' ?></summary>
        <div class="account-links">
          <?php if ($user): ?>
            <a href="profile.php">My profile</a>
            <form method="post" action="logout.php" class="logout-form"><?= csrf_field() ?><button type="submit" class="link-button">Log out</button></form>
          <?php else: ?>
            <a href="login.php">Log in</a>
            <a href="register.php">Create account</a>
            <a href="reset-password.php">Reset password</a>
          <?php endif; ?>
        </div>
      </details>
    </nav>
  </header>
  <main id="main"<?= !empty($narrow) ? ' class="centered-page"' : '' ?>>
<?php if ($flash): ?>
    <p class="notice <?= e($flash[0]) ?>" role="status"><?= e($flash[1]) ?></p>
<?php endif; ?>
