<?php
require_once 'includes/bootstrap.php';
$title = 'Admin Dashboard';
$pdo = db();
$user = require_admin();

$count = fn(string $sql) => (int) $pdo->query($sql)->fetchColumn();
$stats = [
    'Upcoming events'  => $count("SELECT COUNT(*) FROM events WHERE status = 'open' AND starts_at > NOW()"),
    'Active bookings'  => $count("SELECT COUNT(*) FROM bookings WHERE status = 'active'"),
    'Students'         => $count("SELECT COUNT(*) FROM users WHERE role = 'student'"),
    'New messages'     => $count("SELECT COUNT(*) FROM contact_messages WHERE status = 'new'"),
];
$recent = $pdo->query("SELECT b.reference, b.status, b.created_at, u.full_name, e.title, s.seat_number
                       FROM bookings b
                       JOIN users u ON u.id = b.user_id
                       JOIN events e ON e.id = b.event_id
                       JOIN event_seats s ON s.id = b.seat_id
                       ORDER BY b.created_at DESC, b.id DESC LIMIT 8")->fetchAll();

require 'includes/header.php';
require 'includes/admin_nav.php';
?>
<h1>Admin Dashboard</h1>
<p>Overview of campus events and bookings, read live from the database.</p>
<p class="actions"><a class="button" href="manage-events.php">Manage events</a><a href="create-event.php">Create event</a></p>
<div class="stats">
  <?php foreach ($stats as $label => $n): ?>
    <section class="panel"><h2><?= e($label) ?></h2><p><?= $n ?></p></section>
  <?php endforeach; ?>
</div>
<section class="panel">
  <h2>Recent bookings</h2>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Reference</th><th>Student</th><th>Event</th><th>Seat</th><th>Booked</th><th>Status</th></tr></thead>
      <tbody>
        <?php foreach ($recent as $r): ?>
          <tr><td><?= e($r['reference']) ?></td><td><?= e($r['full_name']) ?></td><td><?= e($r['title']) ?></td><td><?= (int) $r['seat_number'] ?></td><td><?= e(date('M j, g:i A', strtotime($r['created_at']))) ?></td><td><span class="status<?= $r['status'] === 'cancelled' ? ' pending' : '' ?>"><?= e(ucfirst($r['status'])) ?></span></td></tr>
        <?php endforeach; ?>
        <?php if (!$recent): ?><tr><td colspan="6">No bookings yet.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require 'includes/footer.php'; ?>
