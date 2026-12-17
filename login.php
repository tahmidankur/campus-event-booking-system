<?php
// login.php - Log in with email and password.
// Starts the session, records the login and handles the remember-email cookie.

// Start the session and connect to the database ($conn).
include 'includes/db.php';

// Text shown under the form.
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
    // The password is checked but never stored.
    $password = $_POST['password'];

    // Find the user with this email.
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
    // 's' = the email is a string.
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    // Check the password against the stored hash.
    if ($user && password_verify($password, $user['password'])) {
        // SESSION: remember who is logged in on every page.
        session_regenerate_id(true);   // new session ID after login (safer)
        // These four values are read by the other pages.
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        // Record this login in the login_history table.
        // IP address of the visitor's computer.
        $ip = $_SERVER['REMOTE_ADDR'];
        $stmt = mysqli_prepare($conn, "INSERT INTO login_history (user_id, ip_address, created_by) VALUES (?, ?, ?)");
        // 'iss' = user id (integer), IP address and email (strings).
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
        // Same message for a wrong email or password, so accounts are not revealed.
        $message = 'Incorrect email or password.';
    }
}

// Page title for the browser tab, then print the shared <head> and menu.
$pageTitle = 'Login';
include 'includes/header.php';
?>
    <main id="main" class="centered-page">
      <h1>Login</h1>
      <p>Enter your university email and password.</p>
      <section class="panel form-panel" aria-label="Login form">
        <!-- The login form sends its values back to this page -->
        <form method="post" action="login.php">
          <label for="email">University email</label>
          <input id="email" name="email" type="email" value="<?php echo htmlspecialchars($email); ?>" required />
          <label for="password">Password</label>
          <input id="password" name="password" type="password" required />
          <!-- Ticked automatically if the cookie already exists -->
          <label class="checkbox-label"><input type="checkbox" name="remember" <?php if (isset($_COOKIE['remember_email'])) echo 'checked'; ?> /> Remember my email</label>
          <button type="submit">Login</button>
          <!-- Success or error message -->
          <p class="form-message" role="status"><?php echo htmlspecialchars($message); ?></p>
        </form>
        <!-- Help links for users who cannot log in -->
        <a href="reset-password.php">Forgot your password?</a><p>New here? <a href="register.php">Create an account</a></p>
      </section>
    </main>
<?php include 'includes/footer.php'; ?>
