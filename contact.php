<?php
require_once 'includes/bootstrap.php';
$title = 'Contact';
$pdo = db();
$topics = ['Booking question', 'Event information', 'Account support', 'Accessibility request'];
$errors = [];
$old = ['full_name' => '', 'email' => '', 'topic' => $topics[0], 'message' => ''];

$me = current_user();
if ($me) {
    $st = $pdo->prepare('SELECT full_name, email FROM users WHERE id = ?');
    $st->execute([$me['id']]);
    $row = $st->fetch();
    $old['full_name'] = $row['full_name'];
    $old['email'] = $row['email'];
}

if (is_post()) {
    csrf_check();
    $old = ['full_name' => post('full_name'), 'email' => post('email'), 'topic' => post('subject'), 'message' => post('message')];
    if ($old['full_name'] === '' || mb_strlen($old['full_name']) > 100) {
        $errors[] = 'Enter your name.';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    if (!in_array($old['topic'], $topics, true)) {
        $errors[] = 'Choose a topic from the list.';
    }
    if ($old['message'] === '' || mb_strlen($old['message']) > 2000) {
        $errors[] = 'Write a message of up to 2000 characters.';
    }
    if (!$errors) {
        $pdo->prepare('INSERT INTO contact_messages (full_name, email, topic, message, created_by) VALUES (?, ?, ?, ?, ?)')
            ->execute([$old['full_name'], $old['email'], $old['topic'], $old['message'], $me['id'] ?? 1]);
        flash('success', 'Thanks, your message was sent to the campus events team.');
        redirect('contact.php');
    }
}

$narrow = true;
require 'includes/header.php';
?>
<h1>Contact</h1>
<p>Send a question to the campus events team.</p>
<section class="panel form-panel">
  <?php foreach ($errors as $err): ?><p class="notice error" role="alert"><?= e($err) ?></p><?php endforeach; ?>
  <form method="post" action="contact.php">
    <?= csrf_field() ?>
    <label for="full_name">Your name</label>
    <input id="full_name" name="full_name" type="text" autocomplete="name" maxlength="100" value="<?= e($old['full_name']) ?>" required />
    <label for="email">Your email</label>
    <input id="email" name="email" type="email" autocomplete="email" value="<?= e($old['email']) ?>" required />
    <label for="subject">Topic</label>
    <select id="subject" name="subject">
      <?php foreach ($topics as $t): ?><option<?= $old['topic'] === $t ? ' selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?>
    </select>
    <label for="message">Message</label>
    <textarea id="message" name="message" rows="6" maxlength="2000" required><?= e($old['message']) ?></textarea>
    <button type="submit">Send message</button>
  </form>
</section>
<section class="panel">
  <h2>Common questions</h2>
  <details><summary>How do I cancel a reservation?</summary><p>Open My Bookings and select Cancel booking beside the reservation. You can cancel until the event starts, and your seat becomes free for someone else.</p></details>
  <details><summary>Do I need an account to book?</summary><p>You can browse events without one, but you must register and log in before choosing a seat.</p></details>
  <details><summary>Can I request accessibility support?</summary><p>Choose Accessibility request in the form above and the team will reply.</p></details>
</section>
<?php require 'includes/footer.php'; ?>
