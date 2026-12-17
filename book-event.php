<?php
// book-event.php - Reserve places for an upcoming event.
// Only logged-in users can open it.

// Start the session and connect to the database ($conn).
include 'includes/db.php';
// Send visitors who are not logged in to the login page.
include 'includes/login-required.php';

// 1. Read the most places one booking may have from the admin_settings table (default 4).
$result = mysqli_query($conn, "SELECT setting_value FROM admin_settings WHERE setting_name = 'max_tickets_per_booking'");
$setting = mysqli_fetch_assoc($result);
$maxTickets = $setting ? (int) $setting['setting_value'] : 4;

// Error text shown under the form.
$message = '';
$selectedId = (int) ($_GET['event'] ?? 0);   // event chosen on the event details page

// 2. Handle the booking form.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // (int) turns the form values into whole numbers.
    $eventId = (int) $_POST['event_id'];
    $tickets = (int) $_POST['tickets'];
    // Keep the chosen event selected if the form is shown again.
    $selectedId = $eventId;

    // Find the event (only upcoming events can be booked).
    $stmt = mysqli_prepare($conn, "SELECT capacity FROM events WHERE id = ? AND event_date >= CURDATE()");
    // 'i' = the event id is an integer.
    mysqli_stmt_bind_param($stmt, 'i', $eventId);
    mysqli_stmt_execute($stmt);
    $event = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    // Count the places already booked for this event.
    $stmt = mysqli_prepare($conn, "SELECT COALESCE(SUM(tickets), 0) AS booked FROM bookings WHERE event_id = ? AND status = 'Confirmed'");
    mysqli_stmt_bind_param($stmt, 'i', $eventId);
    mysqli_stmt_execute($stmt);
    // COALESCE gives 0 (not empty) when there are no bookings yet.
    $booked = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['booked'];

    // Check the request before saving: valid event, allowed number, enough places.
    if (!$event) {
        $message = 'Please choose an upcoming event.';
    } elseif ($tickets < 1 || $tickets > $maxTickets) {
        $message = "You can book between 1 and $maxTickets places.";
    } elseif ($tickets > $event['capacity'] - $booked) {
        $message = 'Sorry, there are not enough places left. Places available: ' . ($event['capacity'] - $booked);
    } else {
        // Save the booking for the logged-in user.
        $stmt = mysqli_prepare($conn, "INSERT INTO bookings (user_id, event_id, tickets, created_by) VALUES (?, ?, ?, ?)");
        // 'iiis' = user id, event id, tickets (integers), email (string).
        mysqli_stmt_bind_param($stmt, 'iiis', $_SESSION['user_id'], $eventId, $tickets, $_SESSION['user_email']);
        mysqli_stmt_execute($stmt);

        // Go to the confirmation page for the new booking.
        // mysqli_insert_id gives the id of the row that was just inserted.
        $bookingId = mysqli_insert_id($conn);
        header("Location: booking-confirmation.php?id=$bookingId");
        exit;
    }
}

// 3. Upcoming events for the drop-down list.
$events = mysqli_query($conn, "SELECT id, title, event_date FROM events WHERE event_date >= CURDATE() ORDER BY event_date, event_time");

// Page title for the browser tab, then print the shared <head> and menu.
$pageTitle = 'Book Event';
include 'includes/header.php';
?>
    <!-- Booking form in a centred column -->
    <main id="main" class="centered-page">
      <h1>Book Event</h1>
      <p>Reserve your place. No payment is required.</p>
      <section class="panel form-panel">
        <!-- Show which account the booking will be saved under -->
        <p>Booking as <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong> (<?php echo htmlspecialchars($_SESSION['user_email']); ?>)</p>
        <!-- Sent back to this same page, where the PHP above handles it -->
        <form method="post" action="book-event.php">
          <label for="event_id">Event</label>
          <!-- Drop-down of upcoming events; the chosen one is pre-selected -->
          <select id="event_id" name="event_id" required>
            <?php while ($event = mysqli_fetch_assoc($events)): ?>
              <option value="<?php echo $event['id']; ?>" <?php if ($event['id'] == $selectedId) echo 'selected'; ?>>
                <?php echo htmlspecialchars($event['title']); ?> — <?php echo date('j M Y', strtotime($event['event_date'])); ?>
              </option>
            <?php endwhile; ?>
          </select>
          <label for="tickets">Number of places</label>
          <!-- min and max check in the browser; PHP checks again on the server -->
          <input id="tickets" name="tickets" type="number" min="1" max="<?php echo $maxTickets; ?>" value="1" required />
          <p>You may reserve up to <?php echo $maxTickets; ?> places per booking.</p>
          <button type="submit">Confirm booking</button>
          <!-- Error message from the server, if any -->
          <p class="form-message" role="status"><?php echo htmlspecialchars($message); ?></p>
        </form>
      </section>
    </main>
<?php include 'includes/footer.php'; ?>
