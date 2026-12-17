<?php
// booking-confirmation.php - Summary of one booking.
// Opened after booking; users can only see their own bookings.

// Start the session and connect to the database ($conn).
include 'includes/db.php';
// Send visitors who are not logged in to the login page.
include 'includes/login-required.php';

// 1. Which booking to show, e.g. booking-confirmation.php?id=3
$bookingId = (int) ($_GET['id'] ?? 0);

// 2. Load the booking, but only if it belongs to the logged-in user.
$sql = "SELECT bookings.*, events.title, events.event_date, events.event_time, venues.name AS venue
        FROM bookings
        JOIN events ON bookings.event_id = events.id
        JOIN venues ON events.venue_id = venues.id
        WHERE bookings.id = ? AND bookings.user_id = ?";
// Prepared statement keeps the values separate from the SQL.
$stmt = mysqli_prepare($conn, $sql);
// 'ii' = booking id and user id are both integers.
mysqli_stmt_bind_param($stmt, 'ii', $bookingId, $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
// null if the booking does not exist or belongs to someone else.
$booking = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Page title for the browser tab, then print the shared <head> and menu.
$pageTitle = 'Booking Confirmation';
include 'includes/header.php';
?>
    <main id="main" class="centered-page">
      <h1>Booking Confirmation</h1>
      <p>Your booking summary.</p>
      <section class="panel">
        <!-- Booking found: show its details -->
        <?php if ($booking): ?>
          <h2><?php echo htmlspecialchars($booking['title']); ?></h2>
          <!-- CB- plus the booking id is used as the reference number -->
          <p>Reference: CB-<?php echo $booking['id']; ?></p>
          <p>Attendee: <?php echo htmlspecialchars($_SESSION['user_name']); ?> · Places: <?php echo $booking['tickets']; ?></p>
          <!-- Event date and start time in an easy-to-read format -->
          <p><?php echo date('l j F Y', strtotime($booking['event_date'])); ?> at <?php echo date('g:i A', strtotime($booking['event_time'])); ?></p>
          <p>Venue: <?php echo htmlspecialchars($booking['venue']); ?></p>
          <p><span class="status"><?php echo $booking['status']; ?></span></p>
        <!-- No booking to show -->
        <?php else: ?>
          <h2>No booking selected</h2>
          <p>Book an event or open My Bookings to see your reservations.</p>
        <?php endif; ?>
      </section>
      <!-- Where to go next -->
      <div class="actions"><a class="button" href="my-bookings.php">View my bookings</a><a href="events.php">Browse more events</a></div>
    </main>
<?php include 'includes/footer.php'; ?>
