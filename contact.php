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
    <main id="main" class="centered-page">
      <h1>Contact</h1>
      <p>Send a question to the campus events team. An administrator will read your message.</p>
      <section class="panel form-panel">
        <form method="post" action="contact.php">
          <label for="full_name">Your name</label>
          <input id="full_name" name="full_name" type="text" maxlength="100" autocomplete="name" value="<?php echo htmlspecialchars($fullName); ?>" required />
          <label for="email">Your email</label>
          <input id="email" name="email" type="email" maxlength="150" autocomplete="email" value="<?php echo htmlspecialchars($email); ?>" required />
          <label for="subject">Topic</label>
          <select id="subject" name="subject">
            <option <?php if ($subject == 'Booking question') echo 'selected'; ?>>Booking question</option>
            <option <?php if ($subject == 'Event information') echo 'selected'; ?>>Event information</option>
            <option <?php if ($subject == 'Account support') echo 'selected'; ?>>Account support</option>
            <option <?php if ($subject == 'Accessibility request') echo 'selected'; ?>>Accessibility request</option>
          </select>
          <label for="message">Message</label>
          <textarea id="message" name="message" rows="6" required maxlength="2000"><?php echo htmlspecialchars($text); ?></textarea>
          <button type="submit">Send message</button>
          <p class="form-message" role="status"><?php echo htmlspecialchars($message); ?></p>
        </form>
      </section>
      <section class="panel">
        <h2>Common questions</h2>
        <details><summary>How do I cancel a reservation?</summary><p>Open My Bookings and select Cancel booking beside the reservation.</p></details>
        <details><summary>Where is my booking stored?</summary><p>Your bookings are saved in our database and linked to your account, so you can see them on My Bookings from any device after logging in.</p></details>
        <details><summary>Can I request accessibility support?</summary><p>Yes. Choose Accessibility request as the topic above and describe what you need. The events team reads every message.</p></details>
      </section>
    </main>
<?php include 'includes/footer.php'; ?>
