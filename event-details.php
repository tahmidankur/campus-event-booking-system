<?php
require_once 'includes/bootstrap.php';
$title = 'Event Details';
$pdo = db();

$st = $pdo->prepare("SELECT e.*, c.name AS category, v.name AS venue, e.starts_at > NOW() AS upcoming,
        (SELECT COUNT(*) FROM event_seats s WHERE s.event_id = e.id AND s.current_booking_id IS NULL) AS seats_left
        FROM events e JOIN categories c ON c.id = e.category_id JOIN venues v ON v.id = e.venue_id
        WHERE e.id = ?");
$st->execute([(int) ($_GET['id'] ?? 0)]);
$ev = $st->fetch();
if (!$ev) {
    http_response_code(404);
}
$narrow = true;
require 'includes/header.php';
?>
<?php if (!$ev): ?>
  <h1>Event not found</h1>
  <p><a href="events.php">Back to all events</a></p>
<?php else: ?>
  <h1><?= e($ev['title']) ?></h1>
  <section class="panel">
    <p><span class="status"><?= e($ev['category']) ?></span>
       <?php if ($ev['status'] === 'cancelled'): ?><span class="status pending">Cancelled</span><?php endif; ?></p>
    <p><?= e(format_when($ev['starts_at'])) ?></p>
    <p>Venue: <?= e($ev['venue']) ?></p>
    <p><?= nl2br(e($ev['description'])) ?></p>
    <p><strong><?= (int) $ev['seats_left'] ?></strong> of <?= (int) $ev['seat_count'] ?> seats available. Free admission.</p>
    <?php if ($ev['status'] !== 'open'): ?>
      <p>This event has been cancelled.</p>
    <?php elseif (!$ev['upcoming']): ?>
      <p>This event has already started, so booking is closed.</p>
    <?php elseif ((int) $ev['seats_left'] === 0): ?>
      <p>This event is full.</p>
    <?php elseif ($user && $user['role'] === 'admin'): ?>
      <p>Administrators manage events and do not book seats.</p>
    <?php elseif ($user): ?>
      <a class="button" href="book-event.php?id=<?= (int) $ev['id'] ?>">Choose a seat</a>
    <?php else: ?>
      <a class="button" href="book-event.php?id=<?= (int) $ev['id'] ?>">Log in to book</a>
    <?php endif; ?>
  </section>
  <a href="events.php">Back to all events</a>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
