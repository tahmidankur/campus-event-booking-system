<?php
include 'includes/db.php';

$pageTitle = 'About';
include 'includes/header.php';
?>
    <main id="main"><h1>About</h1><p>Connecting students with life on campus.</p><section class="welcome"><h2>One place for campus events</h2><p>Discover workshops, live performances, and student gatherings. Review event information, reserve your places, and manage your bookings.</p><a class="button" href="events.php">Explore events</a></section><div class="home-grid"><section class="panel"><h2>For students</h2><p>Browse events by interest, check the date and venue, and keep your reservations together on My Bookings.</p><a href="register.php">Student registration</a></section><section class="panel"><h2>For organisers</h2><p>Administrators sign in to a dashboard with live booking and login figures. From there they create, edit and delete events, manage categories and venues, post announcements for the home page, read messages from the Contact page and change site settings such as the booking limit.</p><a href="admin.php">Admin dashboard</a></section></div><section class="panel"><h2>About this assignment</h2><p>This site is built with PHP and a MySQL database and runs on XAMPP. Accounts, events, bookings, reviews, announcements and messages are all saved in the database. PHP sessions remember who is logged in, and a cookie can remember your email on the login page.</p></section></main>
<?php include 'includes/footer.php'; ?>
