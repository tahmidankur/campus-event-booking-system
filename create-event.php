<?php
include 'includes/db.php';
include 'includes/admin-only.php';   // administrators only
include 'includes/upload-image.php';

$message = '';

// Empty values for the form the first time it is shown.
$title = '';
$description = '';
$categoryId = 0;
$venueId = 0;
$eventDate = '';
$eventTime = '';
$capacity = '';

// 1. Save the new event when the form is submitted.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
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
    } elseif (($image = saveEventImage('image', $message)) === false) {
        
    } else {
        $image = $image == '' ? null : $image;   // no photo chosen = NULL in the database
        // Save the event. created_by = the logged-in admin's email.
        $stmt = mysqli_prepare($conn, "INSERT INTO events (title, description, category_id, venue_id, event_date, event_time, capacity, image, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'ssiississ', $title, $description, $categoryId, $venueId, $eventDate, $eventTime, $capacity, $image, $_SESSION['user_email']);
        mysqli_stmt_execute($stmt);

        // Go back to the events list.
        header('Location: manage-events.php?created=1');
        exit;
    }
}

// 2. Categories and venues for the drop-down lists.
$categories = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name");
$venues = mysqli_query($conn, "SELECT id, name, capacity FROM venues ORDER BY name");

$pageTitle = 'Create Event';
$bodyClass = 'admin';
include 'includes/header.php';
?>
    <main id="main">
      <?php include 'includes/admin-nav.php'; ?>
      <div class="page-head">
        <h1>Create event</h1>
        <p class="lede">Add a new event. It appears on the Events page straight away.</p>
      </div>
      <section class="form-panel" style="max-width:820px">
        <form method="post" action="create-event.php" enctype="multipart/form-data">
            <label for="title">Event title</label>
            <input id="title" name="title" type="text" maxlength="150" value="<?php echo e($title); ?>" required />
            <div class="field-row">
              <div>
                <label for="event_date">Event date</label>
                <input id="event_date" name="event_date" type="date" value="<?php echo e($eventDate); ?>" required />
              </div>
              <div>
                <label for="event_time">Start time</label>
                <input id="event_time" name="event_time" type="time" value="<?php echo e($eventTime); ?>" required />
              </div>
            </div>
            <div class="field-row">
              <div>
                <label for="venue_id">Venue</label>
                <select id="venue_id" name="venue_id" required>
                  <?php while ($venue = mysqli_fetch_assoc($venues)): ?>
                    <option value="<?php echo $venue['id']; ?>" <?php if ($venue['id'] == $venueId) echo 'selected'; ?>><?php echo e($venue['name']); ?> (<?php echo $venue['capacity']; ?> places)</option>
                  <?php endwhile; ?>
                </select>
              </div>
              <div>
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                  <?php while ($category = mysqli_fetch_assoc($categories)): ?>
                    <option value="<?php echo $category['id']; ?>" <?php if ($category['id'] == $categoryId) echo 'selected'; ?>><?php echo e($category['name']); ?></option>
                  <?php endwhile; ?>
                </select>
              </div>
            </div>
            <label for="capacity">Capacity</label>
            <input id="capacity" name="capacity" type="number" min="1" value="<?php echo e($capacity); ?>" required />
            <p class="field-hint">Cannot be more than the venue holds.</p>
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5" maxlength="2000" required><?php echo e($description); ?></textarea>
            <label for="image">Feature photo (optional)</label>
            <div class="preview-slot"><img class="image-preview" id="image-preview" alt="Preview of the chosen photo" /></div>
            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp,image/gif" data-preview="image-preview" />
            <p class="field-hint">JPG, PNG, WEBP or GIF. A wide (landscape) photo looks best.</p>
            <button type="submit"><?php echo icon('plus'); ?>Create event</button>
            <p class="form-message" role="status"><?php echo e($message); ?></p>
        </form>
      </section>
    </main>
<?php include 'includes/footer.php'; ?>
