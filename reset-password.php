<?php
// reset-password.php - Choose a new password.
// Anyone can open it, because users who forgot their password cannot log in.

// Start the session and connect to the database ($conn).
include 'includes/db.php';

// Error text shown under the form.
$message = '';

// Handle the reset form.
// XAMPP cannot send emails, so the user proves who they are with their email + student ID.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Read the form values.
    $email = trim($_POST['email']);
    $studentId = trim($_POST['student_id']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    // Check the new password before looking up the account.
    if (strlen($password) < 8) {
        $message = 'Your new password must be at least 8 characters.';
    } elseif ($password != $confirmPassword) {
        $message = 'Passwords do not match. Please re-enter them.';
    } else {
        // 1. Find the account that matches both the email and the student ID.
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? AND student_id = ?");
        // 'ss' = both values are strings.
        mysqli_stmt_bind_param($stmt, 'ss', $email, $studentId);
        mysqli_stmt_execute($stmt);
        $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($user) {
            // 2. Save the new password as a hash.
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");
            // 'si' = password hash (string), user id (integer).
            mysqli_stmt_bind_param($stmt, 'si', $passwordHash, $user['id']);
            mysqli_stmt_execute($stmt);

            // Success: go to the login page, which shows "Password updated".
            header('Location: login.php?reset=1');
            exit;
        } else {
            $message = 'No account matches that email and student ID.';
        }
    }
}

// Page title for the browser tab, then print the shared <head> and menu.
$pageTitle = 'Password Reset';
include 'includes/header.php';
?>
    <main id="main" class="centered-page">
      <h1>Password Reset</h1>
      <p>Confirm your university email and student ID, then choose a new password.</p>
      <section class="panel form-panel" aria-label="Password Reset form">
        <form method="post" action="reset-password.php">
          <!-- Proof of identity: email and student ID -->
          <label for="email">University email</label>
          <input id="email" name="email" type="email" required />
          <label for="student_id">Student ID</label>
          <input id="student_id" name="student_id" type="text" required />
          <!-- New password typed twice to avoid typing mistakes -->
          <label for="password">New password</label>
          <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required />
          <label for="confirm_password">Confirm new password</label>
          <input id="confirm_password" name="confirm_password" type="password" minlength="8" autocomplete="new-password" required />
          <button type="submit">Reset password</button>
          <!-- Error message from the server, if any -->
          <p class="form-message" role="status"><?php echo htmlspecialchars($message); ?></p>
        </form>
        <!-- Return without changing anything -->
        <a href="login.php">Back to login</a>
      </section>
    </main>
<?php include 'includes/footer.php'; ?>
