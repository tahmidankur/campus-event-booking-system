<?php
include 'includes/db.php';

$message = '';

// 1. Messages sent from other pages through the address bar.
if (isset($_GET['registered'])) $message = 'Account created. You can now log in.';
if (isset($_GET['reset']))      $message = 'Password updated. Log in with your new password.';
if (isset($_GET['logged_out'])) $message = 'You have been logged out.';
if (isset($_GET['need']) && $_GET['need'] == 'login') $message = 'Please log in to continue.';
if (isset($_GET['need']) && $_GET['need'] == 'admin') $message = 'Please log in with an administrator account.';

// 2. COOKIE: fill in the email saved by "Remember my email" on an earlier visit.
$email = $_COOKIE['remember_email'] ?? '';

// 3. Handle the login form.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Find the user with this email.
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    // Check the password against the stored hash.
    if ($user && password_verify($password, $user['password'])) {
        // SESSION: remember who is logged in on every page.
        session_regenerate_id(true);   // new session ID after login (safer)
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        // Record this login in the login_history table.
        $ip = $_SERVER['REMOTE_ADDR'];
        $stmt = mysqli_prepare($conn, "INSERT INTO login_history (user_id, ip_address, created_by) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'iss', $user['id'], $ip, $user['email']);
        mysqli_stmt_execute($stmt);

        // COOKIE: save the email for 30 days, or delete the cookie if the box is not ticked.
        if (isset($_POST['remember'])) {
            setcookie('remember_email', $user['email'], time() + 60 * 60 * 24 * 30);
        } else {
            setcookie('remember_email', '', time() - 3600);
        }

        // Admins go to the dashboard, students to the home page.
        if ($user['role'] == 'admin') {
            header('Location: admin.php');
        } else {
            header('Location: index.php');
        }
        exit;
    } else {
        $message = 'Incorrect email or password.';
    }
}

$pageTitle = 'Log in';
include 'includes/header.php';
?>
    <main id="main">
      <div class="auth">
        <aside class="auth-art" aria-hidden="true">
          <p class="display">See you there</p>
          <ul>
            <li><?php echo icon('ticket'); ?>Free places at every campus event</li>
            <li><?php echo icon('calendar'); ?>All your bookings in one list</li>
            <li><?php echo icon('star'); ?>Review the events you went to</li>
          </ul>
          <div class="band-stack">
            <span class="band-violet"><span>Academic · Music · Social · Sport</span></span>
            <span class="band-orange"><span>Free places · Campus Events</span></span>
          </div>
        </aside>
        <section class="auth-form" aria-labelledby="login-title">
          <h1 id="login-title">Log in</h1>
          <p>Use your university email and password.</p>
          <p class="form-message" role="status"><?php echo e($message); ?></p>
          <form method="post" action="login.php" style="margin-top:22px">
            <label for="email">University email</label>
            <input id="email" name="email" type="email" autocomplete="email" value="<?php echo e($email); ?>" required />
            <label for="password">Password</label>
            <div class="password-field">
              <input id="password" name="password" type="password" autocomplete="current-password" required />
              <button class="reveal" type="button" aria-label="Show password" aria-pressed="false" hidden><?php echo icon('eye', 'when-hidden') . icon('eye-off', 'when-shown'); ?></button>
            </div>
            <label class="checkbox-label"><input type="checkbox" name="remember" <?php if (isset($_COOKIE['remember_email'])) echo 'checked'; ?> /> Remember my email</label>
            <button type="submit"><?php echo icon('arrow'); ?>Log in</button>
          </form>
          <div class="form-foot">
            <a href="reset-password.php">Forgot your password?</a>
            <p>New here? <a href="register.php">Create an account</a></p>
          </div>
          <div class="demo-accounts">
            <strong>Test accounts</strong>
            Student: <code>student@mytru.ca</code> / <code>Student@123</code><br />
            Admin: <code>admin@tru.ca</code> / <code>Admin@123</code>
          </div>
        </section>
      </div>
    </main>
<?php include 'includes/footer.php'; ?>
