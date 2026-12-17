<?php
// register.php - Create a new student account.
// Anyone can open it. New accounts always get the role 'student'.

// Start the session and connect to the database ($conn).
include 'includes/db.php';

// Error text shown under the form.
$message = '';
// Empty values for the first visit; after a failed submit they keep what the user typed.
$fullName = '';
$email = '';
$studentId = '';
$department = '';

// Handle the registration form.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // trim removes spaces typed before or after the text.
    $fullName = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $studentId = trim($_POST['student_id']);
    $department = trim($_POST['department']);
    // Passwords are not trimmed, so they are saved exactly as typed.
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    // 1. Check the form values.
    if ($fullName == '' || $email == '' || $studentId == '') {
        $message = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $message = 'Your password must be at least 8 characters.';
    } elseif ($password != $confirmPassword) {
        $message = 'Passwords do not match. Please re-enter them.';
    } else {
        // 2. Make sure the email is not already registered.
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        // 's' = the email is a string.
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $existing = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($existing) {
            $message = 'An account with this email already exists.';
        } else {
            // 3. Save the new student. The password is stored as a hash, never as plain text.
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "INSERT INTO users (full_name, email, password, student_id, department, role, created_by) VALUES (?, ?, ?, ?, ?, 'student', ?)");
            // 'ssssss' = six string values, one for each ? in the query.
            mysqli_stmt_bind_param($stmt, 'ssssss', $fullName, $email, $passwordHash, $studentId, $department, $email);
            mysqli_stmt_execute($stmt);

            // Success: go to the login page, which shows "Account created".
            header('Location: login.php?registered=1');
            exit;
        }
    }
}

// Page title for the browser tab, then print the shared <head> and menu.
$pageTitle = 'Register';
include 'includes/header.php';
?>
    <main id="main" class="centered-page">
      <h1>Register</h1>
      <p>Create a student account to book campus events.</p>
      <section class="panel form-panel">
        <!-- value="..." puts back what the user typed if there was an error -->
        <form method="post" action="register.php">
          <!-- Personal details -->
          <label for="full_name">Full name</label>
          <input id="full_name" name="full_name" type="text" autocomplete="name" maxlength="100" value="<?php echo htmlspecialchars($fullName); ?>" required />
          <label for="email">University email</label>
          <input id="email" name="email" type="email" autocomplete="email" maxlength="150" value="<?php echo htmlspecialchars($email); ?>" required />
          <label for="student_id">Student ID</label>
          <input id="student_id" name="student_id" type="text" maxlength="20" value="<?php echo htmlspecialchars($studentId); ?>" required />
          <label for="department">Department (optional)</label>
          <input id="department" name="department" type="text" maxlength="100" value="<?php echo htmlspecialchars($department); ?>" />
          <!-- Password typed twice; app.js and PHP both check that they match -->
          <label for="password">Password</label>
          <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required />
          <label for="confirm_password">Confirm password</label>
          <input id="confirm_password" name="confirm_password" type="password" minlength="8" autocomplete="new-password" required />
          <button type="submit">Create account</button>
          <!-- Error message from the server, if any -->
          <p class="form-message" role="status"><?php echo htmlspecialchars($message); ?></p>
        </form>
      </section>
      <!-- Shortcut for users who registered before -->
      <p>Already have an account? <a href="login.php">Log in</a>.</p>
    </main>
<?php include 'includes/footer.php'; ?>
