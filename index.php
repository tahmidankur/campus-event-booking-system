<?php
require_once 'includes/bootstrap.php';
$title = 'Home';
$pdo = db();

$limit = max(1, (int) setting('max_events_on_home', '3')) + 1;   // +1 because the first one is featured
$sql = "SELECT e.id, e.title, e.starts_at, c.name AS category, v.name AS venue,
               (SELECT COUNT(*) FROM event_seats s WHERE s.event_id = e.id AND s.current_booking_id IS NULL) AS seats_left
        FROM events e
        JOIN categories c ON c.id = e.category_id
        JOIN venues v ON v.id = e.venue_id
        WHERE e.status = 'open' AND e.starts_at > NOW()
        ORDER BY e.starts_at LIMIT " . $limit;
$upcoming = $pdo->query($sql)->fetchAll();
$featured = $upcoming[0] ?? null;
$more = array_slice($upcoming, 1);

$notices = $pdo->query('SELECT title, body FROM announcements WHERE is_active = 1 ORDER BY created_at DESC, id DESC LIMIT 3')->fetchAll();

require 'includes/header.php';
?>
<?php foreach ($notices as $n): ?>
  <p class="notice info"><strong><?= e($n['title']) ?>.</strong> <?= e($n['body']) ?></p>
<?php endforeach; ?>

<section class="welcome hero">
  <div>
    <p class="eyebrow">Discover · Connect · Belong</p>
    <h1>Make the most<br />of campus life.</h1>
    <p>Find your next big idea, your favourite live act, or your people. Explore campus events and save your seat in just a few steps.</p>
    <div class="actions"><a class="button" href="events.php">Explore events <span aria-hidden="true">→</span></a><a class="hero-link" href="my-bookings.php">My bookings</a></div>
  </div>
  <?php if ($featured): ?>
  <aside class="hero-feature" aria-label="Featured event">
    <p class="eyebrow">Up next</p>
    <div class="feature-date"><strong><?= e(date('d', strtotime($featured['starts_at']))) ?></strong><span><?= e(strtoupper(date('M · Y', strtotime($featured['starts_at'])))) ?></span></div>
    <span class="status"><?= e($featured['category']) ?></span>
    <h2><?= e($featured['title']) ?></h2>
    <p class="feature-location"><?= e($featured['venue']) ?> · <?= e(date('g:i A', strtotime($featured['starts_at']))) ?> · <?= (int) $featured['seats_left'] ?> seats left</p>
    <a href="event-details.php?id=<?= (int) $featured['id'] ?>">View event <span aria-hidden="true">→</span></a>
  </aside>
  <?php endif; ?>
</section>

<section aria-labelledby="discover-heading">
  <div class="section-heading"><div><p class="eyebrow">Coming soon</p><h2 id="discover-heading">More upcoming events</h2></div><a href="events.php">View all events →</a></div>
  <div class="category-grid">
    <?php foreach ($more as $ev): ?>
      <article class="panel">
        <span class="category-number"><?= e(strtoupper($ev['category'])) ?></span>
        <h3><?= e($ev['title']) ?></h3>
        <p><?= e(format_when($ev['starts_at'])) ?><br /><?= e($ev['venue']) ?></p>
        <a href="event-details.php?id=<?= (int) $ev['id'] ?>">View event →</a>
      </article>
    <?php endforeach; ?>
    <?php if (!$more): ?><p>No more events are scheduled yet.</p><?php endif; ?>
  </div>
</section>

<?php if (!$user): ?>
<section class="join-banner"><div><h2>A great campus experience starts here.</h2><p>Create a student account to book your seat.</p></div><a class="button" href="register.php">Get started</a></section>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
