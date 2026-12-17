<?php
// events.php - List of all events with a search box.
// The search looks at the event title, category name and venue name.
// Anyone can open it.

// Start the session and connect to the database ($conn).
include 'includes/db.php';

// 1. Read the search word from the address bar, e.g. events.php?search=music
$search = trim($_GET['search'] ?? '');
// In SQL LIKE, % means "any characters", so this finds the word anywhere.
$like = '%' . $search . '%';

// 2. Find events whose title, category or venue matches the search.
// An empty search matches every event.
$sql = "SELECT events.*, categories.name AS category, venues.name AS venue
        FROM events
        JOIN categories ON events.category_id = categories.id
        JOIN venues ON events.venue_id = venues.id
        WHERE events.title LIKE ? OR categories.name LIKE ? OR venues.name LIKE ?
        ORDER BY events.event_date, events.event_time";
// Prepared statement: the typed text is sent separately from the SQL.
$stmt = mysqli_prepare($conn, $sql);
// 'sss' = three string values, one for each ? in the query.
mysqli_stmt_bind_param($stmt, 'sss', $like, $like, $like);
mysqli_stmt_execute($stmt);
$events = mysqli_stmt_get_result($stmt);
// Number of matching events, shown under the search box.
$count = mysqli_num_rows($events);

// Page title for the browser tab, then print the shared <head> and menu.
$pageTitle = 'Events';
include 'includes/header.php';
?>
    <main id="main">
      <h1>Events</h1>
      <p>Find your next campus experience.</p>

      <!-- Search form: method get puts the search word in the address bar -->
      <section class="panel">
        <form method="get" action="events.php">
          <label for="search">Search events</label>
          <input id="search" name="search" type="search" placeholder="Search by title, category, or venue" value="<?php echo htmlspecialchars($search); ?>" />
          <button type="submit">Search</button>
          <!-- The clear link only appears after a search -->
          <?php if ($search != ''): ?><a href="events.php">Clear search</a><?php endif; ?>
        </form>
        <!-- Result count, with an "s" added unless there is exactly one -->
        <p role="status"><?php echo $count; ?> event<?php if ($count != 1) echo 's'; ?> found.</p>
      </section>

      <!-- One card for each event returned by the query -->
      <div id="event-list" class="home-grid">
        <?php while ($event = mysqli_fetch_assoc($events)): ?>
          <!-- Category label, title, date, time, venue and a link to the details page -->
          <article class="panel">
            <span class="status"><?php echo htmlspecialchars($event['category']); ?></span>
            <h2><?php echo htmlspecialchars($event['title']); ?></h2>
            <p><?php echo date('j M Y', strtotime($event['event_date'])); ?> at <?php echo date('g:i A', strtotime($event['event_time'])); ?></p>
            <p>Venue: <?php echo htmlspecialchars($event['venue']); ?></p>
            <a class="button" href="event-details.php?id=<?php echo $event['id']; ?>">View event</a>
          </article>
        <?php endwhile; ?>
      </div>
    </main>
<?php include 'includes/footer.php'; ?>
