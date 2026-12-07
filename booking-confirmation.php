<?php
require_once 'includes/bootstrap.php';
$title = 'Booking Confirmation';
$user = require_login();

$st = db()->prepare("SELECT b.reference, b.status, b.user_id, e.title, e.starts_at, v.name AS venue, s.seat_number
                     FROM bookings b
                     JOIN events e ON e.id = b.event_id
                     JOIN venues v ON v.id = e.venue_id
                     JOIN event_seats s ON s.id = b.seat_id
                     WHERE b.reference = ?");
$st->execute([strtoupper(trim((string) ($_GET['ref'] ?? '')))]);
$b = $st->fetch();
// students can only see their own bookings
if ($b && $user['role'] !== 'admin' && (int) $b['user_id'] !== $user['id']) {
    $b = false;
}
$narrow = true;
require 'includes/header.php';
?>
<h1>Booking Confirmation</h1>
<?php if (!$b): ?>
  <p>No booking selected.</p>
<?php else: ?>
  <section class="panel">
    <h2><?= e($b['title']) ?></h2>
    <p>Reference: <strong><?= e($b['reference']) ?></strong></p>
    <p><?= e(format_when($b['starts_at'])) ?> · <?= e($b['venue']) ?></p>
    <p>Seat <strong><?= (int) $b['seat_number'] ?></strong> · <span class="status"><?= e(ucfirst($b['status'])) ?></span></p>
  </section>
<?php endif; ?>
<div class="actions"><a class="button" href="my-bookings.php">View my bookings</a><a href="events.php">Browse more events</a></div>
<?php require 'includes/footer.php'; ?>
