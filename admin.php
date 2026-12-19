<?php
include 'includes/db.php';
include 'includes/admin-only.php';   // administrators only

// 1. Numbers for the summary row.
$result = mysqli_query($conn, "SELECT COUNT(*) AS total, SUM(event_date >= CURDATE()) AS upcoming FROM events");
$eventCounts = mysqli_fetch_assoc($result);
$eventCount = $eventCounts['total'];

$result = mysqli_query($conn, "SELECT COUNT(*) AS total, COALESCE(SUM(tickets), 0) AS places FROM bookings WHERE status = 'Confirmed'");
$bookingCounts = mysqli_fetch_assoc($result);
$bookingCount = $bookingCounts['total'];

$result = mysqli_query($conn, "SELECT COUNT(*) AS total, SUM(created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)) AS recent FROM users WHERE role = 'student'");
$studentCounts = mysqli_fetch_assoc($result);
$studentCount = $studentCounts['total'];

$result = mysqli_query($conn, "SELECT COUNT(*) AS total, SUM(created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)) AS recent FROM contact_messages");
$messageCounts = mysqli_fetch_assoc($result);

// 2. How full each upcoming event is (for the bar chart).
$sql = "SELECT events.id, events.title, events.capacity, events.event_date, events.category_id, categories.name AS category,
          (SELECT COALESCE(SUM(tickets), 0) FROM bookings
           WHERE bookings.event_id = events.id AND status = 'Confirmed') AS booked
        FROM events
        JOIN categories ON events.category_id = categories.id
        WHERE events.event_date >= CURDATE()
        ORDER BY events.event_date, events.event_time
        LIMIT 8";
$fill = mysqli_fetch_all(mysqli_query($conn, $sql), MYSQLI_ASSOC);

// 3. Places booked per category (Confirmed bookings), for the split bar.
$sql = "SELECT categories.id, categories.name, COALESCE(SUM(bookings.tickets), 0) AS places
        FROM categories
        LEFT JOIN events ON events.category_id = categories.id
        LEFT JOIN bookings ON bookings.event_id = events.id AND bookings.status = 'Confirmed'
        GROUP BY categories.id, categories.name
        ORDER BY places DESC, categories.name";
$byCategory = mysqli_fetch_all(mysqli_query($conn, $sql), MYSQLI_ASSOC);
$categoryTotal = array_sum(array_column($byCategory, 'places'));

// 4. The latest 10 bookings, with the student's name and the event title.
$sql = "SELECT bookings.*, users.full_name, events.title
        FROM bookings
        JOIN users ON bookings.user_id = users.id
        JOIN events ON bookings.event_id = events.id
        ORDER BY bookings.created_at DESC, bookings.id DESC
        LIMIT 10";
$bookings = mysqli_query($conn, $sql);

// 5. The latest 10 logins, with the user's name and email.
$sql = "SELECT login_history.*, users.full_name, users.email
        FROM login_history
        JOIN users ON login_history.user_id = users.id
        ORDER BY login_history.created_at DESC, login_history.id DESC
        LIMIT 10";
$logins = mysqli_query($conn, $sql);

