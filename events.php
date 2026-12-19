<?php
include 'includes/db.php';

// 1. Read the search word and the filters from the address bar,
// e.g. events.php?search=music&show=past&category=2
$search = trim($_GET['search'] ?? '');
$like = '%' . $search . '%';
$show = $_GET['show'] ?? 'all';
if (!in_array($show, ['all', 'upcoming', 'past'])) {
    $show = 'all';
}
$categoryId = (int) ($_GET['category'] ?? 0);   // 0 = every category

// 2. Find events whose title, category or venue matches the search (and the chosen category).
// An empty search matches every event. "booked" = places already taken (Confirmed bookings).
$sql = "SELECT events.*, categories.name AS category, venues.name AS venue,
          (SELECT COALESCE(SUM(tickets), 0) FROM bookings
           WHERE bookings.event_id = events.id AND status = 'Confirmed') AS booked
        FROM events
        JOIN categories ON events.category_id = categories.id
        JOIN venues ON events.venue_id = venues.id
        WHERE (events.title LIKE ? OR categories.name LIKE ? OR venues.name LIKE ?)
          AND (? = 0 OR events.category_id = ?)
        ORDER BY events.event_date, events.event_time";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'sssii', $like, $like, $like, $categoryId, $categoryId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// 3. Split the events into upcoming (today or later) and past (expired).
$today = date('Y-m-d');
$upcoming = [];
$past = [];
while ($event = mysqli_fetch_assoc($result)) {
    if ($event['event_date'] < $today) {
        $past[] = $event;
    } else {
        $upcoming[] = $event;
    }
}
$past = array_reverse($past); // most recent past event first

// 4. Choose which sections to show for the selected filter.
$sections = [];
if ($show != 'past') {
    $sections[] = ['title' => 'Upcoming events', 'events' => $upcoming, 'expired' => false];
}
if ($show != 'upcoming') {
    $sections[] = ['title' => 'Past events', 'events' => $past, 'expired' => true];
}

