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

// 4. A few numbers about the user's bookings and reviews.
$stmt = mysqli_prepare($conn, "SELECT
            (SELECT COUNT(*) FROM bookings JOIN events ON bookings.event_id = events.id
             WHERE bookings.user_id = ? AND bookings.status = 'Confirmed' AND events.event_date >= CURDATE()) AS upcoming,
            (SELECT COUNT(*) FROM bookings JOIN events ON bookings.event_id = events.id
             WHERE bookings.user_id = ? AND bookings.status = 'Confirmed' AND events.event_date < CURDATE()) AS past,
            (SELECT COALESCE(SUM(tickets), 0) FROM bookings WHERE user_id = ? AND status = 'Confirmed') AS places,
            (SELECT COUNT(*) FROM event_reviews WHERE user_id = ?) AS reviews");
mysqli_stmt_bind_param($stmt, 'iiii', $userId, $userId, $userId, $userId);
mysqli_stmt_execute($stmt);
$stats = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$pageTitle = 'My Profile';
include 'includes/header.php';
?>
    <main id="main">
      <div class="profile-head">
        <span class="avatar" aria-hidden="true"><?php echo e(initials($user['full_name'])); ?></span>
        <div>
          <h1><?php echo e($user['full_name']); ?></h1>
          <p><?php echo ucfirst($user['role']); ?> · <?php echo e($user['department'] ?: 'No department'); ?> · Member since <?php echo date('F Y', strtotime($user['created_at'])); ?></p>
        </div>
      </div>

      <dl class="figures">
        <div><dt>Upcoming</dt><dd><?php echo $stats['upcoming']; ?><small>events booked</small></dd></div>
        <div><dt>Places</dt><dd><?php echo $stats['places']; ?><small>booked in total</small></dd></div>
        <div><dt>Past</dt><dd><?php echo $stats['past']; ?><small>past events booked</small></dd></div>
        <div><dt>Reviews</dt><dd><?php echo $stats['reviews']; ?><small>written</small></dd></div>
      </dl>

      <div class="two-col">
        <section class="form-panel" aria-labelledby="details-heading">
          <h2 id="details-heading">Your details</h2>
          <form method="post" action="profile.php">
            <label for="full_name">Full name</label>
            <input id="full_name" name="full_name" type="text" maxlength="100" autocomplete="name" value="<?php echo e($user['full_name']); ?>" required />
            <label for="email">University email</label>
            <input id="email" name="email" type="email" maxlength="150" autocomplete="email" value="<?php echo e($user['email']); ?>" required />
            <div class="field-row">
              <div>
                <label for="student_id">Student ID</label>
                <input id="student_id" name="student_id" type="text" maxlength="20" value="<?php echo e($user['student_id'] ?? ''); ?>" />
              </div>
              <div>
                <label for="department">Department</label>
                <input id="department" name="department" type="text" maxlength="100" value="<?php echo e($user['department'] ?? ''); ?>" />
              </div>
            </div>
            <button type="submit"><?php echo icon('check'); ?>Save changes</button>
            <p class="form-message" role="status"><?php echo e($message); ?></p>
          </form>
          <div class="form-foot"><a href="reset-password.php">Change your password</a><a href="my-bookings.php">My bookings</a></div>
        </section>

        <!-- Recent logins from the login_history table -->
        <section aria-labelledby="logins-heading">
          <div class="section-head"><h2 id="logins-heading">Recent logins</h2></div>
          <div class="table-wrap">
            <table>
              <thead><tr><th>Date and time</th><th>IP address</th></tr></thead>
              <tbody>
                <?php while ($login = mysqli_fetch_assoc($logins)): ?>
                  <tr>
                    <td class="nowrap"><?php echo date('j M Y, g:i A', strtotime($login['created_at'])); ?></td>
                    <td><?php echo e($login['ip_address']); ?></td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
          <p class="muted small" style="margin-top:12px">Don't recognise a login? Change your password straight away.</p>
        </section>
      </div>
    </main>
<?php include 'includes/footer.php'; ?>
