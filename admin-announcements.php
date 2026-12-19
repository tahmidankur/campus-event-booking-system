<?php
include 'includes/db.php';
include 'includes/admin-only.php';   // administrators only

$message = '';

// 1. Handle the two forms. The hidden "action" input says which one was sent.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // 1a. Add a new announcement.
    if ($_POST['action'] == 'add') {
        $title = trim($_POST['title']);
        $text = trim($_POST['message']);

        if ($title == '' || $text == '') {
            $message = 'Please enter a title and a message.';
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO announcements (title, message, created_by) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, 'sss', $title, $text, $_SESSION['user_email']);
            mysqli_stmt_execute($stmt);
            $message = 'Announcement added. It now shows on the home page.';
        }
    }

    // 1b. Delete an announcement.
    if ($_POST['action'] == 'delete') {
        $announcementId = (int) $_POST['announcement_id'];
        $stmt = mysqli_prepare($conn, "DELETE FROM announcements WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $announcementId);
        mysqli_stmt_execute($stmt);
        $message = 'Announcement deleted.';
    }
}

// 2. Load all announcements, newest first.
$announcements = mysqli_query($conn, "SELECT * FROM announcements ORDER BY created_at DESC, id DESC");

$pageTitle = 'Announcements';
$bodyClass = 'admin';
include 'includes/header.php';
?>
    <main id="main">
      <?php include 'includes/admin-nav.php'; ?>
      <div class="page-head">
        <h1>Announcements</h1>
        <p class="lede">News for students. The latest 3 are shown on the home page as campus notices.</p>
      </div>
      <p class="form-message page-message" role="status"><?php echo e($message); ?></p>

      <div class="admin-split">
        <!-- All announcements from the announcements table -->
        <section aria-label="All announcements">
          <?php if (mysqli_num_rows($announcements) == 0): ?>
            <div class="empty"><?php echo icon('megaphone'); ?><h3>No announcements yet</h3><p>Post the first one with the form.</p></div>
          <?php endif; ?>
          <?php $position = 0; ?>
          <?php while ($announcement = mysqli_fetch_assoc($announcements)): ?>
            <?php $position++; ?>
            <article class="message-card">
              <header>
                <h3><?php echo e($announcement['title']); ?></h3>
                <?php if ($position <= 3): ?><span class="tag ok">On the home page</span><?php else: ?><span class="tag off">Archived</span><?php endif; ?>
              </header>
              <p><?php echo nl2br(e($announcement['message'])); ?></p>
              <div class="actions">
                <span class="from"><?php echo date('j M Y', strtotime($announcement['created_at'])); ?> · <?php echo e($announcement['created_by']); ?></span>
                <form method="post" action="admin-announcements.php" data-confirm="“<?php echo e($announcement['title']); ?>” will be removed from the site." data-confirm-title="Delete this announcement?">
                  <input type="hidden" name="action" value="delete" />
                  <input type="hidden" name="announcement_id" value="<?php echo $announcement['id']; ?>" />
                  <button class="ghost small" type="submit"><?php echo icon('trash'); ?>Delete</button>
                </form>
              </div>
            </article>
          <?php endwhile; ?>
        </section>

        <!-- Form to add an announcement -->
        <section class="form-panel">
          <h2>Post an announcement</h2>
          <form method="post" action="admin-announcements.php">
            <input type="hidden" name="action" value="add" />
            <label for="title">Title</label>
            <input id="title" name="title" type="text" maxlength="150" required />
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" maxlength="2000" required></textarea>
            <button type="submit"><?php echo icon('megaphone'); ?>Post announcement</button>
          </form>
        </section>
      </div>
    </main>
<?php include 'includes/footer.php'; ?>
