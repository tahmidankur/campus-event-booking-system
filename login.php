<?php
require_once 'includes/bootstrap.php';
$title = 'Login';
$pdo = db();
if (current_user()) {
    redirect('my-bookings.php');
}

$error = '';
$email = $_COOKIE['remember_email'] ?? '';   // cookie set by an earlier login
if (is_post()) {
    csrf_check();
    $email = strtolower(post('email'));
    $st = $pdo->prepare('SELECT id, full_name, password_hash, role FROM users WHERE email = ?');
    $st->execute([$email]);
    $u = $st->fetch();

    // same message for a wrong email and a wrong password
    $hash = $u['password_hash'] ?? '$2y$10$usesomesillystringforsaltedhashing1234567890abcdefghijkl';
    if ($u && password_verify((string) ($_POST['password'] ?? ''), $hash)) {
        session_regenerate_id(true);   // new session id on login stops session fixation
        $_SESSION['user_id'] = (int) $u['id'];
        $_SESSION['name'] = $u['full_name'];
        $_SESSION['role'] = $u['role'];

        // cookie: remember the email for 30 days if the box was ticked
        if (isset($_POST['remember'])) {
            setcookie('remember_email', $email, ['expires' => time() + 30 * 86400, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
        } else {
            setcookie('remember_email', '', ['expires' => time() - 3600, 'path' => '/']);
        }

        $next = $_SESSION['next'] ?? '';
        unset($_SESSION['next']);
        if (!preg_match('#^/[^/\\\\]#', $next)) {
            $next = $u['role'] === 'admin' ? 'admin.php' : 'my-bookings.php';
        }
        redirect($next);
    }
    $error = 'Wrong email or password.';
}

$narrow = true;
require 'includes/header.php';
?>
<h1>Login</h1>
<p>Enter your university email and password.</p>
<section class="panel form-panel" aria-label="Login form">
  <?php if ($error): ?><p class="notice error" role="alert"><?= e($error) ?></p><?php endif; ?>
  <form method="post" action="login.php">
    <?= csrf_field() ?>
    <label for="email">University email</label>
    <input id="email" name="email" type="email" value="<?= e($email) ?>" autocomplete="email" required />
    <label for="password">Password</label>
    <input id="password" name="password" type="password" autocomplete="current-password" required />
    <label class="check"><input type="checkbox" name="remember" value="1"<?= $email !== '' ? ' checked' : '' ?> /> Remember my email on this browser</label>
    <button type="submit">Login</button>
  </form>
  <p><a href="reset-password.php">Forgot your password?</a></p>
  <p>New here? <a href="register.php">Create an account</a></p>
</section>
<?php require 'includes/footer.php'; ?>
