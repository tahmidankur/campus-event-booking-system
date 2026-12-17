<?php
// manage-events.php - Administrator list of events.
// Only administrators can open it. The table is not filled from the database yet.

// Start the session and connect to the database ($conn).
include 'includes/db.php';
include 'includes/admin-only.php';   // administrators only

// Part 3 (Shikhar): fill the table with rows from the events table (JOIN venues),
// plus edit/delete. Deleting an event also deletes its bookings and reviews (ON DELETE CASCADE).
// Page title for the browser tab, then print the shared <head> and menu.
$pageTitle = 'Manage Events';
include 'includes/header.php';
?>
    <main id="main">
      <!-- Links between the three administrator pages -->
      <nav class="section-nav" aria-label="Administrator navigation">
        <a href="admin.php">Overview</a>
        <a href="manage-events.php" aria-current="page">Manage events</a>
        <a href="create-event.php">Create event</a>
      </nav>
      <h1>Manage Events</h1>
      <p>Review sample events and events you create in this browser. This is a public administrator design preview.</p>
      <!-- Button to add a new event -->
      <p><a class="button" href="create-event.php">Create event</a></p>
      <section class="panel">
        <!-- The wrapper lets the table scroll sideways on small screens -->
        <div class="table-wrap">
          <table>
            <caption>Campus event catalogue</caption>
            <!-- Column headings -->
            <thead>
              <tr>
                <th>Event</th><th>Date</th><th>Venue</th><th>Capacity</th><th>Details</th>
              </tr>
            </thead>
            <!-- Empty for now: event rows will be added here -->
            <tbody id="manage-event-rows">
            </tbody>
          </table>
        </div>
      </section>
    </main>
<?php include 'includes/footer.php'; ?>
