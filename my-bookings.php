<?php
include 'includes/db.php';
include 'includes/login-required.php';

$message = '';

// 1. Cancel a booking when the Cancel button is pressed.
// "AND user_id = ?" makes sure users can only cancel their own bookings.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $bookingId = (int) $_POST['booking_id'];
    $stmt = mysqli_prepare($conn, "UPDATE bookings SET status = 'Cancelled' WHERE id = ? AND user_id = ? AND status = 'Confirmed'");
    mysqli_stmt_bind_param($stmt, 'ii', $bookingId, $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) == 1) {
        $message = 'Booking CB-' . $bookingId . ' has been cancelled and the places released.';
    } else {
        $message = 'That booking could not be cancelled.';
    }
}

// 2. Which tab to show: upcoming (default), past, cancelled or all.
$tab = $_GET['show'] ?? 'upcoming';
if (!in_array($tab, ['upcoming', 'past', 'cancelled', 'all'])) {
    $tab = 'upcoming';
}

// 3. Load all bookings of the logged-in user, soonest event first.
$sql = "SELECT bookings.*, events.title, events.event_date, events.event_time, events.category_id,
          categories.name AS category, venues.name AS venue
        FROM bookings
        JOIN events ON bookings.event_id = events.id
        JOIN categories ON events.category_id = categories.id
        JOIN venues ON events.venue_id = venues.id
        WHERE bookings.user_id = ?
        ORDER BY events.event_date, events.event_time, bookings.id DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$all = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

// 4. Sort the bookings into the tabs.
$today = date('Y-m-d');
$groups = ['upcoming' => [], 'past' => [], 'cancelled' => [], 'all' => $all];
foreach ($all as $booking) {
    if ($booking['status'] == 'Cancelled') {
        $groups['cancelled'][] = $booking;
    } elseif ($booking['event_date'] < $today) {
        $groups['past'][] = $booking;
    } else {
        $groups['upcoming'][] = $booking;
    }
}
$groups['past'] = array_reverse($groups['past']);   // most recent past event first
$shown = $groups[$tab];
$placesUpcoming = array_sum(array_column($groups['upcoming'], 'tickets'));

$tabNames = ['upcoming' => 'Upcoming', 'past' => 'Past', 'cancelled' => 'Cancelled', 'all' => 'All'];

$pageTitle = 'My Bookings';
include 'includes/header.php';
?>
    <main id="main">
      <div class="page-head">
        <h1>My bookings</h1>
        <p class="lede"><?php if (count($groups['upcoming']) > 0): ?>You have <?php echo $placesUpcoming; ?> <?php echo $placesUpcoming == 1 ? 'place' : 'places'; ?> booked across <?php echo count($groups['upcoming']); ?> upcoming <?php echo count($groups['upcoming']) == 1 ? 'event' : 'events'; ?>.<?php else: ?>No upcoming bookings yet. Find something to go to this week.<?php endif; ?></p>
      </div>

      <?php if ($message != ''): ?>
        <p class="form-message page-message" role="status"><?php echo e($message); ?></p>
      <?php endif; ?>

      <nav class="tabs chips" aria-label="Filter bookings">
        <?php foreach ($tabNames as $key => $name): ?>
          <a class="chip" href="my-bookings.php?show=<?php echo $key; ?>" <?php if ($tab == $key) echo 'aria-current="page"'; ?>><?php echo $name; ?> <span class="count"><?php echo count($groups[$key]); ?></span></a>
        <?php endforeach; ?>
      </nav>

      <?php if (count($shown) == 0): ?>
        <section class="empty">
          <?php echo icon('ticket'); ?>
          <h2>No <?php echo strtolower($tabNames[$tab]); ?> bookings</h2>
          <p><?php echo $tab == 'upcoming' ? 'Choose an event to make your first reservation.' : 'Nothing to show here yet.'; ?></p>
          <a class="button" href="events.php">Find an event</a>
        </section>
      <?php else: ?>
        <div class="ticket-list">
          <?php $showCancel = true; ?>
          <?php foreach ($shown as $booking): ?>
            <?php include 'includes/ticket.php'; ?>
          <?php endforeach; ?>
        </div>
        <p style="margin-top:32px"><a class="button ghost" href="events.php"><?php echo icon('search'); ?>Find another event</a></p>
      <?php endif; ?>
    </main>
<?php include 'includes/footer.php'; ?>
