<?php
// Administrator menu, shown at the top of every admin page.
// $currentPage is set in includes/header.php and highlights the page being shown.
// edit-event.php has no link of its own, so it highlights "Manage events".
?>
      <nav class="section-nav" aria-label="Administrator navigation">
        <a href="admin.php" <?php if ($currentPage == 'admin.php') echo 'aria-current="page"'; ?>>Overview</a>
        <a href="manage-events.php" <?php if ($currentPage == 'manage-events.php' || $currentPage == 'edit-event.php') echo 'aria-current="page"'; ?>>Manage events</a>
        <a href="create-event.php" <?php if ($currentPage == 'create-event.php') echo 'aria-current="page"'; ?>>Create event</a>
        <a href="manage-categories.php" <?php if ($currentPage == 'manage-categories.php') echo 'aria-current="page"'; ?>>Categories</a>
        <a href="manage-venues.php" <?php if ($currentPage == 'manage-venues.php') echo 'aria-current="page"'; ?>>Venues</a>
        <a href="admin-announcements.php" <?php if ($currentPage == 'admin-announcements.php') echo 'aria-current="page"'; ?>>Announcements</a>
        <a href="admin-messages.php" <?php if ($currentPage == 'admin-messages.php') echo 'aria-current="page"'; ?>>Messages</a>
        <a href="admin-settings.php" <?php if ($currentPage == 'admin-settings.php') echo 'aria-current="page"'; ?>>Settings</a>
      </nav>
