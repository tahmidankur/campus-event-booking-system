<?php
// event-details.php - Full information about one event.
// Shows places left and reviews. Logged-in users can also post a review.
// Anyone can open it.

// Start the session and connect to the database ($conn).
include 'includes/db.php';

// 1. Which event to show, e.g. event-details.php?id=2
$eventId = (int) ($_GET['id'] ?? 0);
// Text shown under the review form if something is wrong.
$message = '';

// 2. Load the event with its category and venue names.
$sql = "SELECT events.*, categories.name AS category, venues.name AS venue
        FROM events
        JOIN categories ON events.category_id = categories.id
        JOIN venues ON events.venue_id = venues.id
        WHERE events.id = ?";
$stmt = mysqli_prepare($conn, $sql);
// 'i' = the id is an integer.
mysqli_stmt_bind_param($stmt, 'i', $eventId);
mysqli_stmt_execute($stmt);
// null when no event has this id.
$event = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// 3. Save a new review when a logged-in user submits the review form.
if ($event && $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    // Read the form values; trim removes spaces at both ends.
    $rating = (int) $_POST['rating'];
    $comment = trim($_POST['comment']);

    if ($rating < 1 || $rating > 5 || $comment == '') {
        $message = 'Please choose a rating from 1 to 5 and write a comment.';
    } else {
        // Insert the review for this event and this user.
        $stmt = mysqli_prepare($conn, "INSERT INTO event_reviews (event_id, user_id, rating, comment, created_by) VALUES (?, ?, ?, ?, ?)");
        // 'iiiss' = event id, user id, rating (integers), comment, email (strings).
        mysqli_stmt_bind_param($stmt, 'iiiss', $eventId, $_SESSION['user_id'], $rating, $comment, $_SESSION['user_email']);
        mysqli_stmt_execute($stmt);

        // Reload the page so refreshing the browser does not save the review twice.
        header("Location: event-details.php?id=$eventId#reviews");
        exit;
    }
}

if ($event) {
    // 4. Count places already booked, to show how many are left.
    $stmt = mysqli_prepare($conn, "SELECT COALESCE(SUM(tickets), 0) AS booked FROM bookings WHERE event_id = ? AND status = 'Confirmed'");
    mysqli_stmt_bind_param($stmt, 'i', $eventId);
    mysqli_stmt_execute($stmt);
    $booked = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['booked'];
    // Places left = total capacity minus confirmed places.
    $placesLeft = $event['capacity'] - $booked;

    // 5. Load the reviews for this event, newest first, with the reviewer's name.
    $stmt = mysqli_prepare($conn, "SELECT event_reviews.*, users.full_name
                                   FROM event_reviews
                                   JOIN users ON event_reviews.user_id = users.id
                                   WHERE event_reviews.event_id = ?
                                   ORDER BY event_reviews.created_at DESC");
    mysqli_stmt_bind_param($stmt, 'i', $eventId);
    mysqli_stmt_execute($stmt);
    $reviews = mysqli_stmt_get_result($stmt);
}

// Page title for the browser tab, then print the shared <head> and menu.
$pageTitle = 'Event Details';
include 'includes/header.php';
?>
    <main id="main" class="centered-page">
      <h1>Event Details</h1>

      <!-- Wrong or missing id in the address bar -->
      <?php if (!$event): ?>
        <section class="panel">
          <h2>Event not found</h2>
          <p>This event does not exist. Choose an event from the list.</p>
        </section>
      <?php else: ?>
        <p>Explore the programme, venue, and booking information.</p>

        <!-- Event information -->
        <section class="panel">
          <!-- Category label -->
          <span class="status"><?php echo htmlspecialchars($event['category']); ?></span>
          <h2><?php echo htmlspecialchars($event['title']); ?></h2>
          <!-- Date written like "Monday 14 December 2026" and time like "10:00 AM" -->
          <p><?php echo date('l j F Y', strtotime($event['event_date'])); ?> at <?php echo date('g:i A', strtotime($event['event_time'])); ?></p>
          <p>Venue: <?php echo htmlspecialchars($event['venue']); ?></p>
          <!-- nl2br keeps line breaks; htmlspecialchars stops typed HTML from running -->
          <p><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
          <p>Capacity: <?php echo $event['capacity']; ?> places · <strong><?php echo $placesLeft; ?> places left</strong>. Free admission.</p>
          <!-- Only offer booking if places remain and the date has not passed -->
          <?php if ($placesLeft > 0 && $event['event_date'] >= date('Y-m-d')): ?>
            <a class="button" href="book-event.php?event=<?php echo $event['id']; ?>">Book this event</a>
          <?php else: ?>
            <p><strong>Booking is closed for this event.</strong></p>
          <?php endif; ?>
        </section>

        <!-- Reviews from the event_reviews table -->
        <section class="panel" id="reviews">
          <h2>Reviews</h2>
          <!-- Message when nobody has reviewed the event yet -->
          <?php if (mysqli_num_rows($reviews) == 0): ?>
            <p>No reviews yet.</p>
          <?php endif; ?>
          <!-- Loop through the reviews, newest first -->
          <?php while ($review = mysqli_fetch_assoc($reviews)): ?>
            <article class="review">
              <p><strong><?php echo htmlspecialchars($review['full_name']); ?></strong>
                <!-- Filled stars for the rating, empty stars for the rest (5 in total) -->
                <span aria-label="<?php echo $review['rating']; ?> out of 5 stars"><?php echo str_repeat('★', $review['rating']) . str_repeat('☆', 5 - $review['rating']); ?></span>
                <small><?php echo date('j M Y', strtotime($review['created_at'])); ?></small></p>
              <p><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
            </article>
          <?php endwhile; ?>

          <!-- The review form is only for logged-in users -->
          <?php if (isset($_SESSION['user_id'])): ?>
            <h3>Leave a review</h3>
            <form method="post" action="event-details.php?id=<?php echo $event['id']; ?>">
              <label for="rating">Rating</label>
              <!-- Rating from 5 (best) down to 1 -->
              <select id="rating" name="rating" required>
                <option value="5">5 - Excellent</option>
                <option value="4">4 - Good</option>
                <option value="3">3 - Average</option>
                <option value="2">2 - Poor</option>
                <option value="1">1 - Very poor</option>
              </select>
              <label for="comment">Comment</label>
              <!-- Written comment, limited to 500 characters in the browser -->
              <textarea id="comment" name="comment" rows="4" maxlength="500" required></textarea>
              <button type="submit">Post review</button>
              <p class="form-message" role="status"><?php echo htmlspecialchars($message); ?></p>
            </form>
          <?php else: ?>
            <p><a href="login.php">Log in</a> to leave a review.</p>
          <?php endif; ?>
        </section>
      <?php endif; ?>

      <!-- Return to the event list -->
      <a href="events.php">Back to all events</a>
    </main>
<?php include 'includes/footer.php'; ?>
