<?php
include 'includes/db.php';
include 'includes/login-required.php';

$message = '';
$userId = $_SESSION['user_id'];

// 1. Save changes when the profile form is submitted.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullName = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $studentId = trim($_POST['student_id']);
    $department = trim($_POST['department']);

    // Make sure no other account already uses the new email.
    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? AND id != ?");
    mysqli_stmt_bind_param($stmt, 'si', $email, $userId);
    mysqli_stmt_execute($stmt);
    $emailTaken = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($fullName == '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter your name and a valid email address.';
    } elseif ($emailTaken) {
        $message = 'That email is already used by another account.';
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE users SET full_name = ?, email = ?, student_id = ?, department = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'ssssi', $fullName, $email, $studentId, $department, $userId);
        mysqli_stmt_execute($stmt);

        // Keep the session up to date so the menu shows the new name.
        $_SESSION['user_name'] = $fullName;
        $_SESSION['user_email'] = $email;
        $message = 'Profile saved.';
    }
}

// 2. Load the user's details from the users table.
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $userId);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// 3. Load the user's last 5 logins from the login_history table.
$stmt = mysqli_prepare($conn, "SELECT * FROM login_history WHERE user_id = ? ORDER BY created_at DESC, id DESC LIMIT 5");
mysqli_stmt_bind_param($stmt, 'i', $userId);
mysqli_stmt_execute($stmt);
$logins = mysqli_stmt_get_result($stmt);

$pageTitle = 'My Profile';
include 'includes/header.php';
?>
    <main id="main" class="centered-page">
      <h1>User Profile</h1>
      <p>View and update your student information.</p>
      <section class="panel form-panel" aria-label="User Profile form">
        <p>Account type: <strong><?php echo ucfirst($user['role']); ?></strong> · Member since <?php echo date('j M Y', strtotime($user['created_at'])); ?></p>
        <form method="post" action="profile.php">
          <label for="full_name">Full name</label>
          <input id="full_name" name="full_name" type="text" maxlength="100" value="<?php echo htmlspecialchars($user['full_name']); ?>" required />
          <label for="email">University email</label>
          <input id="email" name="email" type="email" maxlength="150" value="<?php echo htmlspecialchars($user['email']); ?>" required />
          <label for="student_id">Student ID</label>
          <input id="student_id" name="student_id" type="text" maxlength="20" value="<?php echo htmlspecialchars($user['student_id'] ?? ''); ?>" />
          <label for="department">Department</label>
          <input id="department" name="department" type="text" maxlength="100" value="<?php echo htmlspecialchars($user['department'] ?? ''); ?>" />
          <button type="submit">Save changes</button>
          <p class="form-message" role="status"><?php echo htmlspecialchars($message); ?></p>
        </form>
        <a href="reset-password.php">Change your password</a>
      </section>

      <!-- Recent logins from the login_history table -->
      <section class="panel">
        <h2>Recent logins</h2>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Date and time</th><th>IP address</th></tr></thead>
            <tbody>
              <?php while ($login = mysqli_fetch_assoc($logins)): ?>
                <tr>
                  <td><?php echo date('j M Y, g:i A', strtotime($login['created_at'])); ?></td>
                  <td><?php echo htmlspecialchars($login['ip_address']); ?></td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </section>
    </main>
<?php include 'includes/footer.php'; ?>
