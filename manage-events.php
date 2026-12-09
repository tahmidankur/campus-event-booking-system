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
include 'includes/header.php';
?>
    <main id="main">
      <?php include 'includes/admin-nav.php'; ?>
      <h1>Manage Events</h1>
      <p>View, edit and delete campus events. Deleting an event also deletes its bookings and reviews.</p>
      <p class="form-message" role="status"><?php echo htmlspecialchars($message); ?></p>
      <p><a class="button" href="create-event.php">Create event</a></p>
      <section class="panel">
        <div class="table-wrap">
          <table>
            <caption>Campus event catalogue</caption>
            <thead>
              <tr><th>Event</th><th>Category</th><th>Date</th><th>Time</th><th>Venue</th><th>Capacity</th><th>Places booked</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <?php while ($event = mysqli_fetch_assoc($events)): ?>
                <tr>
                  <td><?php echo htmlspecialchars($event['title']); ?></td>
                  <td><?php echo htmlspecialchars($event['category']); ?></td>
                  <td><?php echo date('j M Y', strtotime($event['event_date'])); ?></td>
                  <td><?php echo date('g:i A', strtotime($event['event_time'])); ?></td>
                  <td><?php echo htmlspecialchars($event['venue']); ?></td>
                  <td><?php echo $event['capacity']; ?></td>
                  <td><?php echo $event['booked']; ?></td>
                  <td>
                    <div class="actions">
                      <a href="event-details.php?id=<?php echo $event['id']; ?>">View</a>
                      <a href="edit-event.php?id=<?php echo $event['id']; ?>">Edit</a>
                      <form method="post" action="manage-events.php" data-confirm="Delete this event and all its bookings?">
                        <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>" />
                        <button type="submit">Delete</button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </section>
    </main>
<?php include 'includes/footer.php'; ?>
