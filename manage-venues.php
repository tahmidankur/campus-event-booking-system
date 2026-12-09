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
include 'includes/header.php';
?>
    <main id="main">
      <?php include 'includes/admin-nav.php'; ?>
      <h1>Venues</h1>
      <p>Add or delete campus venues. A venue that is used by an event cannot be deleted.</p>
      <p class="form-message" role="status"><?php echo htmlspecialchars($message); ?></p>

      <!-- All venues from the venues table -->
      <section class="panel">
        <div class="table-wrap">
          <table>
            <thead><tr><th>Venue</th><th>Capacity</th><th>Events</th><th>Added by</th><th>Actions</th></tr></thead>
            <tbody>
              <?php while ($venue = mysqli_fetch_assoc($venues)): ?>
                <tr>
                  <td><?php echo htmlspecialchars($venue['name']); ?></td>
                  <td><?php echo $venue['capacity']; ?></td>
                  <td><?php echo $venue['event_count']; ?></td>
                  <td><?php echo htmlspecialchars($venue['created_by']); ?></td>
                  <td>
                    <form method="post" action="manage-venues.php" data-confirm="Delete this venue?">
                      <input type="hidden" name="action" value="delete" />
                      <input type="hidden" name="venue_id" value="<?php echo $venue['id']; ?>" />
                      <button type="submit">Delete</button>
                    </form>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </section>

      <!-- Form to add a venue -->
      <section class="panel form-panel">
        <h2>Add a venue</h2>
        <form method="post" action="manage-venues.php">
          <input type="hidden" name="action" value="add" />
          <label for="name">Venue name</label>
          <input id="name" name="name" type="text" maxlength="100" required />
          <label for="capacity">Capacity</label>
          <input id="capacity" name="capacity" type="number" min="1" max="100000" required />
          <button type="submit">Add venue</button>
        </form>
      </section>
    </main>
<?php include 'includes/footer.php'; ?>
