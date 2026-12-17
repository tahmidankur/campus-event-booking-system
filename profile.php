<?php
// profile.php - View and edit your own details and see your recent logins.
// Only logged-in users can open it.

// Start the session and connect to the database ($conn).
include 'includes/db.php';
// Send visitors who are not logged in to the login page.
include 'includes/login-required.php';

$message = '';
// The id comes from the session, so users can only edit themselves.
$userId = $_SESSION['user_id'];

// 1. Save changes when the profile form is submitted.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Read the form values and remove extra spaces.
    $fullName = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $studentId = trim($_POST['student_id']);
    $department = trim($_POST['department']);

    // Make sure no other account already uses the new email.
    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? AND id != ?");
    // 'si' = email (string), user id (integer).
    mysqli_stmt_bind_param($stmt, 'si', $email, $userId);
    mysqli_stmt_execute($stmt);
    $emailTaken = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    // Validate before saving.
    if ($fullName == '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter your name and a valid email address.';
    } elseif ($emailTaken) {
        $message = 'That email is already used by another account.';
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE users SET full_name = ?, email = ?, student_id = ?, department = ? WHERE id = ?");
        // 'ssssi' = four strings and the user id.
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
// The row used to fill in the form below.
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// 3. Load the user's last 5 logins from the login_history table.
$stmt = mysqli_prepare($conn, "SELECT * FROM login_history WHERE user_id = ? ORDER BY created_at DESC, id DESC LIMIT 5");
mysqli_stmt_bind_param($stmt, 'i', $userId);
mysqli_stmt_execute($stmt);
// Newest logins first.
$logins = mysqli_stmt_get_result($stmt);

// Page title for the browser tab, then print the shared <head> and menu.
$pageTitle = 'My Profile';
include 'includes/header.php';
?>
    <main id="main" class="centered-page">
      <h1>User Profile</h1>
      <p>View and update your student information.</p>
      <section class="panel form-panel" aria-label="User Profile form">
        <!-- Read-only information: role and joining date -->
        <p>Account type: <strong><?php echo ucfirst($user['role']); ?></strong> · Member since <?php echo date('j M Y', strtotime($user['created_at'])); ?></p>
        <!-- Editable details, filled in with the current values -->
        <form method="post" action="profile.php">
          <label for="full_name">Full name</label>
          <input id="full_name" name="full_name" type="text" maxlength="100" value="<?php echo htmlspecialchars($user['full_name']); ?>" required />
          <label for="email">University email</label>
          <input id="email" name="email" type="email" maxlength="150" value="<?php echo htmlspecialchars($user['email']); ?>" required />
          <!-- Optional fields: ?? '' avoids an error when the database value is empty (NULL) -->
          <label for="student_id">Student ID</label>
          <input id="student_id" name="student_id" type="text" maxlength="20" value="<?php echo htmlspecialchars($user['student_id'] ?? ''); ?>" />
          <label for="department">Department</label>
          <input id="department" name="department" type="text" maxlength="100" value="<?php echo htmlspecialchars($user['department'] ?? ''); ?>" />
          <button type="submit">Save changes</button>
          <!-- "Profile saved" or an error message -->
          <p class="form-message" role="status"><?php echo htmlspecialchars($message); ?></p>
        </form>
        <!-- Passwords are changed on their own page -->
        <a href="reset-password.php">Change your password</a>
      </section>

      <!-- Recent logins from the login_history table -->
      <section class="panel">
        <h2>Recent logins</h2>
        <!-- The wrapper lets the table scroll sideways on small screens -->
        <div class="table-wrap">
          <table>
            <thead><tr><th>Date and time</th><th>IP address</th></tr></thead>
            <tbody>
              <!-- One table row per login -->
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
