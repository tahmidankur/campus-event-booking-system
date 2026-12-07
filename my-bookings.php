<?php
require_once 'includes/bootstrap.php';
$title = 'My Bookings';
$pdo = db();
$user = require_login();

if (is_post()) {
    csrf_check();
    $result = cancel_booking($pdo, $user['id'], (int) post('booking_id'));
    $result['ok'] ? flash('success', 'Booking cancelled. Your seat is free again.') : flash('error', $result['error']);
    redirect('my-bookings.php');
}

$st = $pdo->prepare("SELECT b.id, b.reference, b.status, e.title, e.starts_at, e.starts_at > NOW() AS upcoming,
                            v.name AS venue, s.seat_number
                     FROM bookings b
                     JOIN events e ON e.id = b.event_id
                     JOIN venues v ON v.id = e.venue_id
                     JOIN event_seats s ON s.id = b.seat_id
                     WHERE b.user_id = ?
                     ORDER BY e.starts_at DESC, b.id DESC");
$st->execute([$user['id']]);
$bookings = $st->fetchAll();
require 'includes/header.php';
?>
<h1>My Bookings</h1>
<p>Your reservations. You can cancel an active booking until its event starts.</p>

<?php foreach ($bookings as $b): ?>
  <article class="panel">
    <h2><?= e($b['title']) ?></h2>
    <p>Reference: <strong><?= e($b['reference']) ?></strong> · Seat <?= (int) $b['seat_number'] ?></p>
    <p><?= e(format_when($b['starts_at'])) ?> · <?= e($b['venue']) ?></p>
    <p><span class="status<?= $b['status'] === 'cancelled' ? ' pending' : '' ?>"><?= e(ucfirst($b['status'])) ?></span></p>
    <?php if ($b['status'] === 'active' && $b['upcoming']): ?>
      <form method="post" action="my-bookings.php" data-confirm="Cancel this booking?">
        <?= csrf_field() ?>
        <input type="hidden" name="booking_id" value="<?= (int) $b['id'] ?>" />
        <button type="submit">Cancel booking</button>
      </form>
    <?php endif; ?>
  </article>
<?php endforeach; ?>
<?php if (!$bookings): ?>
  <section class="panel"><h2>No bookings yet</h2><p>Choose an event to make your first reservation.</p></section>
<?php endif; ?>
<a class="button" href="events.php">Find an event</a>
<?php require 'includes/footer.php'; ?>
