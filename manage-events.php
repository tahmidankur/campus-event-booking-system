<?php
require_once 'includes/bootstrap.php';
$title = 'Manage Events';
$pdo = db();
$user = require_admin();

if (is_post()) {
    csrf_check();
    $result = cancel_event($pdo, (int) post('event_id'));
    $result['ok'] ? flash('success', 'Event cancelled. Its active bookings were cancelled too.') : flash('error', $result['error']);
    redirect('manage-events.php');
}

$events = $pdo->query("SELECT e.id, e.title, e.starts_at, e.status, e.seat_count, c.name AS category, v.name AS venue,
        (SELECT COUNT(*) FROM bookings b WHERE b.event_id = e.id AND b.status = 'active') AS booked
        FROM events e JOIN categories c ON c.id = e.category_id JOIN venues v ON v.id = e.venue_id
        ORDER BY e.starts_at DESC")->fetchAll();

require 'includes/header.php';
require 'includes/admin_nav.php';
?>
<h1>Manage Events</h1>
<p>All events, past and upcoming. Cancelling an event also cancels its active bookings.</p>
<p><a class="button" href="create-event.php">Create event</a></p>
<section class="panel">
  <div class="table-wrap">
    <table>
      <caption>Campus event catalogue</caption>
      <thead><tr><th>Event</th><th>Date</th><th>Venue</th><th>Booked</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($events as $ev): ?>
          <tr>
            <td><?= e($ev['title']) ?><br /><small><?= e($ev['category']) ?></small></td>
            <td><?= e(date('M j, Y g:i A', strtotime($ev['starts_at']))) ?></td>
            <td><?= e($ev['venue']) ?></td>
            <td><?= (int) $ev['booked'] ?> / <?= (int) $ev['seat_count'] ?></td>
            <td><span class="status<?= $ev['status'] === 'cancelled' ? ' pending' : '' ?>"><?= e(ucfirst($ev['status'])) ?></span></td>
            <td class="row-actions">
              <a href="attendees.php?id=<?= (int) $ev['id'] ?>">Attendees</a>
              <?php if ($ev['status'] === 'open'): ?>
                <a href="create-event.php?id=<?= (int) $ev['id'] ?>">Edit</a>
                <form method="post" action="manage-events.php" data-confirm="Cancel this event and all its bookings?">
                  <?= csrf_field() ?><input type="hidden" name="event_id" value="<?= (int) $ev['id'] ?>" />
                  <button type="submit" class="link-button">Cancel event</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require 'includes/footer.php'; ?>
