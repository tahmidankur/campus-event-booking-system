<?php
// index.php - Home page.
// Shows the next upcoming event, the category shortcuts and a welcome banner.
// Anyone can open it.

// Start the session and connect to the database ($conn).
include 'includes/db.php';

// Featured event: the next event that has not happened yet (from the events table).
$sql = "SELECT events.*, categories.name AS category, venues.name AS venue
        FROM events
        JOIN categories ON events.category_id = categories.id
        JOIN venues ON events.venue_id = venues.id
        WHERE events.event_date >= CURDATE()
        ORDER BY events.event_date, events.event_time
        LIMIT 1";
// No user input is used here, so a normal query is safe.
$result = mysqli_query($conn, $sql);
// One row as an array, or null when there is no upcoming event.
$featured = mysqli_fetch_assoc($result);

// Page title for the browser tab, then print the shared <head> and menu.
$pageTitle = 'Home';
include 'includes/header.php';
?>
    <!-- Main content of the home page -->
    <main id="main">
      <!-- Hero area: introduction on the left, featured event on the right -->
      <section class="welcome hero">
        <div>
          <p class="eyebrow">Discover · Connect · Belong</p>
          <h1>Make the most<br />of campus life.</h1>
          <p>Find your next big idea, your favourite live act, or your people. Explore campus events and save your place in just a few steps.</p>
          <!-- Main call-to-action links -->
          <div class="actions"><a class="button" href="events.php">Explore events <span aria-hidden="true">→</span></a><a class="hero-link" href="my-bookings.php">My bookings</a></div>
        </div>
        <!-- Featured event card -->
        <aside class="hero-feature" aria-label="Featured event">
          <p class="eyebrow">In the spotlight</p>
          <?php if ($featured): ?>
            <!-- Large day number with the month and year beside it -->
            <div class="feature-date">
              <strong><?php echo date('d', strtotime($featured['event_date'])); ?></strong>
              <span><?php echo strtoupper(date('M · Y', strtotime($featured['event_date']))); ?></span>
            </div>
            <!-- Category, title, venue and start time of the event -->
            <span class="status"><?php echo htmlspecialchars($featured['category']); ?></span>
            <h2><?php echo htmlspecialchars($featured['title']); ?></h2>
            <p class="feature-location"><?php echo htmlspecialchars($featured['venue']); ?> · <?php echo date('g:i A', strtotime($featured['event_time'])); ?></p>
            <a href="event-details.php?id=<?php echo $featured['id']; ?>">View event <span aria-hidden="true">→</span></a>
          <!-- Shown when the events table has no future events -->
          <?php else: ?>
            <h2>No upcoming events yet</h2>
            <p>New events will appear here soon.</p>
          <?php endif; ?>
        </aside>
      </section>

      <!-- Part 3 (Shikhar): show the latest rows from the announcements table here. -->

      <!-- Category shortcuts: each link opens events.php with a search word -->
      <section aria-labelledby="discover-heading">
        <div class="section-heading"><div><p class="eyebrow">Something for everyone</p><h2 id="discover-heading">Find your kind of event</h2></div><a href="events.php">View all events →</a></div>
        <div class="category-grid">
          <!-- Academic events -->
          <article class="panel"><span class="category-number">01 / LEARN</span><h3>Ideas that inspire</h3><p>Explore new perspectives at workshops and academic gatherings.</p><a href="events.php?search=Academic">Explore academic events →</a></article>
          <!-- Music events -->
          <article class="panel"><span class="category-number">02 / EXPERIENCE</span><h3>A little more live</h3><p>Take a break and enjoy performances from campus musicians.</p><a href="events.php?search=Music">Discover live music →</a></article>
          <!-- Social events -->
          <article class="panel"><span class="category-number">03 / CONNECT</span><h3>Meet your community</h3><p>Make new connections at welcoming student socials.</p><a href="events.php?search=Social">Join a campus social →</a></article>
        </div>
      </section>

      <!-- Bottom banner changes depending on whether the visitor is logged in -->
      <?php if (isset($_SESSION['user_id'])): ?>
        <section class="join-banner"><div><h2>Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>.</h2><p>Find your next event or check the places you have booked.</p></div><a class="button" href="my-bookings.php">My bookings</a></section>
      <?php else: ?>
        <section class="join-banner"><div><h2>A great campus experience starts here.</h2><p>Set up your student profile and get ready for your next event.</p></div><a class="button" href="register.php">Get started</a></section>
      <?php endif; ?>
    </main>
<?php include 'includes/footer.php'; ?>
