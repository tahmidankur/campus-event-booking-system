<?php
require_once 'includes/bootstrap.php';
$title = 'About';
require 'includes/header.php';
?>
<h1>About</h1>
<p>Connecting students with life on campus.</p>
<section class="welcome"><h2>One place for campus events</h2><p>Discover workshops, live performances, and student gatherings. Review event information, choose a numbered seat, and manage your bookings.</p><a class="button" href="events.php">Explore events</a></section>
<div class="home-grid">
  <section class="panel"><h2>For students</h2><p>Browse events by interest, check the date and venue, pick your seat and keep your reservations together on My Bookings.</p><a href="register.php">Student registration</a></section>
  <section class="panel"><h2>For organisers</h2><p>Administrators create events, set up numbered seats, see who is attending and cancel events when plans change.</p><a href="login.php">Administrator login</a></section>
</div>
<section class="panel"><h2>About this project</h2><p>This is a COMP3540 group project built with PHP, MySQL, HTML, CSS and JavaScript. A seat can only be booked by one student: booking runs as a database transaction that locks the seat, so two students cannot take it at the same moment.</p></section>
<?php require 'includes/footer.php'; ?>
