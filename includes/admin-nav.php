<?php
// Administrator menu, shown at the top of every admin page.
// $currentPage is set in includes/header.php and highlights the page being shown.
// edit-event.php has no link of its own, so it highlights "Events".
?>
      <nav class="admin-nav" aria-label="Administrator navigation">
        <a href="admin.php" <?php echo navCurrent('admin.php', $currentPage); ?>><?php echo icon('chart'); ?>Overview</a>
        <a href="manage-events.php" <?php echo navCurrent(['manage-events.php', 'edit-event.php'], $currentPage); ?>><?php echo icon('calendar'); ?>Events</a>
        <a href="create-event.php" <?php echo navCurrent('create-event.php', $currentPage); ?>><?php echo icon('plus'); ?>Create event</a>
        <a href="manage-categories.php" <?php echo navCurrent('manage-categories.php', $currentPage); ?>><?php echo icon('tag'); ?>Categories</a>
        <a href="manage-venues.php" <?php echo navCurrent('manage-venues.php', $currentPage); ?>><?php echo icon('building'); ?>Venues</a>
        <a href="admin-announcements.php" <?php echo navCurrent('admin-announcements.php', $currentPage); ?>><?php echo icon('megaphone'); ?>Announcements</a>
        <a href="admin-messages.php" <?php echo navCurrent('admin-messages.php', $currentPage); ?>><?php echo icon('mail'); ?>Messages</a>
        <a href="admin-settings.php" <?php echo navCurrent('admin-settings.php', $currentPage); ?>><?php echo icon('settings'); ?>Settings</a>
      </nav>
