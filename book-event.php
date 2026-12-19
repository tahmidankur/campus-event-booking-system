<?php
include 'includes/db.php';
include 'includes/login-required.php';

// 1. Read the most places one booking may have from the admin_settings table (default 4).
$result = mysqli_query($conn, "SELECT setting_value FROM admin_settings WHERE setting_name = 'max_tickets_per_booking'");
$setting = mysqli_fetch_assoc($result);
$maxTickets = $setting ? (int) $setting['setting_value'] : 4;

$message = '';
$selectedId = (int) ($_GET['event'] ?? 0);   // event chosen on the event details page
$tickets = 1;

// 2. Handle the booking form.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $eventId = (int) $_POST['event_id'];
    $tickets = (int) $_POST['tickets'];
    $selectedId = $eventId;

    // Find the event (only upcoming events can be booked).
    $stmt = mysqli_prepare($conn, "SELECT capacity FROM events WHERE id = ? AND event_date >= CURDATE()");
    mysqli_stmt_bind_param($stmt, 'i', $eventId);
    mysqli_stmt_execute($stmt);
    $event = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    // Count the places already booked for this event.
    $stmt = mysqli_prepare($conn, "SELECT COALESCE(SUM(tickets), 0) AS booked FROM bookings WHERE event_id = ? AND status = 'Confirmed'");
    mysqli_stmt_bind_param($stmt, 'i', $eventId);
    mysqli_stmt_execute($stmt);
    $booked = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['booked'];

    if (!$event) {
        $message = 'Please choose an upcoming event.';
    } elseif ($tickets < 1 || $tickets > $maxTickets) {
        $message = "You can book between 1 and $maxTickets places.";
    } elseif ($tickets > $event['capacity'] - $booked) {
        $message = 'Sorry, there are not enough places left. Places available: ' . ($event['capacity'] - $booked);
    } else {
        // Save the booking for the logged-in user.
        $stmt = mysqli_prepare($conn, "INSERT INTO bookings (user_id, event_id, tickets, created_by) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'iiis', $_SESSION['user_id'], $eventId, $tickets, $_SESSION['user_email']);
        mysqli_stmt_execute($stmt);

        // Go to the confirmation page for the new booking.
        $bookingId = mysqli_insert_id($conn);
        header("Location: booking-confirmation.php?id=$bookingId&new=1");
        exit;
    }
}

// 3. Upcoming events for the drop-down list, with venue and places left.
$sql = "SELECT events.id, events.title, events.event_date, events.event_time, events.capacity, events.category_id,
          categories.name AS category, venues.name AS venue,
          (SELECT COALESCE(SUM(tickets), 0) FROM bookings
           WHERE bookings.event_id = events.id AND status = 'Confirmed') AS booked
        FROM events
        JOIN categories ON events.category_id = categories.id
        JOIN venues ON events.venue_id = venues.id
        WHERE events.event_date >= CURDATE()
        ORDER BY events.event_date, events.event_time";
$events = mysqli_fetch_all(mysqli_query($conn, $sql), MYSQLI_ASSOC);

// The event shown in the summary box: the chosen one, or the first in the list.
$selected = null;
foreach ($events as $event) {
    if ($event['id'] == $selectedId) {
        $selected = $event;
    }
}
if (!$selected && count($events) > 0) {
    $selected = $events[0];
}

$pageTitle = 'Book Event';
include 'includes/header.php';
?>
    <main id="main">
      <div class="page-head">
        <h1>Book a place</h1>
        <p class="lede">Reserve up to <?php echo $maxTickets; ?> places for yourself and friends. It's free, and you can cancel any time from My bookings.</p>
      </div>

      <?php if (count($events) == 0): ?>
        <section class="empty"><?php echo icon('calendar'); ?><h2>No upcoming events</h2><p>There is nothing to book right now. Check back soon.</p><a class="button" href="events.php">Browse events</a></section>
      <?php else: ?>
        <div class="book-layout">
          <section class="form-panel">
            <p>Booking as <strong><?php echo e($_SESSION['user_name']); ?></strong> · <?php echo e($_SESSION['user_email']); ?></p>
            <form id="book-form" method="post" action="book-event.php">
              <label for="event_id">Event</label>
              <select id="event_id" name="event_id" required>
                <?php foreach ($events as $event): ?>
                  <?php $left = $event['capacity'] - $event['booked']; ?>
                  <option value="<?php echo $event['id']; ?>" <?php if ($selected && $event['id'] == $selected['id']) echo 'selected'; ?> <?php if ($left <= 0) echo 'disabled'; ?>
                    data-title="<?php echo e($event['title']); ?>"
                    data-date="<?php echo date('D j M Y, g:i A', strtotime($event['event_date'] . ' ' . $event['event_time'])); ?>"
                    data-venue="<?php echo e($event['venue']); ?>"
                    data-left="<?php echo e(placesLabel($left, $event['capacity'])); ?>"
                    data-left-number="<?php echo max(0, $left); ?>"
                    data-ink="<?php echo categoryInk($event['category'], $event['category_id']); ?>">
                    <?php echo e($event['title']); ?> — <?php echo date('j M Y', strtotime($event['event_date'])); ?><?php if ($left <= 0) echo ' (fully booked)'; ?>
                  </option>
                <?php endforeach; ?>
              </select>

              <label for="tickets">Number of places</label>
              <div class="stepper">
                <button type="button" data-step="-1" aria-label="One place fewer" hidden><?php echo icon('minus'); ?></button>
                <input id="tickets" name="tickets" type="number" min="1" max="<?php echo $maxTickets; ?>" data-limit="<?php echo $maxTickets; ?>" value="<?php echo max(1, $tickets); ?>" inputmode="numeric" required />
                <button type="button" data-step="1" aria-label="One place more" hidden><?php echo icon('plus'); ?></button>
              </div>
              <p class="field-hint" style="margin-top:0">Up to <?php echo $maxTickets; ?> places per booking.</p>

              <button type="submit"><?php echo icon('ticket'); ?>Confirm booking</button>
              <p class="form-message" role="status"><?php echo e($message); ?></p>
            </form>
          </section>

          <!-- Live summary of the booking (updated by assets/app.js when the choice changes) -->
          <?php if ($selected): ?>
            <aside id="summary" class="summary band-<?php echo categoryInk($selected['category'], $selected['category_id']); ?>" aria-live="polite">
              <h2 id="sum-title"><?php echo e($selected['title']); ?></h2>
              <dl>
                <div><dt>When</dt><dd id="sum-date"><?php echo date('D j M Y, g:i A', strtotime($selected['event_date'] . ' ' . $selected['event_time'])); ?></dd></div>
                <div><dt>Where</dt><dd id="sum-venue"><?php echo e($selected['venue']); ?></dd></div>
                <div><dt>Availability</dt><dd id="sum-left"><?php echo placesLabel($selected['capacity'] - $selected['booked'], $selected['capacity']); ?></dd></div>
                <div><dt>Your places</dt><dd id="sum-places"><?php echo max(1, $tickets); ?></dd></div>
                <div><dt>Price</dt><dd>Free</dd></div>
              </dl>
            </aside>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </main>
<?php include 'includes/footer.php'; ?>