$pageTitle = 'Admin Dashboard';
$bodyClass = 'admin';
include 'includes/header.php';
?>
    <main id="main">
      <?php include 'includes/admin-nav.php'; ?>
      <div class="page-head">
        <h1>Dashboard</h1>
        <div class="actions"><a class="button" href="create-event.php"><?php echo icon('plus'); ?>Create event</a><a class="button ghost" href="manage-events.php">Manage events</a></div>
      </div>

      <!-- Summary row with live counts from the database -->
      <dl class="kpis">
        <div class="kpi"><dt><?php echo icon('calendar'); ?>Events</dt><dd><span class="value"><?php echo $eventCount; ?></span><span class="context"><?php echo (int) $eventCounts['upcoming']; ?> upcoming · <?php echo $eventCount - $eventCounts['upcoming']; ?> past</span></dd></div>
        <div class="kpi"><dt><?php echo icon('ticket'); ?>Bookings</dt><dd><span class="value"><?php echo $bookingCount; ?></span><span class="context"><?php echo $bookingCounts['places']; ?> places confirmed</span></dd></div>
        <div class="kpi"><dt><?php echo icon('users'); ?>Students</dt><dd><span class="value"><?php echo $studentCount; ?></span><span class="context"><?php echo (int) $studentCounts['recent']; ?> joined in the last 30 days</span></dd></div>
        <div class="kpi"><dt><?php echo icon('mail'); ?>Messages</dt><dd><span class="value"><?php echo $messageCounts['total']; ?></span><span class="context"><a href="admin-messages.php"><?php echo (int) $messageCounts['recent']; ?> this week</a></span></dd></div>
      </dl>

      <div class="dash-grid">
        <section class="panel" aria-labelledby="fill-heading">
          <h2 id="fill-heading">How full are upcoming events?</h2>
          <?php if (count($fill) == 0): ?>
            <p class="muted">No upcoming events.</p>
          <?php else: ?>
            <ul class="bars">
              <?php foreach ($fill as $event): ?>
                <li class="band-<?php echo categoryInk($event['category'], $event['category_id']); ?>">
                  <a class="bar-name" href="event-details.php?id=<?php echo $event['id']; ?>"><?php echo e($event['title']); ?> <span class="muted">· <?php echo date('j M', strtotime($event['event_date'])); ?></span></a>
                  <span class="bar-value"><?php echo fillPercent($event['booked'], $event['capacity']); ?>%</span>
                  <span class="meter" style="--fill: <?php echo max(1, fillPercent($event['booked'], $event['capacity'])); ?>%" role="img" aria-label="<?php echo $event['booked']; ?> of <?php echo $event['capacity']; ?> places booked"></span>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </section>

        <section class="panel" aria-labelledby="cat-heading">
          <h2 id="cat-heading">Places by category</h2>
          <?php if ($categoryTotal == 0): ?>
            <p class="muted">No confirmed places yet.</p>
          <?php else: ?>
            <div class="cat-split" role="img" aria-label="Share of booked places per category">
              <?php foreach ($byCategory as $category): ?>
                <?php if ($category['places'] > 0): ?>
                  <span class="band-<?php echo categoryInk($category['name'], $category['id']); ?>" style="flex: <?php echo $category['places']; ?>"></span>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
          <ul class="stack-list">
            <?php foreach ($byCategory as $category): ?>
              <li class="band-<?php echo categoryInk($category['name'], $category['id']); ?>"><span class="legend" style="margin:0"><span><i></i><?php echo e($category['name']); ?></span></span><span><?php echo $category['places']; ?> <?php echo $category['places'] == 1 ? 'place' : 'places'; ?><?php if ($categoryTotal > 0) echo ' · ' . round($category['places'] / $categoryTotal * 100) . '%'; ?></span></li>
            <?php endforeach; ?>
          </ul>
        </section>
      </div>

      <!-- Latest bookings from the bookings table -->
      <section class="section" aria-labelledby="recent-heading">
        <div class="section-head"><h2 id="recent-heading">Recent bookings</h2></div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>Booking</th><th>Student</th><th>Event</th><th>Places</th><th>Status</th><th>Date booked</th></tr>
            </thead>
            <tbody>
              <?php while ($booking = mysqli_fetch_assoc($bookings)): ?>
                <tr>
                  <td class="nowrap"><strong>CB-<?php echo $booking['id']; ?></strong></td>
                  <td><?php echo e($booking['full_name']); ?></td>
                  <td><a href="event-details.php?id=<?php echo $booking['event_id']; ?>"><?php echo e($booking['title']); ?></a></td>
                  <td><?php echo $booking['tickets']; ?></td>
                  <td>
                    <?php if ($booking['status'] == 'Confirmed'): ?>
                      <span class="tag ok">Confirmed</span>
                    <?php else: ?>
                      <span class="tag off">Cancelled</span>
                    <?php endif; ?>
                  </td>
                  <td class="nowrap"><?php echo date('j M Y', strtotime($booking['created_at'])); ?></td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </section>

      <!-- Latest logins from the login_history table -->
      <section class="section" aria-labelledby="logins-heading">
        <div class="section-head"><h2 id="logins-heading">Recent logins</h2></div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>Name</th><th>Email</th><th>Date and time</th><th>IP address</th></tr>
            </thead>
            <tbody>
              <?php while ($login = mysqli_fetch_assoc($logins)): ?>
                <tr>
                  <td><?php echo e($login['full_name']); ?></td>
                  <td><?php echo e($login['email']); ?></td>
                  <td class="nowrap"><?php echo date('j M Y, g:i A', strtotime($login['created_at'])); ?></td>
                  <td><?php echo e($login['ip_address']); ?></td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </section>
    </main>
<?php include 'includes/footer.php'; ?>
