<?php
include 'includes/db.php';
include 'includes/admin-only.php';   // administrators only

$message = '';

// 1. Delete a contact message when its Delete button is pressed.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $messageId = (int) $_POST['message_id'];
    $stmt = mysqli_prepare($conn, "DELETE FROM contact_messages WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $messageId);
    mysqli_stmt_execute($stmt);
    $message = 'Message deleted.';
}

// 2. Load all contact messages, newest first.
$contactMessages = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY created_at DESC, id DESC");

$pageTitle = 'Messages';
include 'includes/header.php';
?>
    <main id="main">
      <?php include 'includes/admin-nav.php'; ?>
      <h1>Messages</h1>
      <p>Questions sent through the Contact page, newest first.</p>
      <p class="form-message" role="status"><?php echo htmlspecialchars($message); ?></p>

      <section class="panel">
        <?php if (mysqli_num_rows($contactMessages) == 0): ?>
          <p>No messages yet.</p>
        <?php else: ?>
          <div class="table-wrap">
            <table>
              <thead><tr><th>Date</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Actions</th></tr></thead>
              <tbody>
                <?php while ($row = mysqli_fetch_assoc($contactMessages)): ?>
                  <tr>
                    <td><?php echo date('j M Y, g:i A', strtotime($row['created_at'])); ?></td>
                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><a href="mailto:<?php echo htmlspecialchars($row['email']); ?>"><?php echo htmlspecialchars($row['email']); ?></a></td>
                    <td><?php echo htmlspecialchars($row['subject']); ?></td>
                    <td class="long-text"><?php echo htmlspecialchars($row['message']); ?></td>
                    <td>
                      <form method="post" action="admin-messages.php" data-confirm="Delete this message?">
                        <input type="hidden" name="message_id" value="<?php echo $row['id']; ?>" />
                        <button type="submit">Delete</button>
                      </form>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </section>
    </main>
<?php include 'includes/footer.php'; ?>
