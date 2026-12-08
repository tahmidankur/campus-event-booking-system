<?php
include 'includes/db.php';

// Part 3 (teammate): save this form into the contact_messages table
// (change action="#" to action="contact.php"; created_by = the user's email, or 'guest').
// Also update the FAQ answer that says bookings are stored in the browser.
$pageTitle = 'Contact';
include 'includes/header.php';
?>
    <main id="main" class="centered-page"><h1>Contact</h1><p>Send a question to the campus events team using the demonstration form.</p><section class="panel form-panel"><form data-form="contact" method="post" action="#"><label for="full_name">Your name</label><input id="full_name" name="full_name" type="text" autocomplete="name" required /><label for="email">Your email</label><input id="email" name="email" type="email" autocomplete="email" required /><label for="subject">Topic</label><select id="subject" name="subject"><option>Booking question</option><option>Event information</option><option>Account support</option><option>Accessibility request</option></select><label for="message">Message</label><textarea id="message" name="message" rows="6" required maxlength="2000"></textarea><button type="submit">Validate message</button><p class="form-message" role="status"></p></form></section><section class="panel"><h2>Common questions</h2><details><summary>How do I cancel a reservation?</summary><p>Open My Bookings and select Cancel booking beside the reservation.</p></details><details><summary>Where is my booking stored?</summary><p>Demo bookings are saved only in this browser. They are not real event reservations.</p></details><details><summary>Can I request accessibility support?</summary><p>Select Accessibility request above to preview the enquiry form. This demo does not deliver messages.</p></details></section></main>
<?php include 'includes/footer.php'; ?>
