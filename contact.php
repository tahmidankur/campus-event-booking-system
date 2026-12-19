<?php
include 'includes/db.php';

$message = '';

// Pre-fill the name and email from the session when the user is logged in.
$fullName = $_SESSION['user_name'] ?? '';
$email = $_SESSION['user_email'] ?? '';
$subject = '';
$text = '';

// 1. Save the message when the form is submitted.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullName = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $text = trim($_POST['message']);

    if ($fullName == '' || $email == '' || $subject == '' || $text == '') {
        $message = 'Please fill in every field.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
    } else {
        // created_by = the user's email if logged in, otherwise 'guest'.
        $createdBy = $_SESSION['user_email'] ?? 'guest';

        $stmt = mysqli_prepare($conn, "INSERT INTO contact_messages (full_name, email, subject, message, created_by) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'sssss', $fullName, $email, $subject, $text, $createdBy);
        mysqli_stmt_execute($stmt);

        $message = 'Thank you. Your message has been sent to the events team.';
        $subject = '';
        $text = '';   // empty the message box after sending
    }
}

$pageTitle = 'Contact';
include 'includes/header.php';
?>
    <main id="main">
      <div class="page-head">
        <h1>Talk to the events team</h1>
        <p class="lede">Questions about a booking, an event or accessibility? Send a message and an administrator will read it.</p>
      </div>
      <div class="two-col">
        <section class="form-panel" aria-label="Contact form">
          <form method="post" action="contact.php">
            <div class="field-row">
              <div>
                <label for="full_name">Your name</label>
                <input id="full_name" name="full_name" type="text" maxlength="100" autocomplete="name" value="<?php echo e($fullName); ?>" required />
              </div>
              <div>
                <label for="email">Your email</label>
                <input id="email" name="email" type="email" maxlength="150" autocomplete="email" value="<?php echo e($email); ?>" required />
              </div>
            </div>
            <label for="subject">Topic</label>
            <select id="subject" name="subject">
              <?php foreach (['Booking question', 'Event information', 'Account support', 'Accessibility request'] as $topic): ?>
                <option <?php if ($subject == $topic) echo 'selected'; ?>><?php echo $topic; ?></option>
              <?php endforeach; ?>
            </select>
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="6" required maxlength="2000"><?php echo e($text); ?></textarea>
            <button type="submit"><?php echo icon('mail'); ?>Send message</button>
            <p class="form-message" role="status"><?php echo e($message); ?></p>
          </form>
        </section>
        <section class="faq" aria-labelledby="faq-heading">
          <div class="section-head"><h2 id="faq-heading">Common questions</h2></div>
          <details><summary>How do I cancel a reservation?<?php echo icon('plus'); ?></summary><p>Open My bookings and choose Cancel booking on the ticket. The places go back to other students straight away.</p></details>
          <details><summary>Where is my booking stored?<?php echo icon('plus'); ?></summary><p>Your bookings are saved in our database and linked to your account, so you can see them on My bookings from any device after logging in.</p></details>
          <details><summary>Do I need to print my ticket?<?php echo icon('plus'); ?></summary><p>No. You can show the ticket on your phone, or print it from the ticket page. Each ticket has a reference like CB-12.</p></details>
          <details><summary>Can I request accessibility support?<?php echo icon('plus'); ?></summary><p>Yes. Choose Accessibility request as the topic and describe what you need. The events team reads every message.</p></details>
        </section>
      </div>
    </main>
<?php include 'includes/footer.php'; ?>
