<?php
include 'includes/db.php';
include 'includes/admin-only.php';   // administrators only

// Part 3 (teammate): fill the table with rows from the events table (JOIN venues),
// plus edit/delete. Deleting an event also deletes its bookings and reviews (ON DELETE CASCADE).
$pageTitle = 'Manage Events';
include 'includes/header.php';
?>
    <main id="main"><nav class="section-nav" aria-label="Administrator navigation"><a href="admin.php">Overview</a><a href="manage-events.php" aria-current="page">Manage events</a><a href="create-event.php">Create event</a></nav><h1>Manage Events</h1><p>Review sample events and events you create in this browser. This is a public administrator design preview.</p><p><a class="button" href="create-event.php">Create event</a></p><section class="panel"><div class="table-wrap"><table><caption>Campus event catalogue</caption><thead><tr><th>Event</th><th>Date</th><th>Venue</th><th>Capacity</th><th>Details</th></tr></thead><tbody id="manage-event-rows"></tbody></table></div></section></main>
<?php include 'includes/footer.php'; ?>
