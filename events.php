<?php
require_once 'includes/bootstrap.php';
$title = 'Events';
$pdo = db();

$q = trim((string) ($_GET['q'] ?? ''));
$cat = (int) ($_GET['category'] ?? 0);

$sql = "SELECT e.id, e.title, e.starts_at, c.name AS category, v.name AS venue,
               (SELECT COUNT(*) FROM event_seats s WHERE s.event_id = e.id AND s.current_booking_id IS NULL) AS seats_left
        FROM events e
        JOIN categories c ON c.id = e.category_id
        JOIN venues v ON v.id = e.venue_id
        WHERE e.status = 'open' AND e.starts_at > NOW()
          AND (e.title LIKE :q1 OR c.name LIKE :q2 OR v.name LIKE :q3)";
$like = '%' . $q . '%';   // each placeholder name can be used only once
$args = [':q1' => $like, ':q2' => $like, ':q3' => $like];
if ($cat > 0) {
    $sql .= ' AND e.category_id = :cat';
    $args[':cat'] = $cat;
}
$sql .= ' ORDER BY e.starts_at';
$st = $pdo->prepare($sql);
$st->execute($args);
$events = $st->fetchAll();
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

require 'includes/header.php';
?>
<h1>Events</h1>
<p>Find your next campus experience. Only upcoming events that are open for booking are listed.</p>

<section class="panel">
  <form method="get" action="events.php">
    <label for="event-search">Search events</label>
    <input id="event-search" name="q" type="search" value="<?= e($q) ?>" placeholder="Search by title, category, or venue" />
    <label for="category">Category</label>
    <select id="category" name="category">
      <option value="0">All categories</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= (int) $c['id'] ?>"<?= $cat === (int) $c['id'] ? ' selected' : '' ?>><?= e($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit">Search</button>
  </form>
  <p role="status"><?= count($events) ?> event<?= count($events) === 1 ? '' : 's' ?> found.</p>
</section>

<div id="event-list" class="home-grid">
  <?php foreach ($events as $ev): ?>
    <article class="panel">
      <span class="status"><?= e($ev['category']) ?></span>
      <h2><?= e($ev['title']) ?></h2>
      <p><?= e(format_when($ev['starts_at'])) ?></p>
      <p>Venue: <?= e($ev['venue']) ?></p>
      <p><strong><?= (int) $ev['seats_left'] ?></strong> seats left</p>
      <a class="button" href="event-details.php?id=<?= (int) $ev['id'] ?>">View event</a>
    </article>
  <?php endforeach; ?>
</div>
<?php require 'includes/footer.php'; ?>
