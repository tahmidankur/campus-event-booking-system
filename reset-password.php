<?php
require_once 'includes/bootstrap.php';
$title = 'Password Reset';
$pdo = db();

$errors = [];
$resetLink = '';
$sent = false;
$token = (string) ($_GET['token'] ?? $_POST['token'] ?? '');

// look up a valid, unused, unexpired token (only the hash is stored)
$reset = null;
if ($token !== '') {
    $st = $pdo->prepare('SELECT id, user_id FROM password_resets WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW()');
    $st->execute([hash('sha256', $token)]);
    $reset = $st->fetch();
}

if (is_post()) {
    csrf_check();
    if ($token !== '') {
        // step 2: set a new password
        $new = (string) ($_POST['new_password'] ?? '');
        if (!$reset) {
            $errors[] = 'This reset link is invalid or has expired. Please request a new one.';
        } elseif (strlen($new) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        } elseif ($new !== (string) ($_POST['confirm_password'] ?? '')) {
            $errors[] = 'The two passwords do not match.';
        } else {
            try {
                $pdo->beginTransaction();
                $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $reset['user_id']]);
                $pdo->prepare('UPDATE password_resets SET used_at = NOW() WHERE id = ?')->execute([$reset['id']]);
                $pdo->commit();
                flash('success', 'Password updated. You can log in now.');
                redirect('login.php');
            } catch (PDOException $e) {
                $pdo->rollBack();
                log_error('reset: ' . $e->getMessage());
                $errors[] = 'We could not update your password. Please try again.';
            }
        }
    } else {
        // step 1: request a link
        $email = strtolower(post('email'));
        $st = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $st->execute([$email]);
        $u = $st->fetch();
        if ($u) {
            $raw = bin2hex(random_bytes(32));
            $minutes = max(1, (int) setting('reset_token_minutes', '30'));
            $pdo->prepare('INSERT INTO password_resets (user_id, token_hash, expires_at, created_by) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL ? MINUTE), ?)')
                ->execute([$u['id'], hash('sha256', $raw), $minutes, $u['id']]);
            // there is no mail server in the demo, so an admin setting can show the link on screen
            if (setting('demo_show_reset_link', '0') === '1') {
                $resetLink = 'reset-password.php?token=' . $raw;
            }
        }
        $sent = true;   // same answer whether or not the email exists
    }
}

$narrow = true;
require 'includes/header.php';
?>
<h1>Password Reset</h1>
<?php foreach ($errors as $err): ?><p class="notice error" role="alert"><?= e($err) ?></p><?php endforeach; ?>

<?php if ($token !== '' && $reset): ?>
  <p>Choose a new password.</p>
  <section class="panel form-panel">
    <form method="post" action="reset-password.php">
      <?= csrf_field() ?>
      <input type="hidden" name="token" value="<?= e($token) ?>" />
      <label for="new_password">New password</label>
      <input id="new_password" name="new_password" type="password" minlength="8" autocomplete="new-password" required />
      <label for="confirm_password">Confirm new password</label>
      <input id="confirm_password" name="confirm_password" type="password" minlength="8" autocomplete="new-password" required />
      <button type="submit">Set new password</button>
    </form>
  </section>
<?php else: ?>
  <?php if ($token !== '' && !$errors): ?><p class="notice error" role="alert">This reset link is invalid or has expired.</p><?php endif; ?>
  <p>Enter your university email to request a password reset.</p>
  <section class="panel form-panel" aria-label="Password Reset form">
    <?php if ($sent): ?>
      <p class="notice info">If that email has an account, a reset link has been created. It works once and expires in <?= (int) setting('reset_token_minutes', '30') ?> minutes.</p>
      <?php if ($resetLink): ?><p>Demo mode (no email server): <a href="<?= e($resetLink) ?>">open your reset link</a></p><?php endif; ?>
    <?php endif; ?>
    <form method="post" action="reset-password.php">
      <?= csrf_field() ?>
      <label for="email">University email</label>
      <input id="email" name="email" type="email" required />
      <button type="submit">Send reset link</button>
    </form>
    <p><a href="login.php">Back to login</a></p>
  </section>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