// 5. Categories for the filter chips.
$categories = mysqli_fetch_all(mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name"), MYSQLI_ASSOC);

// Link for a filter, keeping the other filters that are already chosen.
function filterLink($changes)
{
    global $show, $search, $categoryId;
    $params = array_merge(['show' => $show, 'search' => $search, 'category' => $categoryId], $changes);
    $params = array_filter($params, function ($value) { return $value !== '' && $value !== 0 && $value !== 'all'; });
    return 'events.php' . ($params ? '?' . http_build_query($params) : '');
}

$shownCount = 0;
foreach ($sections as $section) {
    $shownCount += count($section['events']);
}

$pageTitle = 'Events';
include 'includes/header.php';
?>
    <main id="main">
      <div class="page-head">
        <h1>What's on</h1>
        <p class="lede">Every campus event in one place. Search, pick a category and save a free place.</p>
      </div>

      <section class="filters" aria-label="Search and filter events">
        <form class="searchbar" method="get" action="events.php" role="search">
          <label for="search"><?php echo icon('search'); ?><span class="sr-only">Search events</span></label>
          <input id="search" name="search" type="search" placeholder="Search by title, category or venue" value="<?php echo e($search); ?>" autocomplete="off" />
          <?php if ($show != 'all'): ?><input type="hidden" name="show" value="<?php echo e($show); ?>" /><?php endif; ?>
          <?php if ($categoryId): ?><input type="hidden" name="category" value="<?php echo $categoryId; ?>" /><?php endif; ?>
          <button type="submit"><span class="label">Search</span><?php echo icon('arrow'); ?></button>
        </form>

        <div class="filters-row">
          <nav class="chips" aria-label="Filter by category">
            <a class="chip" href="<?php echo e(filterLink(['category' => 0])); ?>" data-filter-chip="" data-for="event-list" <?php if (!$categoryId) echo 'aria-current="page"'; ?>>All categories</a>
            <?php foreach ($categories as $category): ?>
              <a class="chip band-<?php echo categoryInk($category['name'], $category['id']); ?>" href="<?php echo e(filterLink(['category' => $category['id']])); ?>" data-filter-chip="<?php echo $category['id']; ?>" data-for="event-list" <?php if ($categoryId == $category['id']) echo 'aria-current="page"'; ?>><span class="swatch" aria-hidden="true"></span><?php echo e($category['name']); ?></a>
            <?php endforeach; ?>
          </nav>
          <nav class="chips" aria-label="Upcoming or past">
            <a class="chip" href="<?php echo e(filterLink(['show' => 'all'])); ?>" <?php if ($show == 'all') echo 'aria-current="page"'; ?>>All <span class="count"><?php echo count($upcoming) + count($past); ?></span></a>
            <a class="chip" href="<?php echo e(filterLink(['show' => 'upcoming'])); ?>" <?php if ($show == 'upcoming') echo 'aria-current="page"'; ?>>Upcoming <span class="count"><?php echo count($upcoming); ?></span></a>
            <a class="chip" href="<?php echo e(filterLink(['show' => 'past'])); ?>" <?php if ($show == 'past') echo 'aria-current="page"'; ?>>Past <span class="count"><?php echo count($past); ?></span></a>
          </nav>
        </div>
        <p class="result-count" role="status"><span id="event-count"><?php echo $shownCount . ($shownCount == 1 ? ' event' : ' events'); ?></span><?php if ($search != ''): ?> for “<?php echo e($search); ?>” · <a href="<?php echo e(filterLink(['search' => ''])); ?>">Clear search</a><?php endif; ?></p>
      </section>

      <!-- data-filter-* attributes let assets/app.js filter the cards instantly while typing -->
      <div id="event-list" data-filter-list data-filter-search="search" data-filter-count="event-count" data-filter-category="<?php echo $categoryId ?: ''; ?>">
        <?php foreach ($sections as $section): ?>
          <section class="event-section" data-filter-section aria-label="<?php echo $section['title']; ?>">
            <h2><?php echo $section['title']; ?></h2>
            <div class="empty" data-filter-empty <?php if (count($section['events']) > 0) echo 'hidden'; ?>>
              <?php echo icon('search'); ?>
              <h3>No <?php echo strtolower($section['title']); ?> found</h3>
              <p>Try another word or category.</p>
            </div>
            <div class="event-grid">
              <?php foreach ($section['events'] as $event): ?>
                <?php
                $left = $event['capacity'] - $event['booked'];
                $day = date('d', strtotime($event['event_date']));
                ?>
                <a class="event-card band-<?php echo categoryInk($event['category'], $event['category_id']); ?><?php if ($section['expired']) echo ' is-past'; ?>"
                   href="event-details.php?id=<?php echo $event['id']; ?>"
                   data-filter-text="<?php echo e(strtolower($event['title'] . ' ' . $event['category'] . ' ' . $event['venue'])); ?>"
                   data-filter-category="<?php echo $event['category_id']; ?>">
                  <?php if ($event['image']): ?>
                    <div class="card-art">
                      <img src="<?php echo e($event['image']); ?>" alt="" loading="lazy" />
                    </div>
                  <?php endif; ?>
                  <span class="card-band" aria-hidden="true"><span><?php echo e($event['category']); ?> · <?php echo eventNumber($event['id']); ?></span></span>
                  <div class="card-body">
                    <div class="card-head">
                      <span class="datebox" aria-hidden="true"><span class="day"><?php echo $day; ?></span><span class="mon"><?php echo date('M', strtotime($event['event_date'])); ?></span></span>
                      <?php if ($section['expired']): ?>
                        <span class="tag off">Ended</span>
                      <?php elseif ($left <= 0): ?>
                        <span class="tag bad">Fully booked</span>
                      <?php endif; ?>
                    </div>
                    <h3><?php echo e($event['title']); ?></h3>
                    <p class="meta">
                      <span><?php echo icon('clock'); ?><?php echo date('D j M Y', strtotime($event['event_date'])); ?> · <?php echo date('g:i A', strtotime($event['event_time'])); ?></span>
                      <span><?php echo icon('pin'); ?><?php echo e($event['venue']); ?></span>
                    </p>
                    <div class="card-foot">
                      <?php if ($section['expired']): ?>
                        <p class="meter-label"><span><?php echo $event['booked']; ?> places were booked · <?php echo relativeDay($event['event_date']); ?></span></p>
                      <?php else: ?>
                        <span class="meter<?php if ($left <= 0) echo ' full'; ?>" style="--fill: <?php echo fillPercent($event['booked'], $event['capacity']); ?>%"></span>
                        <p class="meter-label"><span class="<?php echo $left <= max(5, $event['capacity'] * 0.15) ? 'low' : ''; ?>"><?php echo placesLabel($left, $event['capacity']); ?></span><span><?php echo relativeDay($event['event_date']); ?></span></p>
                      <?php endif; ?>
                    </div>
                  </div>
                </a>
              <?php endforeach; ?>
            </div>
          </section>
        <?php endforeach; ?>
      </div>
    </main>
<?php include 'includes/footer.php'; ?>
