<?php
include 'includes/db.php';

$message = '';
// Empty values for the first visit; after a failed submit they keep what the user typed.
$fullName = '';
$email = '';
$studentId = '';
$department = '';

// Handle the registration form.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullName = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $studentId = trim($_POST['student_id']);
    $department = trim($_POST['department']);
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
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $existing = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($existing) {
            $message = 'An account with this email already exists.';
        } else {
            // 3. Save the new student. The password is stored as a hash, never as plain text.
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "INSERT INTO users (full_name, email, password, student_id, department, role, created_by) VALUES (?, ?, ?, ?, ?, 'student', ?)");
            mysqli_stmt_bind_param($stmt, 'ssssss', $fullName, $email, $passwordHash, $studentId, $department, $email);
            mysqli_stmt_execute($stmt);

            header('Location: login.php?registered=1');
            exit;
        }
    }
}

$pageTitle = 'Create account';
include 'includes/header.php';
?>
    <main id="main">
      <div class="auth">
        <aside class="auth-art" aria-hidden="true">
          <p class="display">Join the crowd</p>
          <p>One free account for every workshop, gig, social and match on campus.</p>
          <ul>
            <li><?php echo icon('check'); ?>Book places for you and your friends</li>
            <li><?php echo icon('check'); ?>Cancel with one click</li>
            <li><?php echo icon('check'); ?>Printable tickets with a barcode</li>
          </ul>
          <div class="band-stack">
            <span class="band-violet"><span>Academic · Music · Social · Sport</span></span>
            <span class="band-orange"><span>Free places · Campus Events</span></span>
          </div>
        </aside>
        <section class="auth-form" aria-labelledby="register-title">
          <h1 id="register-title">Create account</h1>
          <p>Create a student account to book campus events.</p>
          <p class="form-message" role="status"><?php echo e($message); ?></p>
          <form method="post" action="register.php" style="margin-top:22px">
            <label for="full_name">Full name</label>
            <input id="full_name" name="full_name" type="text" autocomplete="name" maxlength="100" value="<?php echo e($fullName); ?>" required />
            <label for="email">University email</label>
            <input id="email" name="email" type="email" autocomplete="email" maxlength="150" value="<?php echo e($email); ?>" required />
            <div class="field-row">
              <div>
                <label for="student_id">Student ID</label>
                <input id="student_id" name="student_id" type="text" maxlength="20" value="<?php echo e($studentId); ?>" required />
              </div>
              <div>
                <label for="department">Department <span class="muted">(optional)</span></label>
                <input id="department" name="department" type="text" maxlength="100" value="<?php echo e($department); ?>" />
              </div>
            </div>
            <label for="password">Password</label>
            <div class="password-field">
              <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required />
              <button class="reveal" type="button" aria-label="Show password" aria-pressed="false" hidden><?php echo icon('eye', 'when-hidden') . icon('eye-off', 'when-shown'); ?></button>
            </div>
            <div class="strength" data-strength-for="password" data-strength-label="strength-label" hidden><i></i><i></i><i></i><i></i></div>
            <p class="strength-label" id="strength-label" aria-live="polite"></p>
            <label for="confirm_password">Confirm password</label>
            <input id="confirm_password" name="confirm_password" type="password" minlength="8" autocomplete="new-password" required />
            <button type="submit"><?php echo icon('plus'); ?>Create account</button>
          </form>
          <div class="form-foot"><p>Already have an account? <a href="login.php">Log in</a></p></div>
        </section>
      </div>
    </main>
<?php include 'includes/footer.php'; ?>
