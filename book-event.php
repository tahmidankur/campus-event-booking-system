<?php
require_once 'includes/bootstrap.php';
$title = 'Book Event';
$pdo = db();
$user = require_login();

$eventId = (int) ($_GET['id'] ?? $_POST['event_id'] ?? 0);
$st = $pdo->prepare("SELECT e.*, v.name AS venue, e.starts_at > NOW() AS upcoming
                     FROM events e JOIN venues v ON v.id = e.venue_id WHERE e.id = ?");
$st->execute([$eventId]);
$ev = $st->fetch();
if (!$ev) {
    http_response_code(404);
    exit('Event not found.');
}

$error = '';
if ($user['role'] !== 'student') {
    $error = 'Only student accounts can book seats.';
} elseif (is_post()) {
    csrf_check();
    $seatId = (int) ($_POST['seat_id'] ?? 0);
    if ($seatId <= 0) {
        $error = 'Please choose a seat first.';
    } else {
        $result = book_seat($pdo, $user['id'], $eventId, $seatId);   // PHP makes the final decision
        if ($result['ok']) {
            flash('success', 'Your seat is booked.');
            redirect('booking-confirmation.php?ref=' . urlencode($result['reference']));
        }
        $error = $result['error'];
    }
}

$st = $pdo->prepare('SELECT id, seat_number, current_booking_id IS NOT NULL AS taken FROM event_seats WHERE event_id = ? ORDER BY seat_number');
$st->execute([$eventId]);
$seats = $st->fetchAll();

$narrow = true;
require 'includes/header.php';
?>
<h1>Book a seat</h1>
<p><?= e($ev['title']) ?> · <?= e(format_when($ev['starts_at'])) ?> · <?= e($ev['venue']) ?></p>

<?php if ($error): ?><p class="notice error" role="alert"><?= e($error) ?> You can refresh availability or pick another seat.</p><?php endif; ?>

<?php if ($ev['status'] !== 'open' || !$ev['upcoming']): ?>
  <section class="panel"><p>This event is not open for booking.</p><a href="events.php">Back to events</a></section>
<?php else: ?>
<section class="panel form-panel">
  <form method="post" action="book-event.php" id="seat-form" data-event="<?= (int) $eventId ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="event_id" value="<?= (int) $eventId ?>" />
    <fieldset class="seat-picker">
      <legend>Choose your seat (stage at the front)</legend>
      <div class="seat-grid" id="seat-grid">
        <?php foreach ($seats as $s): ?>
          <label class="seat<?= $s['taken'] ? ' taken' : '' ?>">
            <input type="radio" name="seat_id" value="<?= (int) $s['id'] ?>" <?= $s['taken'] ? 'disabled' : '' ?> required />
            <span><?= (int) $s['seat_number'] ?></span>
            <small><?= $s['taken'] ? 'Taken' : 'Free' ?></small>
          </label>
        <?php endforeach; ?>
      </div>
    </fieldset>
    <p class="seat-legend">Free seats have a white box, taken seats are shaded and labelled “Taken”.</p>
    <div class="actions">
      <button type="submit">Confirm booking</button>
      <button type="button" id="refresh-seats" class="secondary">Refresh availability</button>
    </div>
    <p class="form-message" id="seat-status" role="status"></p>
  </form>
</section>
<?php endif; ?>
<a href="event-details.php?id=<?= (int) $eventId ?>">Back to event</a>
<?php require 'includes/footer.php'; ?>
