<?php
include 'includes/db.php';

// 1. The next 6 upcoming events, with their category, venue and places already booked.
// The first one is the featured event (the big lanyard "pass"); the rest are listed beside it.
$sql = "SELECT events.*, categories.name AS category, venues.name AS venue,
          (SELECT COALESCE(SUM(tickets), 0) FROM bookings
           WHERE bookings.event_id = events.id AND status = 'Confirmed') AS booked
        FROM events
        JOIN categories ON events.category_id = categories.id
        JOIN venues ON events.venue_id = venues.id
        WHERE events.event_date >= CURDATE()
        ORDER BY events.event_date, events.event_time
        LIMIT 6";
$result = mysqli_query($conn, $sql);
$upcoming = mysqli_fetch_all($result, MYSQLI_ASSOC);
$featured = $upcoming[0] ?? null;
$others = array_slice($upcoming, 1);

// 2. Every category with how many upcoming events it has (for the category strip).
$sql = "SELECT categories.id, categories.name,
          (SELECT COUNT(*) FROM events WHERE events.category_id = categories.id AND events.event_date >= CURDATE()) AS upcoming
        FROM categories
        ORDER BY categories.name";
$categories = mysqli_fetch_all(mysqli_query($conn, $sql), MYSQLI_ASSOC);

// 3. Latest 3 announcements from the announcements table (added on admin-announcements.php).
$announcements = mysqli_query($conn, "SELECT * FROM announcements ORDER BY created_at DESC, id DESC LIMIT 3");

$pageTitle = 'Home';
include 'includes/header.php';
?>
    <main id="main">
      <div class="home-top">
        <?php if ($featured): ?>
          <?php
          $band = categoryInk($featured['category'], $featured['category_id']);
          $left = $featured['capacity'] - $featured['booked'];
          ?>
          <!-- The next event as a lanyard pass: punch slot, date, places meter and a wristband along the foot -->
          <article class="pass band-<?php echo $band; ?>" aria-labelledby="featured-title">
            <span class="pass-slot" aria-hidden="true"></span>
            <div class="pass-body">
              <p class="pass-top">
                <span class="cat-chip"><?php echo e($featured['category']); ?></span>
                <span class="soon"><?php echo relativeDay($featured['event_date']); ?></span>
                <span class="number"><?php echo eventNumber($featured['id']); ?></span>
              </p>
              <p class="pass-date" aria-hidden="true"><span class="day"><?php echo date('j', strtotime($featured['event_date'])); ?></span><span class="when"><?php echo date('M · D · g:i A', strtotime($featured['event_date'] . ' ' . $featured['event_time'])); ?></span></p>
              <h2 id="featured-title"><a href="event-details.php?id=<?php echo $featured['id']; ?>"><?php echo e($featured['title']); ?></a></h2>
              <p class="pass-meta">
                <span><?php echo icon('calendar'); ?><?php echo date('l j F Y', strtotime($featured['event_date'])); ?></span>
                <span><?php echo icon('pin'); ?><?php echo e($featured['venue']); ?></span>
              </p>
              <div class="countdown" data-countdown="<?php echo date('Y-m-d\TH:i:s', strtotime($featured['event_date'] . ' ' . $featured['event_time'])); ?>" hidden aria-label="Time until the event starts">
                <span><b>00</b><small>days</small></span><span><b>00</b><small>hrs</small></span><span><b>00</b><small>min</small></span><span><b>00</b><small>sec</small></span>
              </div>
              <span class="meter large<?php if ($left <= 0) echo ' full'; ?>" style="--fill: <?php echo fillPercent($featured['booked'], $featured['capacity']); ?>%"></span>
              <p class="meter-label"><span><?php echo placesLabel($left, $featured['capacity']); ?></span><span>Free</span></p>
              <div class="pass-actions">
                <?php if ($left > 0): ?>
                  <a class="button" href="book-event.php?event=<?php echo $featured['id']; ?>"><?php echo icon('ticket'); ?>Book a place</a>
                <?php endif; ?>
                <a class="text-link" href="event-details.php?id=<?php echo $featured['id']; ?>">Event details <?php echo icon('arrow'); ?></a>
              </div>
            </div>
            <span class="pass-band" aria-hidden="true"></span>
          </article>
        <?php else: ?>
          <article class="pass empty-pass">
            <span class="pass-slot" aria-hidden="true"></span>
            <div class="pass-body">
              <h2>No upcoming events yet</h2>
              <p class="pass-meta">New events will appear here as soon as they are announced.</p>
            </div>
          </article>
        <?php endif; ?>

        <div class="home-intro">
          <h1>Make the most of campus life</h1>
          <p class="lede">Workshops, live music, socials and sport. Find your next event and save a free place in a few taps.</p>
          <form class="searchbar" method="get" action="events.php" role="search">
            <label for="home-search"><?php echo icon('search'); ?><span class="sr-only">Search events</span></label>
            <input id="home-search" name="search" type="search" placeholder="Search by title, category or venue" />
            <button type="submit"><span class="label">Search</span><?php echo icon('arrow'); ?></button>
          </form>
          <div class="chips" aria-label="Browse by category">
            <?php foreach ($categories as $category): ?>
              <a class="chip band-<?php echo categoryInk($category['name'], $category['id']); ?>" href="events.php?category=<?php echo $category['id']; ?>"><span class="swatch" aria-hidden="true"></span><?php echo e($category['name']); ?> <span class="count"><?php echo $category['upcoming']; ?></span></a>
            <?php endforeach; ?>
          </div>

          <section class="up-next" aria-labelledby="next-heading">
            <div class="section-head"><h2 id="next-heading">Coming up</h2><a href="events.php?show=upcoming">All upcoming <?php echo icon('arrow'); ?></a></div>
            <?php if (count($others) == 0): ?>
              <p class="muted">Nothing else is scheduled yet.</p>
            <?php else: ?>
              <div class="event-rows">
                <?php foreach ($others as $event): ?>
                  <?php include 'includes/event-row.php'; ?>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </section>
        </div>
      </div>

      <?php if (mysqli_num_rows($announcements) > 0): ?>
        <section class="section" aria-labelledby="news-heading">
          <div class="section-head"><h2 id="news-heading">Campus notices</h2></div>
          <div class="notices">
            <?php while ($announcement = mysqli_fetch_assoc($announcements)): ?>
              <article class="notice">
                <span class="notice-icon" aria-hidden="true"><?php echo icon('megaphone'); ?></span>
                <div>
                  <h3><?php echo e($announcement['title']); ?></h3>
                  <p><?php echo e($announcement['message']); ?></p>
                  <time datetime="<?php echo date('Y-m-d', strtotime($announcement['created_at'])); ?>"><?php echo date('j M Y', strtotime($announcement['created_at'])); ?></time>
                </div>
              </article>
            <?php endwhile; ?>
          </div>
        </section>
      <?php endif; ?>

      <?php if (isset($_SESSION['user_id'])): ?>
        <section class="banner"><div><h2>Welcome back, <?php echo e(strtok($_SESSION['user_name'], ' ')); ?></h2><p>Check the places you have booked, or find something new for this week.</p></div><a class="button light" href="my-bookings.php"><?php echo icon('ticket'); ?>My bookings</a></section>
      <?php else: ?>
        <section class="banner"><div><h2>Your next night out starts here</h2><p>Create a free student account to book places and keep all your tickets in one spot.</p></div><a class="button light" href="register.php">Create an account <?php echo icon('arrow'); ?></a></section>
      <?php endif; ?>
    </main>
<?php include 'includes/footer.php'; ?>
