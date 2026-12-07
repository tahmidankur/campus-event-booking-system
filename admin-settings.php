<?php
// Admin settings (admin_settings table), plus the category and venue lists.
require_once 'includes/bootstrap.php';
$title = 'Settings';
$pdo = db();
$user = require_admin();
$errors = [];

if (is_post()) {
    csrf_check();
    $action = post('action');
    if ($action === 'settings') {
        foreach ((array) ($_POST['setting'] ?? []) as $key => $value) {
            $value = trim((string) $value);
            if (!is_string($key) || $value === '' || mb_strlen($value) > 255) {
                $errors[] = 'Every setting needs a value (up to 255 characters).';
                break;
            }
            if (in_array($key, ['session_timeout_minutes', 'reset_token_minutes', 'max_events_on_home'], true) && !ctype_digit($value)) {
                $errors[] = 'Minutes and counts must be whole numbers.';
                break;
            }
        }
        if (!$errors) {
            $up = $pdo->prepare('UPDATE admin_settings SET setting_value = ? WHERE setting_key = ?');
            foreach ($_POST['setting'] as $key => $value) {
                $up->execute([trim((string) $value), $key]);
            }
            flash('success', 'Settings saved.');
            redirect('admin-settings.php');
        }
    } elseif ($action === 'category') {
        $name = post('name');
        if ($name === '' || mb_strlen($name) > 60) {
            $errors[] = 'Enter a category name (up to 60 characters).';
        } else {
            try {
                $pdo->prepare('INSERT INTO categories (name, created_by) VALUES (?, ?)')->execute([$name, $user['id']]);
                flash('success', 'Category added.');
                redirect('admin-settings.php');
            } catch (PDOException $e) {
                $errors[] = 'That category already exists.';
            }
        }
    } elseif ($action === 'venue') {
        $name = post('name');
        $max = post('max_seats');
        if ($name === '' || mb_strlen($name) > 100 || !ctype_digit($max) || (int) $max < 1 || (int) $max > 500) {
            $errors[] = 'Enter a venue name and a seat limit from 1 to 500.';
        } else {
            try {
                $pdo->prepare('INSERT INTO venues (name, max_seats, created_by) VALUES (?, ?, ?)')->execute([$name, (int) $max, $user['id']]);
                flash('success', 'Venue added.');
                redirect('admin-settings.php');
            } catch (PDOException $e) {
                $errors[] = 'That venue already exists.';
            }
        }
    }
}

$settings = $pdo->query('SELECT setting_key, setting_value, description FROM admin_settings ORDER BY id')->fetchAll();
$categories = $pdo->query('SELECT c.name, c.created_at, (SELECT COUNT(*) FROM events e WHERE e.category_id = c.id) AS uses FROM categories c ORDER BY c.name')->fetchAll();
$venues = $pdo->query('SELECT v.name, v.max_seats, (SELECT COUNT(*) FROM events e WHERE e.venue_id = v.id) AS uses FROM venues v ORDER BY v.name')->fetchAll();

require 'includes/header.php';
require 'includes/admin_nav.php';
?>
<h1>Settings</h1>
<?php foreach ($errors as $err): ?><p class="notice error" role="alert"><?= e($err) ?></p><?php endforeach; ?>

<section class="panel form-panel">
  <h2>Site settings</h2>
  <form method="post" action="admin-settings.php">
    <?= csrf_field() ?><input type="hidden" name="action" value="settings" />
    <?php foreach ($settings as $s): ?>
      <label for="set-<?= e($s['setting_key']) ?>"><?= e($s['setting_key']) ?></label>
      <input id="set-<?= e($s['setting_key']) ?>" name="setting[<?= e($s['setting_key']) ?>]" type="text" maxlength="255" value="<?= e($s['setting_value']) ?>" required />
      <p><small><?= e($s['description']) ?></small></p>
    <?php endforeach; ?>
    <button type="submit">Save settings</button>
  </form>
</section>

<div class="home-grid">
  <section class="panel">
    <h2>Categories</h2>
    <ul><?php foreach ($categories as $c): ?><li><?= e($c['name']) ?> <small>(<?= (int) $c['uses'] ?> events)</small></li><?php endforeach; ?></ul>
    <form method="post" action="admin-settings.php">
      <?= csrf_field() ?><input type="hidden" name="action" value="category" />
      <label for="cat-name">New category</label>
      <input id="cat-name" name="name" type="text" maxlength="60" required />
      <button type="submit">Add category</button>
    </form>
  </section>
  <section class="panel">
    <h2>Venues</h2>
    <ul><?php foreach ($venues as $v): ?><li><?= e($v['name']) ?> <small>(<?= (int) $v['max_seats'] ?> seats, <?= (int) $v['uses'] ?> events)</small></li><?php endforeach; ?></ul>
    <form method="post" action="admin-settings.php">
      <?= csrf_field() ?><input type="hidden" name="action" value="venue" />
      <label for="venue-name">New venue</label>
      <input id="venue-name" name="name" type="text" maxlength="100" required />
      <label for="venue-max">Most seats</label>
      <input id="venue-max" name="max_seats" type="number" min="1" max="500" required />
      <button type="submit">Add venue</button>
    </form>
  </section>
</div>
<?php require 'includes/footer.php'; ?>
