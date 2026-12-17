<?php
// contact.php - Contact form and common questions. Anyone can open it.
// The form does not save anything yet.

// Start the session and connect to the database ($conn).
include 'includes/db.php';

// Part 3 (Shikhar): save this form into the contact_messages table
// (change action="#" to action="contact.php"; created_by = the user's email, or 'guest').
// Also update the FAQ answer that says bookings are stored in the browser.
// Page title for the browser tab, then print the shared <head> and menu.
$pageTitle = 'Contact';
include 'includes/header.php';
?>
    <main id="main" class="centered-page">
      <h1>Contact</h1>
      <p>Send a question to the campus events team using the demonstration form.</p>
      <!-- Contact form -->
      <section class="panel form-panel">
        <!-- action="#" is a placeholder until the form is saved to the database -->
        <form data-form="contact" method="post" action="#">
          <!-- Who is asking -->
          <label for="full_name">Your name</label>
          <input id="full_name" name="full_name" type="text" autocomplete="name" required />
          <label for="email">Your email</label>
          <input id="email" name="email" type="email" autocomplete="email" required />
          <!-- Topic of the question -->
          <label for="subject">Topic</label>
          <select id="subject" name="subject">
            <option>Booking question</option>
            <option>Event information</option>
            <option>Account support</option>
            <option>Accessibility request</option>
          </select>
          <!-- The question itself, up to 2000 characters -->
          <label for="message">Message</label>
          <textarea id="message" name="message" rows="6" required maxlength="2000"></textarea>
          <button type="submit">Validate message</button>
          <!-- Space for a status message -->
          <p class="form-message" role="status"></p>
        </form>
      </section>
      <!-- Frequently asked questions: click a question to open its answer -->
      <section class="panel">
        <h2>Common questions</h2>
        <details>
          <summary>How do I cancel a reservation?</summary>
          <p>Open My Bookings and select Cancel booking beside the reservation.</p>
        </details>
        <details>
          <summary>Where is my booking stored?</summary>
          <p>Demo bookings are saved only in this browser. They are not real event reservations.</p>
        </details>
        <details>
          <summary>Can I request accessibility support?</summary>
          <p>Select Accessibility request above to preview the enquiry form. This demo does not deliver messages.</p>
        </details>
      </section>
    </main>
<?php include 'includes/footer.php'; ?>
