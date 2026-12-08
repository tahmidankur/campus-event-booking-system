<?php
include 'includes/db.php';
include 'includes/admin-only.php';   // administrators only

// Part 3 (teammate): load the categories and venues tables into the drop-downs
// (category_id, venue_id) and INSERT into events with created_by = $_SESSION['user_email'].
$pageTitle = 'Create Event';
include 'includes/header.php';
?>
    <main id="main" class="centered-page"><nav class="section-nav" aria-label="Administrator navigation"><a href="admin.php">Overview</a><a href="manage-events.php">Manage events</a><a href="create-event.php" aria-current="page">Create event</a></nav><h1>Create Event</h1><p>Add an event to the local demo catalogue. This prototype does not publish to a server.</p><section class="panel form-panel"><form data-form="create-event" method="post" action="#"><label for="title">Event title</label><input id="title" name="title" type="text" maxlength="100" required /><label for="date">Event date</label><input id="date" name="date" type="date"  required /><label for="time">Start time</label><input id="time" name="time" type="time"  required /><label for="venue">Venue</label><input id="venue" name="venue" type="text" maxlength="100" required /><label for="category">Category</label><select id="category" name="category"><option>Academic</option><option>Music</option><option>Social</option><option>Sport</option></select><label for="capacity">Capacity</label><input id="capacity" name="capacity" type="number" min="1" max="10000" required /><label for="description">Description</label><textarea id="description" name="description" rows="5" maxlength="2000" required></textarea><button type="submit">Save demo event</button><p class="form-message" role="status"></p></form></section></main>
<?php include 'includes/footer.php'; ?>
