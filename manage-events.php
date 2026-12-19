<?php
include 'includes/db.php';
include 'includes/admin-only.php';   // administrators only

$message = '';

// Messages after create-event.php or edit-event.php send the admin back here.
if (isset($_GET['created'])) {
    $message = 'Event created.';
}
if (isset($_GET['updated'])) {
    $message = 'Event updated.';
}

// 1. Delete an event when its Delete button is pressed.
// Its bookings and reviews are deleted too (ON DELETE CASCADE in the database).
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $eventId = (int) $_POST['event_id'];
    $stmt = mysqli_prepare($conn, "DELETE FROM events WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $eventId);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) == 1) {
        $message = 'Event deleted.';
    } else {
        $message = 'That event could not be found.';
    }
}

// 2. Load all events with their category, venue and places booked (Confirmed bookings only).
$sql = "SELECT events.*, categories.name AS category, venues.name AS venue,
          (SELECT COALESCE(SUM(tickets), 0) FROM bookings
           WHERE bookings.event_id = events.id AND status = 'Confirmed') AS booked
        FROM events
        JOIN categories ON events.category_id = categories.id
        JOIN venues ON events.venue_id = venues.id
        ORDER BY events.event_date, events.event_time";
$events = mysqli_query($conn, $sql);

$pageTitle = 'Manage Events';
$bodyClass = 'admin';
include 'includes/header.php';
?>
    <main id="main">
      <?php include 'includes/admin-nav.php'; ?>
      <div class="page-head">
        <h1>Events</h1>
        <div class="actions"><a class="button" href="create-event.php"><?php echo icon('plus'); ?>Create event</a></div>
      </div>
      <p class="form-message page-message" role="status"><?php echo e($message); ?></p>

      <div class="table-tools">
        <div class="searchbar">
          <label for="table-search"><?php echo icon('search'); ?><span class="sr-only">Filter events</span></label>
          <input id="table-search" type="search" placeholder="Filter by title, category or venue" autocomplete="off" />
        </div>
        <p class="result-count" style="margin:0"><span id="table-count"><?php echo mysqli_num_rows($events); ?> events</span> · deleting an event also deletes its bookings and reviews</p>
      </div>

      <div class="table-wrap">
        <table>
          <caption class="sr-only">Campus event catalogue</caption>
          <thead>
            <tr><th>No.</th><th>Event</th><th>Category</th><th>Date</th><th>Venue</th><th>Places booked</th><th>Status</th><th><span class="sr-only">Actions</span></th></tr>
          </thead>
          <tbody id="event-table" data-filter-list data-filter-search="table-search" data-filter-count="table-count">
            <?php while ($event = mysqli_fetch_assoc($events)): ?>
              <?php
              $isPast = $event['event_date'] < date('Y-m-d');
              $isFull = $event['booked'] >= $event['capacity'];
              ?>
              <tr class="band-<?php echo categoryInk($event['category'], $event['category_id']); ?>" data-filter-text="<?php echo e(strtolower($event['title'] . ' ' . $event['category'] . ' ' . $event['venue'])); ?>">
                <td class="nowrap muted"><?php echo str_pad($event['id'], 3, '0', STR_PAD_LEFT); ?></td>
                <td><strong><a href="event-details.php?id=<?php echo $event['id']; ?>"><?php echo e($event['title']); ?></a></strong></td>
                <td><span class="tag"><?php echo e($event['category']); ?></span></td>
                <td class="nowrap"><?php echo date('j M Y', strtotime($event['event_date'])); ?><br /><span class="muted small"><?php echo date('g:i A', strtotime($event['event_time'])); ?></span></td>
                <td><?php echo e($event['venue']); ?></td>
                <td style="min-width:170px">
                  <span class="meter<?php if ($isFull) echo ' full'; ?>" style="--fill: <?php echo fillPercent($event['booked'], $event['capacity']); ?>%"></span>
                  <span class="meter-label" style="margin-top:6px"><span><?php echo $event['booked']; ?> / <?php echo $event['capacity']; ?></span><span class="muted"><?php echo fillPercent($event['booked'], $event['capacity']); ?>%</span></span>
                </td>
                <td>
                  <?php if ($isPast): ?><span class="tag off">Ended</span>
                  <?php elseif ($isFull): ?><span class="tag bad">Full</span>
                  <?php else: ?><span class="tag ok">Open</span><?php endif; ?>
                </td>
                <td>
                  <div class="row-actions">
                    <a href="event-details.php?id=<?php echo $event['id']; ?>" title="View" aria-label="View <?php echo e($event['title']); ?>"><?php echo icon('eye'); ?></a>
                    <a href="edit-event.php?id=<?php echo $event['id']; ?>" title="Edit" aria-label="Edit <?php echo e($event['title']); ?>"><?php echo icon('edit'); ?></a>
                    <form method="post" action="manage-events.php" data-confirm="“<?php echo e($event['title']); ?>” and all <?php echo $event['booked']; ?> of its booked places and its reviews will be deleted. This cannot be undone." data-confirm-title="Delete this event?">
                      <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>" />
                      <button type="submit" title="Delete" aria-label="Delete <?php echo e($event['title']); ?>"><?php echo icon('trash'); ?></button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </main>
<?php include 'includes/footer.php'; ?>
