<?php
include 'includes/db.php';
include 'includes/admin-only.php';   // administrators only

$message = '';

// 1. Handle the two forms. The hidden "action" input says which one was sent.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // 1a. Add a new announcement.
    if ($_POST['action'] == 'add') {
        $title = trim($_POST['title']);
        $text = trim($_POST['message']);

        if ($title == '' || $text == '') {
            $message = 'Please enter a title and a message.';
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO announcements (title, message, created_by) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, 'sss', $title, $text, $_SESSION['user_email']);
            mysqli_stmt_execute($stmt);
            $message = 'Announcement added. It now shows on the home page.';
        }
    }

    // 1b. Delete an announcement.
    if ($_POST['action'] == 'delete') {
        $announcementId = (int) $_POST['announcement_id'];
        $stmt = mysqli_prepare($conn, "DELETE FROM announcements WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $announcementId);
        mysqli_stmt_execute($stmt);
        $message = 'Announcement deleted.';
    }
}

// 2. Load all announcements, newest first.
$announcements = mysqli_query($conn, "SELECT * FROM announcements ORDER BY created_at DESC, id DESC");

$pageTitle = 'Announcements';
include 'includes/header.php';
?>
    <main id="main">
      <?php include 'includes/admin-nav.php'; ?>
      <h1>Announcements</h1>
      <p>Post news for students. The latest 3 announcements are shown on the home page.</p>
      <p class="form-message" role="status"><?php echo htmlspecialchars($message); ?></p>

      <!-- All announcements from the announcements table -->
      <section class="panel">
        <div class="table-wrap">
          <table>
            <thead><tr><th>Date</th><th>Title</th><th>Message</th><th>Posted by</th><th>Actions</th></tr></thead>
            <tbody>
              <?php while ($announcement = mysqli_fetch_assoc($announcements)): ?>
                <tr>
                  <td><?php echo date('j M Y', strtotime($announcement['created_at'])); ?></td>
                  <td><?php echo htmlspecialchars($announcement['title']); ?></td>
                  <td class="long-text"><?php echo htmlspecialchars($announcement['message']); ?></td>
                  <td><?php echo htmlspecialchars($announcement['created_by']); ?></td>
                  <td>
                    <form method="post" action="admin-announcements.php" data-confirm="Delete this announcement?">
                      <input type="hidden" name="action" value="delete" />
                      <input type="hidden" name="announcement_id" value="<?php echo $announcement['id']; ?>" />
                      <button type="submit">Delete</button>
                    </form>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </section>

      <!-- Form to add an announcement -->
      <section class="panel form-panel">
        <h2>Add an announcement</h2>
        <form method="post" action="admin-announcements.php">
          <input type="hidden" name="action" value="add" />
          <label for="title">Title</label>
          <input id="title" name="title" type="text" maxlength="150" required />
          <label for="message">Message</label>
          <textarea id="message" name="message" rows="4" maxlength="2000" required></textarea>
          <button type="submit">Add announcement</button>
        </form>
      </section>
    </main>
<?php include 'includes/footer.php'; ?>
