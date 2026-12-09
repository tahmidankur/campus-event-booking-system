<?php
include 'includes/db.php';
include 'includes/admin-only.php';   // administrators only

// 1. Numbers for the three summary cards.
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM events");
$eventCount = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings WHERE status = 'Confirmed'");
$bookingCount = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role = 'student'");
$studentCount = mysqli_fetch_assoc($result)['total'];

// 2. The latest 10 bookings, with the student's name and the event title.
$sql = "SELECT bookings.*, users.full_name, events.title
        FROM bookings
        JOIN users ON bookings.user_id = users.id
        JOIN events ON bookings.event_id = events.id
        ORDER BY bookings.created_at DESC, bookings.id DESC
        LIMIT 10";
$bookings = mysqli_query($conn, $sql);

// 3. The latest 10 logins, with the user's name and email.
$sql = "SELECT login_history.*, users.full_name, users.email
        FROM login_history
        JOIN users ON login_history.user_id = users.id
        ORDER BY login_history.created_at DESC, login_history.id DESC
        LIMIT 10";
$logins = mysqli_query($conn, $sql);

$pageTitle = 'Admin Dashboard';
include 'includes/header.php';
?>
    <main id="main">
      <?php include 'includes/admin-nav.php'; ?>
      <h1>Admin Dashboard</h1>
      <p>Overview of campus events, bookings and recent logins.</p>
      <p class="actions"><a class="button" href="manage-events.php">Manage events</a><a href="create-event.php">Create event</a></p>

      <!-- Summary cards with live counts from the database -->
      <div class="stats">
        <section class="panel"><h2>Events</h2><p><?php echo $eventCount; ?></p></section>
        <section class="panel"><h2>Bookings</h2><p><?php echo $bookingCount; ?></p></section>
        <section class="panel"><h2>Students</h2><p><?php echo $studentCount; ?></p></section>
      </div>

      <!-- Latest bookings from the bookings table -->
      <section class="panel">
        <h2>Recent bookings</h2>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>Booking ID</th><th>Student</th><th>Event</th><th>Places</th><th>Status</th><th>Date booked</th></tr>
            </thead>
            <tbody>
              <?php while ($booking = mysqli_fetch_assoc($bookings)): ?>
                <tr>
                  <td>CB-<?php echo $booking['id']; ?></td>
                  <td><?php echo htmlspecialchars($booking['full_name']); ?></td>
                  <td><?php echo htmlspecialchars($booking['title']); ?></td>
                  <td><?php echo $booking['tickets']; ?></td>
                  <td>
                    <?php if ($booking['status'] == 'Confirmed'): ?>
                      <span class="status">Confirmed</span>
                    <?php else: ?>
                      <span class="status pending">Cancelled</span>
                    <?php endif; ?>
                  </td>
                  <td><?php echo date('j M Y', strtotime($booking['created_at'])); ?></td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </section>

      <!-- Latest logins from the login_history table -->
      <section class="panel">
        <h2>Recent logins</h2>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>Name</th><th>Email</th><th>Date and time</th><th>IP address</th></tr>
            </thead>
            <tbody>
              <?php while ($login = mysqli_fetch_assoc($logins)): ?>
                <tr>
                  <td><?php echo htmlspecialchars($login['full_name']); ?></td>
                  <td><?php echo htmlspecialchars($login['email']); ?></td>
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
