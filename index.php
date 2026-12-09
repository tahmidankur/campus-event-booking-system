<?php
include 'includes/db.php';

// Featured event: the next event that has not happened yet (from the events table).
$sql = "SELECT events.*, categories.name AS category, venues.name AS venue
        FROM events
        JOIN categories ON events.category_id = categories.id
        JOIN venues ON events.venue_id = venues.id
        WHERE events.event_date >= CURDATE()
        ORDER BY events.event_date, events.event_time
        LIMIT 1";
$result = mysqli_query($conn, $sql);
$featured = mysqli_fetch_assoc($result);

$pageTitle = 'Home';
include 'includes/header.php';
?>
    <main id="main">
      <section class="welcome hero">
        <div>
          <p class="eyebrow">Discover · Connect · Belong</p>
          <h1>Make the most<br />of campus life.</h1>
          <p>Find your next big idea, your favourite live act, or your people. Explore campus events and save your place in just a few steps.</p>
          <div class="actions"><a class="button" href="events.php">Explore events <span aria-hidden="true">→</span></a><a class="hero-link" href="my-bookings.php">My bookings</a></div>
        </div>
        <aside class="hero-feature" aria-label="Featured event">
          <p class="eyebrow">In the spotlight</p>
          <?php if ($featured): ?>
            <div class="feature-date">
              <strong><?php echo date('d', strtotime($featured['event_date'])); ?></strong>
              <span><?php echo strtoupper(date('M · Y', strtotime($featured['event_date']))); ?></span>
            </div>
            <span class="status"><?php echo htmlspecialchars($featured['category']); ?></span>
            <h2><?php echo htmlspecialchars($featured['title']); ?></h2>
            <p class="feature-location"><?php echo htmlspecialchars($featured['venue']); ?> · <?php echo date('g:i A', strtotime($featured['event_time'])); ?></p>
            <a href="event-details.php?id=<?php echo $featured['id']; ?>">View event <span aria-hidden="true">→</span></a>
          <?php else: ?>
            <h2>No upcoming events yet</h2>
            <p>New events will appear here soon.</p>
          <?php endif; ?>
        </aside>
      </section>

      <?php
      // Latest 3 announcements from the announcements table (added on admin-announcements.php).
      $announcements = mysqli_query($conn, "SELECT * FROM announcements ORDER BY created_at DESC, id DESC LIMIT 3");
      ?>
      <?php if (mysqli_num_rows($announcements) > 0): ?>
        <section class="announcements" aria-labelledby="news-heading">
          <div class="section-heading"><div><p class="eyebrow">Campus news</p><h2 id="news-heading">Announcements</h2></div></div>
          <?php while ($announcement = mysqli_fetch_assoc($announcements)): ?>
            <article class="panel">
              <h3><?php echo htmlspecialchars($announcement['title']); ?></h3>
              <p><?php echo htmlspecialchars($announcement['message']); ?></p>
              <small><?php echo date('j M Y', strtotime($announcement['created_at'])); ?></small>
            </article>
          <?php endwhile; ?>
        </section>
      <?php endif; ?>

      <section aria-labelledby="discover-heading">
        <div class="section-heading"><div><p class="eyebrow">Something for everyone</p><h2 id="discover-heading">Find your kind of event</h2></div><a href="events.php">View all events →</a></div>
        <div class="category-grid">
          <article class="panel"><span class="category-number">01 / LEARN</span><h3>Ideas that inspire</h3><p>Explore new perspectives at workshops and academic gatherings.</p><a href="events.php?search=Academic">Explore academic events →</a></article>
          <article class="panel"><span class="category-number">02 / EXPERIENCE</span><h3>A little more live</h3><p>Take a break and enjoy performances from campus musicians.</p><a href="events.php?search=Music">Discover live music →</a></article>
          <article class="panel"><span class="category-number">03 / CONNECT</span><h3>Meet your community</h3><p>Make new connections at welcoming student socials.</p><a href="events.php?search=Social">Join a campus social →</a></article>
        </div>
      </section>

      <?php if (isset($_SESSION['user_id'])): ?>
        <section class="join-banner"><div><h2>Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>.</h2><p>Find your next event or check the places you have booked.</p></div><a class="button" href="my-bookings.php">My bookings</a></section>
      <?php else: ?>
        <section class="join-banner"><div><h2>A great campus experience starts here.</h2><p>Set up your student profile and get ready for your next event.</p></div><a class="button" href="register.php">Get started</a></section>
      <?php endif; ?>
    </main>
<?php include 'includes/footer.php'; ?>
