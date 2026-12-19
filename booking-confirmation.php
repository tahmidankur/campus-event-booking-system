<?php
include 'includes/db.php';
include 'includes/login-required.php';

// 1. Which booking to show, e.g. booking-confirmation.php?id=3
$bookingId = (int) ($_GET['id'] ?? 0);
$isNew = isset($_GET['new']);   // true straight after booking

// 2. Load the booking, but only if it belongs to the logged-in user.
$sql = "SELECT bookings.*, events.title, events.event_date, events.event_time, events.category_id,
          categories.name AS category, venues.name AS venue
        FROM bookings
        JOIN events ON bookings.event_id = events.id
        JOIN categories ON events.category_id = categories.id
        JOIN venues ON events.venue_id = venues.id
        WHERE bookings.id = ? AND bookings.user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'ii', $bookingId, $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$booking = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$pageTitle = 'Your ticket';
include 'includes/header.php';
?>
    <main id="main" class="centered-page" style="max-width: calc(980px + var(--gutter) * 2)">
      <?php if ($booking): ?>
        <div class="confirm-hero">
          <?php if ($isNew): ?>
            <span class="tick" aria-hidden="true"><?php echo icon('check'); ?></span>
            <h1>You're in</h1>
            <p class="lede">Your places are booked. Show this ticket (on your phone or printed) at the door.</p>
          <?php else: ?>
            <h1>Your ticket</h1>
            <p class="lede">Booking details for <?php echo e($booking['title']); ?>.</p>
          <?php endif; ?>
        </div>

        <?php include 'includes/ticket.php'; ?>

        <div class="actions no-" style="margin-top:32px">
          <a class="button" href="my-bookings.php"><?php echo icon('ticket'); ?>All my bookings</a>
          <button class="ghost" type="button" data-print-page hidden><?php echo icon('print'); ?>Print ticket</button>
          <a class="button ghost" href="event-ics.php?id=<?php echo $booking['event_id']; ?>"><?php echo icon('download'); ?>Add to calendar</a>
          <a class="text-link" href="events.php">Browse more events <?php echo icon('arrow'); ?></a>
        </div>
      <?php else: ?>
        <section class="empty">
          <?php echo icon('ticket'); ?>
          <h1>No booking selected</h1>
          <p>Book an event or open My bookings to see your reservations.</p>
          <div class="actions" style="justify-content:center"><a class="button" href="my-bookings.php">My bookings</a><a class="button ghost" href="events.php">Browse events</a></div>
        </section>
      <?php endif; ?>
    </main>
<?php include 'includes/footer.php'; ?>
