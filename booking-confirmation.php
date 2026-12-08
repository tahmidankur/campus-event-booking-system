<?php
include 'includes/db.php';
include 'includes/login-required.php';

// 1. Which booking to show, e.g. booking-confirmation.php?id=3
$bookingId = (int) ($_GET['id'] ?? 0);

// 2. Load the booking, but only if it belongs to the logged-in user.
$sql = "SELECT bookings.*, events.title, events.event_date, events.event_time, venues.name AS venue
        FROM bookings
        JOIN events ON bookings.event_id = events.id
        JOIN venues ON events.venue_id = venues.id
        WHERE bookings.id = ? AND bookings.user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'ii', $bookingId, $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$booking = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$pageTitle = 'Booking Confirmation';
include 'includes/header.php';
?>
    <main id="main" class="centered-page">
      <h1>Booking Confirmation</h1>
      <p>Your booking summary.</p>
      <section class="panel">
        <?php if ($booking): ?>
          <h2><?php echo htmlspecialchars($booking['title']); ?></h2>
          <p>Reference: CB-<?php echo $booking['id']; ?></p>
          <p>Attendee: <?php echo htmlspecialchars($_SESSION['user_name']); ?> · Places: <?php echo $booking['tickets']; ?></p>
          <p><?php echo date('l j F Y', strtotime($booking['event_date'])); ?> at <?php echo date('g:i A', strtotime($booking['event_time'])); ?></p>
          <p>Venue: <?php echo htmlspecialchars($booking['venue']); ?></p>
          <p><span class="status"><?php echo $booking['status']; ?></span></p>
        <?php else: ?>
          <h2>No booking selected</h2>
          <p>Book an event or open My Bookings to see your reservations.</p>
        <?php endif; ?>
      </section>
      <div class="actions"><a class="button" href="my-bookings.php">View my bookings</a><a href="events.php">Browse more events</a></div>
    </main>
<?php include 'includes/footer.php'; ?>
