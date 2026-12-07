<?php
require_once 'includes/bootstrap.php';
$title = 'Messages';
$pdo = db();
$user = require_admin();

if (is_post()) {
    csrf_check();
    $pdo->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?")->execute([(int) post('id')]);
    redirect('admin-messages.php');
}
$rows = $pdo->query('SELECT id, full_name, email, topic, message, status, created_at FROM contact_messages ORDER BY status = \'new\' DESC, created_at DESC')->fetchAll();
require 'includes/header.php';
require 'includes/admin_nav.php';
?>
<h1>Messages</h1>
<p>Messages sent from the Contact page. New messages are listed first.</p>
<?php foreach ($rows as $m): ?>
  <article class="panel">
    <p><span class="status<?= $m['status'] === 'read' ? ' pending' : '' ?>"><?= e(ucfirst($m['status'])) ?></span> <strong><?= e($m['topic']) ?></strong></p>
    <p><?= e($m['full_name']) ?> (<a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a>) · <?= e(format_when($m['created_at'])) ?></p>
    <p><?= nl2br(e($m['message'])) ?></p>
    <?php if ($m['status'] === 'new'): ?>
      <form method="post" action="admin-messages.php"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $m['id'] ?>" /><button type="submit">Mark as read</button></form>
    <?php endif; ?>
  </article>
<?php endforeach; ?>
<?php if (!$rows): ?><section class="panel"><p>No messages yet.</p></section><?php endif; ?>
<?php require 'includes/footer.php'; ?>
