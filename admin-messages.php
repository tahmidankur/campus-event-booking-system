<?php
include 'includes/db.php';
include 'includes/admin-only.php';   // administrators only

$message = '';

// 1. Delete a contact message when its Delete button is pressed.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $messageId = (int) $_POST['message_id'];
    $stmt = mysqli_prepare($conn, "DELETE FROM contact_messages WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $messageId);
    mysqli_stmt_execute($stmt);
    $message = 'Message deleted.';
}

// 2. Load all contact messages, newest first.
$contactMessages = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY created_at DESC, id DESC");

$pageTitle = 'Messages';
$bodyClass = 'admin';
include 'includes/header.php';
?>
    <main id="main">
      <?php include 'includes/admin-nav.php'; ?>
      <div class="page-head">
        <h1>Messages</h1>
        <p class="lede">Questions sent through the Contact page, newest first.</p>
      </div>
      <p class="form-message page-message" role="status"><?php echo e($message); ?></p>

      <?php if (mysqli_num_rows($contactMessages) == 0): ?>
        <div class="empty"><?php echo icon('mail'); ?><h2>Inbox zero</h2><p>No messages yet. New questions from the Contact page appear here.</p></div>
      <?php else: ?>
        <section aria-label="Contact messages" style="max-width:900px">
          <?php while ($row = mysqli_fetch_assoc($contactMessages)): ?>
            <article class="message-card">
              <header>
                <div>
                  <span class="tag outline"><?php echo e($row['subject']); ?></span>
                  <h3 style="margin-top:10px"><?php echo e($row['full_name']); ?></h3>
                  <span class="from"><a href="mailto:<?php echo e($row['email']); ?>"><?php echo e($row['email']); ?></a> · <?php echo $row['created_by'] == 'guest' ? 'Guest' : 'Logged-in user'; ?></span>
                </div>
                <time class="from" datetime="<?php echo date('Y-m-d H:i', strtotime($row['created_at'])); ?>"><?php echo date('j M Y, g:i A', strtotime($row['created_at'])); ?></time>
              </header>
              <p><?php echo nl2br(e($row['message'])); ?></p>
              <div class="actions">
                <a class="button small" href="mailto:<?php echo e($row['email']); ?>?subject=<?php echo rawurlencode('Re: ' . $row['subject']); ?>"><?php echo icon('mail'); ?>Reply by email</a>
                <form method="post" action="admin-messages.php" data-confirm="The message from <?php echo e($row['full_name']); ?> will be deleted." data-confirm-title="Delete this message?">
                  <input type="hidden" name="message_id" value="<?php echo $row['id']; ?>" />
                  <button class="ghost small" type="submit"><?php echo icon('trash'); ?>Delete</button>
                </form>
              </div>
            </article>
          <?php endwhile; ?>
        </section>
      <?php endif; ?>
    </main>
<?php include 'includes/footer.php'; ?>
