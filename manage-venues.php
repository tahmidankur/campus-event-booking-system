<?php
include 'includes/db.php';
include 'includes/admin-only.php';   // administrators only

$message = '';

// 1. Handle the two forms. The hidden "action" input says which one was sent.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // 1a. Add a new venue.
    if ($_POST['action'] == 'add') {
        $name = trim($_POST['name']);
        $capacity = (int) $_POST['capacity'];

        // The name must be unique, so look for it first.
        $stmt = mysqli_prepare($conn, "SELECT id FROM venues WHERE name = ?");
        mysqli_stmt_bind_param($stmt, 's', $name);
        mysqli_stmt_execute($stmt);
        $existing = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($name == '') {
            $message = 'Please enter a venue name.';
        } elseif ($capacity < 1 || $capacity > 100000) {
            $message = 'Capacity must be between 1 and 100000.';
        } elseif ($existing) {
            $message = 'A venue called "' . $name . '" already exists.';
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO venues (name, capacity, created_by) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, 'sis', $name, $capacity, $_SESSION['user_email']);
            mysqli_stmt_execute($stmt);
            $message = 'Venue added.';
        }
    }

    // 1b. Delete a venue, but only if no event uses it.
    if ($_POST['action'] == 'delete') {
        $venueId = (int) $_POST['venue_id'];

        $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM events WHERE venue_id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $venueId);
        mysqli_stmt_execute($stmt);
        $used = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];

        if ($used > 0) {
            $message = "This venue is used by $used events, so it can't be deleted.";
        } else {
            $stmt = mysqli_prepare($conn, "DELETE FROM venues WHERE id = ?");
            mysqli_stmt_bind_param($stmt, 'i', $venueId);
            mysqli_stmt_execute($stmt);
            $message = 'Venue deleted.';
        }
    }
}

// 2. Load all venues with how many events use each one.
$sql = "SELECT venues.*,
          (SELECT COUNT(*) FROM events WHERE events.venue_id = venues.id) AS event_count
        FROM venues
        ORDER BY venues.name";
$venues = mysqli_query($conn, $sql);

$pageTitle = 'Venues';
$bodyClass = 'admin';
include 'includes/header.php';
?>
    <main id="main">
      <?php include 'includes/admin-nav.php'; ?>
      <div class="page-head">
        <h1>Venues</h1>
        <p class="lede">Campus venues and how many people they hold. A venue used by an event cannot be deleted.</p>
      </div>
      <p class="form-message page-message" role="status"><?php echo e($message); ?></p>

      <div class="admin-split">
        <!-- All venues from the venues table -->
        <div class="table-wrap">
          <table>
            <thead><tr><th>Venue</th><th>Capacity</th><th>Events</th><th>Added by</th><th><span class="sr-only">Actions</span></th></tr></thead>
            <tbody>
              <?php while ($venue = mysqli_fetch_assoc($venues)): ?>
                <tr>
                  <td><strong><?php echo e($venue['name']); ?></strong></td>
                  <td><?php echo number_format($venue['capacity']); ?></td>
                  <td><?php echo $venue['event_count']; ?></td>
                  <td class="muted"><?php echo e($venue['created_by']); ?></td>
                  <td>
                    <div class="row-actions">
                      <form method="post" action="manage-venues.php" data-confirm="The venue “<?php echo e($venue['name']); ?>” will be deleted." data-confirm-title="Delete this venue?">
                        <input type="hidden" name="action" value="delete" />
                        <input type="hidden" name="venue_id" value="<?php echo $venue['id']; ?>" />
                        <button type="submit" title="<?php echo $venue['event_count'] > 0 ? 'In use by events, so it cannot be deleted' : 'Delete'; ?>" aria-label="Delete <?php echo e($venue['name']); ?>" <?php if ($venue['event_count'] > 0) echo 'disabled'; ?>><?php echo icon('trash'); ?></button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>

        <!-- Form to add a venue -->
        <section class="form-panel">
          <h2>Add a venue</h2>
          <form method="post" action="manage-venues.php">
            <input type="hidden" name="action" value="add" />
            <label for="name">Venue name</label>
            <input id="name" name="name" type="text" maxlength="100" placeholder="e.g. Library Atrium" required />
            <label for="capacity">Capacity</label>
            <input id="capacity" name="capacity" type="number" min="1" max="100000" required />
            <button type="submit"><?php echo icon('plus'); ?>Add venue</button>
          </form>
        </section>
      </div>
    </main>
<?php include 'includes/footer.php'; ?>
