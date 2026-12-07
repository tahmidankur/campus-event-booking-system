<?php
require_once 'includes/bootstrap.php';
$title = 'Attendees';
$pdo = db();
$user = require_admin();

$st = $pdo->prepare('SELECT id, title, starts_at, status FROM events WHERE id = ?');
$st->execute([(int) ($_GET['id'] ?? 0)]);
$ev = $st->fetch();
if (!$ev) {
    http_response_code(404);
    exit('Event not found.');
}

if (is_post()) {
    csrf_check();
    $result = cancel_booking($pdo, $user['id'], (int) post('booking_id'), true);
    $result['ok'] ? flash('success', 'Booking cancelled.') : flash('error', $result['error']);
    redirect('attendees.php?id=' . (int) $ev['id']);
}

$st = $pdo->prepare("SELECT b.id, b.reference, b.created_at, s.seat_number, u.full_name, u.email, u.student_id
                     FROM bookings b JOIN users u ON u.id = b.user_id JOIN event_seats s ON s.id = b.seat_id
                     WHERE b.event_id = ? AND b.status = 'active' ORDER BY s.seat_number");
$st->execute([$ev['id']]);
$rows = $st->fetchAll();

require 'includes/header.php';
require 'includes/admin_nav.php';
?>
<h1>Attendees</h1>
<p><?= e($ev['title']) ?> · <?= e(format_when($ev['starts_at'])) ?> · <?= count($rows) ?> active booking<?= count($rows) === 1 ? '' : 's' ?></p>
<section class="panel">
  <div class="table-wrap">
    <table>
      <thead><tr><th>Seat</th><th>Student</th><th>Email</th><th>Student ID</th><th>Reference</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr><td><?= (int) $r['seat_number'] ?></td><td><?= e($r['full_name']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['student_id']) ?></td><td><?= e($r['reference']) ?></td>
            <td><form method="post" action="attendees.php?id=<?= (int) $ev['id'] ?>" data-confirm="Cancel this booking?"><?= csrf_field() ?><input type="hidden" name="booking_id" value="<?= (int) $r['id'] ?>" /><button type="submit" class="link-button">Cancel</button></form></td></tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?><tr><td colspan="6">Nobody has booked this event.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
<a href="manage-events.php">Back to events</a>
<?php require 'includes/footer.php'; ?>
