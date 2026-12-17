<?php
// my-bookings.php - The user's bookings, with a Cancel button.
// Only logged-in users can open it.

// Start the session and connect to the database ($conn).
include 'includes/db.php';
// Send visitors who are not logged in to the login page.
include 'includes/login-required.php';

// Result of a cancel request, shown at the top of the page.
$message = '';

// 1. Cancel a booking when the Cancel button is pressed.
// "AND user_id = ?" makes sure users can only cancel their own bookings.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // The id comes from the hidden field in the Cancel form.
    $bookingId = (int) $_POST['booking_id'];
    $stmt = mysqli_prepare($conn, "UPDATE bookings SET status = 'Cancelled' WHERE id = ? AND user_id = ?");
    // The status is changed, not deleted, so the history is kept.
    mysqli_stmt_bind_param($stmt, 'ii', $bookingId, $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);

    // Exactly one changed row means the cancel worked.
    if (mysqli_stmt_affected_rows($stmt) == 1) {
        $message = 'Booking CB-' . $bookingId . ' has been cancelled.';
    } else {
        $message = 'That booking could not be cancelled.';
    }
}

// 2. Load all bookings of the logged-in user, newest first.
$sql = "SELECT bookings.*, events.title, events.event_date, events.event_time, venues.name AS venue
        FROM bookings
        JOIN events ON bookings.event_id = events.id
        JOIN venues ON events.venue_id = venues.id
        WHERE bookings.user_id = ?
        ORDER BY bookings.created_at DESC, bookings.id DESC";
// Run the query for this user only.
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$bookings = mysqli_stmt_get_result($stmt);

// Page title for the browser tab, then print the shared <head> and menu.
$pageTitle = 'My Bookings';
include 'includes/header.php';
?>
    <main id="main">
      <h1>My Bookings</h1>
      <p>View or cancel your event bookings.</p>
      <!-- Confirmation or error after pressing Cancel -->
      <?php if ($message != ''): ?>
        <p class="form-message" role="status"><?php echo htmlspecialchars($message); ?></p>
      <?php endif; ?>

      <div id="my-bookings">
        <!-- Shown when the user has never booked anything -->
        <?php if (mysqli_num_rows($bookings) == 0): ?>
          <section class="panel"><h2>No bookings yet</h2><p>Choose an event to make your first reservation.</p></section>
        <?php endif; ?>

        <!-- One card for each booking -->
        <?php while ($booking = mysqli_fetch_assoc($bookings)): ?>
          <article class="panel">
            <h2><?php echo htmlspecialchars($booking['title']); ?></h2>
            <p>Reference: CB-<?php echo $booking['id']; ?> · Places: <?php echo $booking['tickets']; ?></p>
            <p><?php echo date('j M Y', strtotime($booking['event_date'])); ?> at <?php echo date('g:i A', strtotime($booking['event_time'])); ?> · <?php echo htmlspecialchars($booking['venue']); ?></p>
            <!-- Only confirmed bookings can be cancelled -->
            <?php if ($booking['status'] == 'Confirmed'): ?>
              <p><span class="status">Confirmed</span></p>
              <!-- data-confirm makes app.js ask "Are you sure?" before sending -->
              <form method="post" action="my-bookings.php" data-confirm="Cancel this booking?">
                <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>" />
                <button type="submit">Cancel booking</button>
              </form>
            <!-- Cancelled bookings only show their status -->
            <?php else: ?>
              <p><span class="status pending">Cancelled</span></p>
            <?php endif; ?>
          </article>
        <?php endwhile; ?>
      </div>
      <!-- Link to book something else -->
      <a class="button" href="events.php">Find an event</a>
    </main>
<?php include 'includes/footer.php'; ?>
