<?php
// Shared top part of every page: <head>, site title and main navigation.
// Each page sets $pageTitle before including this file.
// A page may also set $bodyClass (e.g. 'admin') to change the page layout.

// The file name of the page being shown, e.g. "events.php". Used to highlight the menu link.
$currentPage = basename($_SERVER['PHP_SELF']);
$bodyClass = $bodyClass ?? '';

// Number of upcoming confirmed bookings, shown as a small badge next to "My bookings".
$bookingBadge = 0;
if (isset($_SESSION['user_id'])) {
    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM bookings JOIN events ON bookings.event_id = events.id
                                   WHERE bookings.user_id = ? AND bookings.status = 'Confirmed' AND events.event_date >= CURDATE()");
    mysqli_stmt_bind_param($stmt, 'i', $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);
    $bookingBadge = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];
}

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#1f2346" />
    <title><?php echo e($pageTitle); ?> | Campus Events</title>
    <link rel="preload" href="assets/fonts/figtree-latin-var.woff2" as="font" type="font/woff2" crossorigin />
    <link rel="stylesheet" href="assets/styles.css?v=<?php echo filemtime(__DIR__ . '/../assets/styles.css'); ?>" />
    <link rel="icon" href="assets/favicon.svg" type="image/svg+xml" />
    <script>
      // Apply the saved light/dark theme before the page is drawn, so it never flashes.
      try { var t = localStorage.getItem('theme'); if (t) document.documentElement.dataset.theme = t; } catch (e) {}
      document.documentElement.classList.add('js');
    </script>
    <script src="assets/app.js?v=<?php echo filemtime(__DIR__ . '/../assets/app.js'); ?>" defer></script>
  </head>
  <body class="<?php echo e($bodyClass); ?>">
    <?php include __DIR__ . '/icons.php'; ?>
    <a class="skip" href="#main">Skip to content</a>
    <header class="masthead">
      <div class="masthead-inner">
        <a class="brand" href="index.php" aria-label="Campus Events home">
          <span class="brand-mark" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
          <span class="brand-name">Campus Events</span>
        </a>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
          <?php echo icon('menu', 'when-closed') . icon('close', 'when-open'); ?><span class="sr-only">Menu</span>
        </button>

        <nav id="site-nav" class="site-nav" aria-label="Main navigation">
          <a href="index.php" <?php echo navCurrent('index.php', $currentPage); ?>>Home</a>
          <a href="events.php" <?php echo navCurrent(['events.php', 'event-details.php', 'book-event.php'], $currentPage); ?>>Events</a>
          <a href="my-bookings.php" <?php echo navCurrent(['my-bookings.php', 'booking-confirmation.php'], $currentPage); ?>>My bookings<?php if ($bookingBadge > 0): ?> <span class="badge" aria-label="<?php echo $bookingBadge; ?> upcoming"><?php echo $bookingBadge; ?></span><?php endif; ?></a>

          <details class="account-menu">
            <?php if (isset($_SESSION['user_id'])): ?>
              <!-- Logged in: show the user's name and account links -->
              <summary><span class="avatar" aria-hidden="true"><?php echo e(initials($_SESSION['user_name'])); ?></span><span class="account-name"><?php echo e($_SESSION['user_name']); ?></span><?php echo icon('chevron'); ?></summary>
              <div class="account-links">
                <a href="profile.php"><?php echo icon('user'); ?>My profile</a>
                <?php if ($_SESSION['role'] == 'admin'): ?>
                  <a href="admin.php"><?php echo icon('chart'); ?>Admin dashboard</a>
                <?php endif; ?>
                <a href="logout.php"><?php echo icon('logout'); ?>Log out</a>
              </div>
            <?php else: ?>
              <!-- Not logged in -->
              <summary><?php echo icon('user'); ?><span class="account-name">Log in</span><?php echo icon('chevron'); ?></summary>
              <div class="account-links">
                <a href="login.php"><?php echo icon('arrow'); ?>Log in</a>
                <a href="register.php"><?php echo icon('plus'); ?>Create account</a>
                <a href="reset-password.php"><?php echo icon('settings'); ?>Reset password</a>
              </div>
            <?php endif; ?>
          </details>

          <button class="theme-toggle" type="button" aria-label="Switch between light and dark theme">
            <?php echo icon('moon', 'when-light') . icon('sun', 'when-dark'); ?>
          </button>
        </nav>
      </div>
    </header>
