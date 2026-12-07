<?php
require_once 'includes/bootstrap.php';
$title = 'Announcements';
$pdo = db();
$user = require_admin();
$errors = [];

if (is_post()) {
    csrf_check();
    if (post('action') === 'toggle') {
        $pdo->prepare('UPDATE announcements SET is_active = 1 - is_active WHERE id = ?')->execute([(int) post('id')]);
        flash('success', 'Announcement updated.');
        redirect('admin-announcements.php');
    }
    $t = post('title');
    $body = post('body');
    if ($t === '' || mb_strlen($t) > 150) {
        $errors[] = 'Enter a title (up to 150 characters).';
    }
    if ($body === '' || mb_strlen($body) > 500) {
        $errors[] = 'Enter text (up to 500 characters).';
    }
    if (!$errors) {
        $pdo->prepare('INSERT INTO announcements (title, body, created_by) VALUES (?, ?, ?)')->execute([$t, $body, $user['id']]);
        flash('success', 'Announcement published on the home page.');
        redirect('admin-announcements.php');
    }
}

$rows = $pdo->query('SELECT a.id, a.title, a.body, a.is_active, a.created_at, u.full_name FROM announcements a JOIN users u ON u.id = a.created_by ORDER BY a.created_at DESC, a.id DESC')->fetchAll();
require 'includes/header.php';
require 'includes/admin_nav.php';
?>
<h1>Announcements</h1>
<p>Active announcements appear at the top of the home page (the newest three).</p>
<section class="panel form-panel">
  <?php foreach ($errors as $err): ?><p class="notice error" role="alert"><?= e($err) ?></p><?php endforeach; ?>
  <form method="post" action="admin-announcements.php">
    <?= csrf_field() ?>
    <label for="title">Title</label>
    <input id="title" name="title" type="text" maxlength="150" value="<?= e(post('title')) ?>" required />
    <label for="body">Text</label>
    <textarea id="body" name="body" rows="3" maxlength="500" required><?= e(post('body')) ?></textarea>
    <button type="submit">Publish</button>
  </form>
</section>
<section class="panel">
  <div class="table-wrap"><table>
    <thead><tr><th>Title</th><th>Posted</th><th>By</th><th>Status</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr><td><?= e($r['title']) ?></td><td><?= e(date('M j, Y', strtotime($r['created_at']))) ?></td><td><?= e($r['full_name']) ?></td>
          <td><span class="status<?= $r['is_active'] ? '' : ' pending' ?>"><?= $r['is_active'] ? 'Active' : 'Hidden' ?></span></td>
          <td><form method="post" action="admin-announcements.php"><?= csrf_field() ?><input type="hidden" name="action" value="toggle" /><input type="hidden" name="id" value="<?= (int) $r['id'] ?>" /><button type="submit" class="link-button"><?= $r['is_active'] ? 'Hide' : 'Show' ?></button></form></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table></div>
</section>
<?php require 'includes/footer.php'; ?>
