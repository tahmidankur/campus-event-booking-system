<?php
// admin.php - Administrator dashboard.
// Only administrators can open it. The figures shown are still sample data.

// Start the session and connect to the database ($conn).
include 'includes/db.php';
include 'includes/admin-only.php';   // administrators only

// Part 3 (Shikhar): replace the sample numbers with COUNT(*) queries, and the sample
// rows with the latest bookings (JOIN users and events). Recent logins: login_history table.
// Page title for the browser tab, then print the shared <head> and menu.
$pageTitle = 'Admin Dashboard';
include 'includes/header.php';
?>
    <!-- Links between the three administrator pages -->
    <main id="main"><nav class="section-nav" aria-label="Administrator navigation"><a href="admin.php" aria-current="page">Overview</a><a href="manage-events.php">Manage events</a><a href="create-event.php">Create event</a></nav>
      <h1>Admin Dashboard</h1>
      <p>Overview of campus events and bookings. These are sample records.</p>
      <!-- Shortcut buttons -->
      <p class="actions"><a class="button" href="manage-events.php">Manage events</a><a href="create-event.php">Create event</a></p>
      <!-- Admin summary cards: sample numbers for the design -->
      <div class="stats">
        <section class="panel"><h2>Events</h2><p>6</p></section>
        <section class="panel"><h2>Bookings</h2><p>248</p></section>
        <section class="panel"><h2>Students</h2><p>186</p></section>
      </div>
      <section class="panel">
        <h2>Recent bookings</h2>
        <!-- Recent bookings table: sample rows, replace with database records later -->
        <div class="table-wrap">
          <table>
            <!-- Column headings -->
            <thead>
              <tr><th>Booking ID</th><th>Student</th><th>Event</th><th>Status</th></tr>
            </thead>
            <!-- One row per booking -->
            <tbody>
              <tr><td>CB-1024</td><td>Alex Morgan</td><td>Campus Innovation Summit</td><td><span class="status">Confirmed</span></td></tr>
              <tr><td>CB-1023</td><td>Jordan Lee</td><td>Live Music Session</td><td><span class="status">Confirmed</span></td></tr>
              <tr><td>CB-1022</td><td>Sam Rivera</td><td>Campus Social</td><td><span class="status pending">Pending</span></td></tr>
            </tbody>
          </table>
        </div>
      </section>
    </main>
<?php include 'includes/footer.php'; ?>
