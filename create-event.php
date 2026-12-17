<?php
// create-event.php - Administrator form for adding an event.
// Only administrators can open it. The form does not save anything yet.

// Start the session and connect to the database ($conn).
include 'includes/db.php';
include 'includes/admin-only.php';   // administrators only

// Part 3 (Shikhar): load the categories and venues tables into the drop-downs
// (category_id, venue_id) and INSERT into events with created_by = $_SESSION['user_email'].
// Page title for the browser tab, then print the shared <head> and menu.
$pageTitle = 'Create Event';
include 'includes/header.php';
?>
    <main id="main" class="centered-page">
      <!-- Links between the three administrator pages -->
      <nav class="section-nav" aria-label="Administrator navigation">
        <a href="admin.php">Overview</a>
        <a href="manage-events.php">Manage events</a>
        <a href="create-event.php" aria-current="page">Create event</a>
      </nav>
      <h1>Create Event</h1>
      <p>Add an event to the local demo catalogue. This prototype does not publish to a server.</p>
      <section class="panel form-panel">
        <!-- action="#" is a placeholder until the event is saved to the database -->
        <form data-form="create-event" method="post" action="#">
          <!-- Event name -->
          <label for="title">Event title</label>
          <input id="title" name="title" type="text" maxlength="100" required />
          <!-- When it happens -->
          <label for="date">Event date</label>
          <input id="date" name="date" type="date"  required />
          <label for="time">Start time</label>
          <input id="time" name="time" type="time"  required />
          <!-- Where it happens (free text for now) -->
          <label for="venue">Venue</label>
          <input id="venue" name="venue" type="text" maxlength="100" required />
          <!-- Type of event (fixed list for now) -->
          <label for="category">Category</label>
          <select id="category" name="category">
            <option>Academic</option>
            <option>Music</option>
            <option>Social</option>
            <option>Sport</option>
          </select>
          <!-- Maximum number of places -->
          <label for="capacity">Capacity</label>
          <input id="capacity" name="capacity" type="number" min="1" max="10000" required />
          <!-- Text shown on the event details page -->
          <label for="description">Description</label>
          <textarea id="description" name="description" rows="5" maxlength="2000" required></textarea>
          <!-- Submit button and space for a status message -->
          <button type="submit">Save demo event</button>
          <p class="form-message" role="status"></p>
        </form>
      </section>
    </main>
<?php include 'includes/footer.php'; ?>
