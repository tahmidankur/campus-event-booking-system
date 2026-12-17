<?php
// about.php - Information about the project. Anyone can open it.

// Start the session and connect to the database ($conn).
include 'includes/db.php';

// Part 3 (Shikhar): update the "About this assignment" text for the PHP + MySQL version.
// Page title for the browser tab, then print the shared <head> and menu.
$pageTitle = 'About';
include 'includes/header.php';
?>
    <!-- Page heading and short introduction -->
    <main id="main">
      <h1>About</h1>
      <p>Connecting students with life on campus.</p>
      <!-- Highlighted introduction with a link to the events -->
      <section class="welcome">
        <h2>One place for campus events</h2>
        <p>Discover workshops, live performances, and student gatherings. Review event information, reserve your places, and manage your bookings.</p><a class="button" href="events.php">Explore events</a>
      </section>
      <!-- Two cards side by side -->
      <div class="home-grid">
        <!-- Card for students -->
        <section class="panel">
          <h2>For students</h2>
          <p>Browse events by interest, check the date and venue, and keep your reservations together on My Bookings.</p><a href="register.php">Student registration</a>
        </section>
        <!-- Card for organisers -->
        <section class="panel">
          <h2>For organisers</h2>
          <p>Use the administrator preview to review the catalogue and create sample event listings.</p><a href="manage-events.php">Manage events</a>
        </section>
      </div>
      <!-- Assignment notes (text still to be updated, see the note above) -->
      <section class="panel">
        <h2>About this assignment</h2>
        <p>This 15-page frontend uses HTML, CSS, and JavaScript. Browser storage supports the profile, event, and booking demos. Authentication, email delivery, and shared database records require backend integration.</p>
      </section>
    </main>
<?php include 'includes/footer.php'; ?>
