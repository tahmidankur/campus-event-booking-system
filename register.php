<?php
require_once 'includes/bootstrap.php';
$title = 'Register';
$pdo = db();
if (current_user()) {
    redirect('my-bookings.php');
}

$errors = [];
$old = ['full_name' => '', 'email' => '', 'student_id' => ''];
if (is_post()) {
    csrf_check();
    $old = ['full_name' => post('full_name'), 'email' => strtolower(post('email')), 'student_id' => post('student_id')];
    $password = (string) ($_POST['password'] ?? '');

    if ($old['full_name'] === '' || mb_strlen($old['full_name']) > 100) {
        $errors[] = 'Enter your full name (up to 100 characters).';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || strlen($old['email']) > 255) {
        $errors[] = 'Enter a valid email address.';
    }
    if (!preg_match('/^[A-Za-z0-9]{3,20}$/', $old['student_id'])) {
        $errors[] = 'Student ID must be 3 to 20 letters or digits.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if ($password !== (string) ($_POST['confirm_password'] ?? '')) {
        $errors[] = 'The two passwords do not match.';
    }
    if (!$errors) {
        $st = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $st->execute([$old['email']]);
        if ($st->fetch()) {
            $errors[] = 'That email is already registered. Try logging in.';
        }
    }
    if (!$errors) {
        try {
            // the role is always "student": nobody can make themselves an admin here
            $pdo->prepare("INSERT INTO users (full_name, email, student_id, password_hash, role, created_by) VALUES (?, ?, ?, ?, 'student', 1)")
                ->execute([$old['full_name'], $old['email'], $old['student_id'], password_hash($password, PASSWORD_DEFAULT)]);
            $id = (int) $pdo->lastInsertId();
            $pdo->prepare('UPDATE users SET created_by = id WHERE id = ?')->execute([$id]);   // self-registered
            flash('success', 'Account created. Please log in.');
            redirect('login.php');
        } catch (PDOException $e) {
            log_error('register: ' . $e->getMessage());
            $errors[] = 'We could not create your account. Please try again.';
        }
    }
}

$narrow = true;
require 'includes/header.php';
?>
<h1>Register</h1>
<p>Create a student account to book seats at campus events.</p>
<section class="panel form-panel">
  <?php foreach ($errors as $err): ?><p class="notice error" role="alert"><?= e($err) ?></p><?php endforeach; ?>
  <form method="post" action="register.php">
    <?= csrf_field() ?>
    <label for="full_name">Full name</label>
    <input id="full_name" name="full_name" type="text" autocomplete="name" maxlength="100" value="<?= e($old['full_name']) ?>" required />
    <label for="email">University email</label>
    <input id="email" name="email" type="email" autocomplete="email" value="<?= e($old['email']) ?>" required />
    <label for="student_id">Student ID</label>
    <input id="student_id" name="student_id" type="text" maxlength="20" value="<?= e($old['student_id']) ?>" required />
    <label for="password">Password (8 or more characters)</label>
    <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required />
    <label for="confirm_password">Confirm password</label>
    <input id="confirm_password" name="confirm_password" type="password" minlength="8" autocomplete="new-password" required />
    <button type="submit">Create account</button>
  </form>
</section>
<p>Already have an account? <a href="login.php">Log in</a>.</p>
<?php require 'includes/footer.php'; ?>
