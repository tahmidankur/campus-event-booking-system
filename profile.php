<?php
require_once 'includes/bootstrap.php';
$title = 'Profile';
$pdo = db();
$user = require_login();
$errors = [];

if (is_post()) {
    csrf_check();
    if (post('action') === 'password') {
        $st = $pdo->prepare('SELECT password_hash FROM users WHERE id = ?');
        $st->execute([$user['id']]);
        $row = $st->fetch();
        $new = (string) ($_POST['new_password'] ?? '');
        if (!password_verify((string) ($_POST['current_password'] ?? ''), $row['password_hash'])) {
            $errors[] = 'Your current password is not correct.';
        } elseif (strlen($new) < 8) {
            $errors[] = 'The new password must be at least 8 characters.';
        } elseif ($new !== (string) ($_POST['confirm_password'] ?? '')) {
            $errors[] = 'The new passwords do not match.';
        } else {
            $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $user['id']]);
            session_regenerate_id(true);
            flash('success', 'Password changed.');
            redirect('profile.php');
        }
    } else {
        $name = post('full_name');
        $email = strtolower(post('email'));
        $sid = post('student_id');
        $dept = post('department');
        if ($name === '' || mb_strlen($name) > 100) {
            $errors[] = 'Enter your full name (up to 100 characters).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Enter a valid email address.';
        }
        if ($sid !== '' && !preg_match('/^[A-Za-z0-9]{3,20}$/', $sid)) {
            $errors[] = 'Student ID must be 3 to 20 letters or digits.';
        }
        if (mb_strlen($dept) > 100) {
            $errors[] = 'Department is too long.';
        }
        if (!$errors) {
            $st = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id <> ?');
            $st->execute([$email, $user['id']]);
            if ($st->fetch()) {
                $errors[] = 'That email belongs to another account.';
            }
        }
        if (!$errors) {
            $pdo->prepare('UPDATE users SET full_name = ?, email = ?, student_id = ?, department = ? WHERE id = ?')
                ->execute([$name, $email, $sid === '' ? null : $sid, $dept === '' ? null : $dept, $user['id']]);
            $_SESSION['name'] = $name;
            flash('success', 'Profile saved.');
            redirect('profile.php');
        }
    }
}

$st = $pdo->prepare('SELECT full_name, email, student_id, department, role, created_at FROM users WHERE id = ?');
$st->execute([$user['id']]);
$me = $st->fetch();
$narrow = true;
require 'includes/header.php';
?>
<h1>User Profile</h1>
<p>View and update your information. Account type: <?= e($me['role']) ?> · member since <?= e(date('M j, Y', strtotime($me['created_at']))) ?>.</p>
<?php foreach ($errors as $err): ?><p class="notice error" role="alert"><?= e($err) ?></p><?php endforeach; ?>

<section class="panel form-panel" aria-label="Profile form">
  <form method="post" action="profile.php">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="profile" />
    <label for="full_name">Full name</label>
    <input id="full_name" name="full_name" type="text" maxlength="100" value="<?= e($_POST['full_name'] ?? $me['full_name']) ?>" required />
    <label for="email">University email</label>
    <input id="email" name="email" type="email" value="<?= e($_POST['email'] ?? $me['email']) ?>" required />
    <label for="student_id">Student ID</label>
    <input id="student_id" name="student_id" type="text" maxlength="20" value="<?= e($_POST['student_id'] ?? $me['student_id']) ?>" />
    <label for="department">Department</label>
    <input id="department" name="department" type="text" maxlength="100" value="<?= e($_POST['department'] ?? $me['department']) ?>" />
    <button type="submit">Save changes</button>
  </form>
</section>

<section class="panel form-panel" aria-label="Change password form">
  <h2>Change password</h2>
  <form method="post" action="profile.php">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="password" />
    <label for="current_password">Current password</label>
    <input id="current_password" name="current_password" type="password" autocomplete="current-password" required />
    <label for="new_password">New password</label>
    <input id="new_password" name="new_password" type="password" minlength="8" autocomplete="new-password" required />
    <label for="confirm_password">Confirm new password</label>
    <input id="confirm_password" name="confirm_password" type="password" minlength="8" autocomplete="new-password" required />
    <button type="submit">Change password</button>
  </form>
</section>
<?php require 'includes/footer.php'; ?>
