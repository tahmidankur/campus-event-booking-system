<?php $here = basename($_SERVER['SCRIPT_NAME']); $cur = fn(string $p) => $here === $p ? ' aria-current="page"' : ''; ?>
<nav class="section-nav" aria-label="Administrator navigation">
  <a href="admin.php"<?= $cur('admin.php') ?>>Overview</a>
  <a href="manage-events.php"<?= $cur('manage-events.php') ?>>Manage events</a>
  <a href="create-event.php"<?= $cur('create-event.php') ?>>Create event</a>
  <a href="admin-announcements.php"<?= $cur('admin-announcements.php') ?>>Announcements</a>
  <a href="admin-messages.php"<?= $cur('admin-messages.php') ?>>Messages</a>
  <a href="admin-settings.php"<?= $cur('admin-settings.php') ?>>Settings</a>
</nav>
