<?php
include 'includes/db.php';
include 'includes/admin-only.php';   // administrators only

$message = '';

// 1. Find the event to edit. The id comes from the link (?id=) or from the hidden input.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $eventId = (int) $_POST['id'];
} else {
    $eventId = (int) ($_GET['id'] ?? 0);
}
$stmt = mysqli_prepare($conn, "SELECT * FROM events WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $eventId);
mysqli_stmt_execute($stmt);
$event = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// 2. Fill the form with the saved values.
if ($event) {
    $title = $event['title'];
    $description = $event['description'];
    $categoryId = $event['category_id'];
    $venueId = $event['venue_id'];
    $eventDate = $event['event_date'];
    $eventTime = substr($event['event_time'], 0, 5);   // "10:00:00" -> "10:00"
    $capacity = $event['capacity'];
}

// 3. Save the changes when the form is submitted (same checks as create-event.php).
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $event) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $categoryId = (int) $_POST['category_id'];
    $venueId = (int) $_POST['venue_id'];
    $eventDate = $_POST['event_date'];
    $eventTime = $_POST['event_time'];
    $capacity = (int) $_POST['capacity'];

    // Check that the chosen category exists.
    $stmt = mysqli_prepare($conn, "SELECT id FROM categories WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $categoryId);
    mysqli_stmt_execute($stmt);
    $category = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    // Find the chosen venue, to compare its capacity.
    $stmt = mysqli_prepare($conn, "SELECT capacity FROM venues WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $venueId);
    mysqli_stmt_execute($stmt);
    $venue = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($title == '' || $description == '' || $eventDate == '' || $eventTime == '') {
        $message = 'Please fill in every field.';
    } elseif (!strtotime($eventDate) || !strtotime($eventTime)) {
        $message = 'Please enter a valid date and time.';
    } elseif (!$category || !$venue) {
        $message = 'Please choose a category and a venue.';
    } elseif ($capacity < 1) {
        $message = 'Capacity must be at least 1.';
    } elseif ($capacity > $venue['capacity']) {
        $message = 'Capacity cannot be more than the venue holds (' . $venue['capacity'] . ' places).';
    } else {
        // Save the changes to this event.
        $stmt = mysqli_prepare($conn, "UPDATE events SET title = ?, description = ?, category_id = ?, venue_id = ?, event_date = ?, event_time = ?, capacity = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'ssiissii', $title, $description, $categoryId, $venueId, $eventDate, $eventTime, $capacity, $eventId);
        mysqli_stmt_execute($stmt);

        // Go back to the events list.
        header('Location: manage-events.php?updated=1');
        exit;
    }
}

// 4. Categories and venues for the drop-down lists.
$categories = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name");
$venues = mysqli_query($conn, "SELECT id, name, capacity FROM venues ORDER BY name");

$pageTitle = 'Edit Event';
include 'includes/header.php';
?>
    <main id="main" class="centered-page">
      <?php include 'includes/admin-nav.php'; ?>
      <h1>Edit Event</h1>

      <?php if (!$event): ?>
        <!-- Wrong or missing id -->
        <section class="panel"><h2>Event not found</h2><p>This event does not exist or has been deleted.</p><a href="manage-events.php">Back to Manage events</a></section>
      <?php else: ?>
        <p>Change the details of this event and save.</p>
        <section class="panel form-panel">
          <form method="post" action="edit-event.php">
            <input type="hidden" name="id" value="<?php echo $eventId; ?>" />
            <label for="title">Event title</label>
            <input id="title" name="title" type="text" maxlength="150" value="<?php echo htmlspecialchars($title); ?>" required />
            <label for="event_date">Event date</label>
            <input id="event_date" name="event_date" type="date" value="<?php echo htmlspecialchars($eventDate); ?>" required />
            <label for="event_time">Start time</label>
            <input id="event_time" name="event_time" type="time" value="<?php echo htmlspecialchars($eventTime); ?>" required />
            <label for="venue_id">Venue</label>
            <select id="venue_id" name="venue_id" required>
              <?php while ($venue = mysqli_fetch_assoc($venues)): ?>
                <option value="<?php echo $venue['id']; ?>" <?php if ($venue['id'] == $venueId) echo 'selected'; ?>>
                  <?php echo htmlspecialchars($venue['name']); ?> (<?php echo $venue['capacity']; ?> places)
                </option>
              <?php endwhile; ?>
            </select>
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id" required>
              <?php while ($category = mysqli_fetch_assoc($categories)): ?>
                <option value="<?php echo $category['id']; ?>" <?php if ($category['id'] == $categoryId) echo 'selected'; ?>>
                  <?php echo htmlspecialchars($category['name']); ?>
                </option>
              <?php endwhile; ?>
            </select>
            <label for="capacity">Capacity</label>
            <input id="capacity" name="capacity" type="number" min="1" value="<?php echo htmlspecialchars($capacity); ?>" required />
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5" maxlength="2000" required><?php echo htmlspecialchars($description); ?></textarea>
            <button type="submit">Save changes</button>
            <p class="form-message" role="status"><?php echo htmlspecialchars($message); ?></p>
          </form>
        </section>
      <?php endif; ?>
    </main>
<?php include 'includes/footer.php'; ?>
