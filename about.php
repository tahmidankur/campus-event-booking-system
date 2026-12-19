<?php
include 'includes/db.php';

$pageTitle = 'About';
include 'includes/header.php';
?>
    <main id="main">
      <div class="page-head">
        <h1>One place for campus events</h1>
        <p class="lede">Connecting students with life on campus: workshops, live performances, socials and sport, with free places you can book in seconds.</p>
      </div>

      <div class="about-hero">
        <div class="step band-violet"><span class="step-band" aria-hidden="true"></span><h2 class="step-title">Find</h2><p>Browse events by interest, date and venue, with live places left.</p></div>
        <div class="step band-orange"><span class="step-band" aria-hidden="true"></span><h2 class="step-title">Book</h2><p>Reserve free places and get a ticket with a barcode reference.</p></div>
        <div class="step band-teal"><span class="step-band" aria-hidden="true"></span><h2 class="step-title">Go</h2><p>Add it to your calendar, show up, and leave a review afterwards.</p></div>
      </div>

      <div class="columns-2">
        <section class="panel">
          <h2>For students</h2>
          <p>Browse events by interest, check the date and venue, and keep your reservations together on My bookings. Cancel with one click if your plans change.</p>
          <a class="text-link" href="register.php">Student registration <?php echo icon('arrow'); ?></a>
        </section>
        <section class="panel">
          <h2>For organisers</h2>
          <p>Administrators sign in to a dashboard with live booking and login figures. From there they create, edit and delete events, manage categories and venues, post announcements for the home page, read messages from the Contact page and change site settings such as the booking limit.</p>
          <a class="text-link" href="admin.php">Admin dashboard <?php echo icon('arrow'); ?></a>
        </section>
      </div>

      <section class="section" aria-labelledby="built-heading">
        <div class="section-head"><h2 id="built-heading">About this assignment</h2></div>
        <div class="two-col">
          <p class="lede" style="color:var(--ink)">This site is built with PHP and a MySQL database and runs on XAMPP. Accounts, events, bookings, reviews, announcements and messages are all saved in the database. PHP sessions remember who is logged in, and a cookie can remember your email on the login page.</p>
          <ul class="stack-list">
            <li><span>Server</span><span>PHP 8 on Apache (XAMPP)</span></li>
            <li><span>Database</span><span>MySQL / MariaDB, 10 tables</span></li>
            <li><span>Front end</span><span>HTML, CSS, a little JavaScript</span></li>
            <li><span>Typeface</span><span>Figtree (SIL Open Font License)</span></li>
          </ul>
        </div>
      </section>
    </main>
<?php include 'includes/footer.php'; ?>
