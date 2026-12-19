<?php
include 'includes/db.php';

// 1. Which event to show, e.g. event-details.php?id=2
$eventId = (int) ($_GET['id'] ?? 0);
$message = '';

// 2. Load the event with its category and venue names.
$sql = "SELECT events.*, categories.name AS category, venues.name AS venue
        FROM events
        JOIN categories ON events.category_id = categories.id
        JOIN venues ON events.venue_id = venues.id
        WHERE events.id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $eventId);
mysqli_stmt_execute($stmt);
$event = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// 3. Save a new review when a logged-in user submits the review form.
if ($event && $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $rating = (int) ($_POST['rating'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');

    if ($rating < 1 || $rating > 5 || $comment == '') {
        $message = 'Please choose a rating from 1 to 5 stars and write a comment.';
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO event_reviews (event_id, user_id, rating, comment, created_by) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'iiiss', $eventId, $_SESSION['user_id'], $rating, $comment, $_SESSION['user_email']);
        mysqli_stmt_execute($stmt);

        // Reload the page so refreshing the browser does not save the review twice.
        header("Location: event-details.php?id=$eventId&reviewed=1#reviews");
        exit;
    }
}
if (isset($_GET['reviewed'])) {
    $message = 'Thanks! Your review has been posted.';
}

if ($event) {
    // 4. Count places already booked, to show how many are left.
    $stmt = mysqli_prepare($conn, "SELECT COALESCE(SUM(tickets), 0) AS booked FROM bookings WHERE event_id = ? AND status = 'Confirmed'");
    mysqli_stmt_bind_param($stmt, 'i', $eventId);
    mysqli_stmt_execute($stmt);
    $booked = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['booked'];
    $placesLeft = $event['capacity'] - $booked;
    $isPast = $event['event_date'] < date('Y-m-d');
    $canBook = $placesLeft > 0 && !$isPast;

    // 5. Places the logged-in user has already booked for this event.
    $myPlaces = 0;
    if (isset($_SESSION['user_id'])) {
        $stmt = mysqli_prepare($conn, "SELECT COALESCE(SUM(tickets), 0) AS mine FROM bookings WHERE event_id = ? AND user_id = ? AND status = 'Confirmed'");
        mysqli_stmt_bind_param($stmt, 'ii', $eventId, $_SESSION['user_id']);
        mysqli_stmt_execute($stmt);
        $myPlaces = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['mine'];
    }

    // 6. Load the reviews for this event, newest first, with the reviewer's name.
    $stmt = mysqli_prepare($conn, "SELECT event_reviews.*, users.full_name
                                   FROM event_reviews
                                   JOIN users ON event_reviews.user_id = users.id
                                   WHERE event_reviews.event_id = ?
                                   ORDER BY event_reviews.created_at DESC, event_reviews.id DESC");
    mysqli_stmt_bind_param($stmt, 'i', $eventId);
    mysqli_stmt_execute($stmt);
    $reviews = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

    // Average star rating (shown only when there are reviews).
    $average = 0;
    if (count($reviews) > 0) {
        $average = array_sum(array_column($reviews, 'rating')) / count($reviews);
    }
    $ink = categoryInk($event['category'], $event['category_id']);
}

$pageTitle = $event ? $event['title'] : 'Event not found';
include 'includes/header.php';
?>
    <main id="main">
      <a class="back-link" href="events.php"><?php echo icon('back'); ?>All events</a>

      <?php if (!$event): ?>
        <section class="empty">
          <?php echo icon('search'); ?>
          <h1>Event not found</h1>
          <p>This event does not exist or has been removed. Choose an event from the list.</p>
          <a class="button" href="events.php">Browse events</a>
        </section>
      <?php else: ?>
        <!-- The event header: title and date on the left, photo (or the category wristband) on the right -->
        <section class="detail-hero band-<?php echo $ink; ?><?php echo $event['image'] ? ' has-photo' : ''; ?>">
          <span class="card-band hero-band" aria-hidden="true"><span><?php echo e($event['category']); ?> · <?php echo eventNumber($event['id']); ?></span></span>
          <div class="hero-text">
            <p class="hero-top"><span class="cat-chip"><?php echo e($event['category']); ?></span><span class="soon"><?php echo relativeDay($event['event_date']); ?></span></p>
            <h1><?php echo e($event['title']); ?></h1>
            <p class="hero-meta">
              <span><?php echo icon('calendar'); ?><?php echo date('l j F Y', strtotime($event['event_date'])); ?></span>
              <span><?php echo icon('clock'); ?><?php echo date('g:i A', strtotime($event['event_time'])); ?></span>
              <span><?php echo icon('pin'); ?><?php echo e($event['venue']); ?></span>
            </p>
          </div>
          <?php if ($event['image']): ?>
            <div class="hero-art">
              <img src="<?php echo e($event['image']); ?>" alt="Feature photo for <?php echo e($event['title']); ?>" />
            </div>
          <?php endif; ?>
        </section>

        <div class="detail-layout">
          <div class="detail-body">
            <h2 class="sr-only">About this event</h2>
            <p class="lede"><?php echo nl2br(e($event['description'])); ?></p>


            <!-- Reviews from the event_reviews table -->
            <section id="reviews" aria-labelledby="reviews-heading">
              <div class="section-head"><h2 id="reviews-heading">Reviews</h2></div>
              <?php if (count($reviews) > 0): ?>
                <div class="rating-summary">
                  <span class="score"><?php echo number_format($average, 1); ?></span>
                  <div><?php echo stars($average); ?><p class="muted small" style="margin:4px 0 0"><?php echo count($reviews); ?> <?php echo count($reviews) == 1 ? 'review' : 'reviews'; ?></p></div>
                </div>
              <?php else: ?>
                <p class="muted">No reviews yet. Be the first to share what you think.</p>
              <?php endif; ?>

              <?php foreach ($reviews as $review): ?>
                <article class="review">
                  <div class="review-head">
                    <span class="avatar" aria-hidden="true"><?php echo e(initials($review['full_name'])); ?></span>
                    <strong><?php echo e($review['full_name']); ?></strong>
                    <?php echo stars($review['rating']); ?>
                    <time datetime="<?php echo date('Y-m-d', strtotime($review['created_at'])); ?>"><?php echo date('j M Y', strtotime($review['created_at'])); ?></time>
                  </div>
                  <p><?php echo nl2br(e($review['comment'])); ?></p>
                </article>
              <?php endforeach; ?>

              <?php if (isset($_SESSION['user_id'])): ?>
                <form class="panel" style="margin-top:28px" method="post" action="event-details.php?id=<?php echo $event['id']; ?>#reviews">
                  <h3>Leave a review</h3>
                  <!-- Star rating: radio buttons drawn as stars (5 first, because the row is reversed in CSS) -->
                  <fieldset class="star-wrap">
                    <legend>Your rating</legend>
                    <div class="star-input">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                      <input type="radio" id="rating-<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>" <?php if ($i == 5) echo 'checked'; ?> required />
                      <label for="rating-<?php echo $i; ?>"><?php echo icon('star'); ?><span class="sr-only"><?php echo $i; ?> star<?php if ($i > 1) echo 's'; ?></span></label>
                    <?php endfor; ?>
                    </div>
                  </fieldset>
                  <label for="comment">Comment</label>
                  <textarea id="comment" name="comment" rows="4" maxlength="500" placeholder="What did you think?" required></textarea>
                  <button type="submit"><?php echo icon('check'); ?>Post review</button>
                  <p class="form-message" role="status"><?php echo e($message); ?></p>
                </form>
              <?php else: ?>
                <p class="panel quiet" style="margin-top:28px"><a href="login.php">Log in</a> to leave a review.</p>
              <?php endif; ?>
            </section>
          </div>

          <!-- Booking box: places left, book button, calendar and share -->
          <aside class="booking-card band-<?php echo $ink; ?>" aria-label="Booking">
            <h2>Places</h2>
            <p class="big-left"><?php echo max(0, $placesLeft); ?></p>
            <p class="muted" style="margin:0">of <?php echo $event['capacity']; ?> places left · free admission</p>
            <span class="meter large<?php if ($placesLeft <= 0) echo ' full'; ?>" style="--fill: <?php echo fillPercent($booked, $event['capacity']); ?>%"></span>
            <p class="meter-label"><span><?php echo $booked; ?> booked</span><span><?php echo fillPercent($booked, $event['capacity']); ?>% full</span></p>

            <?php if ($myPlaces > 0): ?>
              <p class="you-booked"><?php echo icon('check'); ?>You have <?php echo $myPlaces; ?> <?php echo $myPlaces == 1 ? 'place' : 'places'; ?> booked.</p>
            <?php endif; ?>

            <?php if ($canBook): ?>
              <a class="button" href="book-event.php?event=<?php echo $event['id']; ?>"><?php echo icon('ticket'); ?><?php echo $myPlaces > 0 ? 'Book more places' : 'Book a place'; ?></a>
            <?php elseif ($isPast): ?>
              <p class="closed">This event has ended. Booking is closed.</p>
            <?php else: ?>
              <p class="closed">This event is fully booked.</p>
            <?php endif; ?>

            <div class="extra">
              <?php if (!$isPast): ?>
                <a class="button ghost small" href="event-ics.php?id=<?php echo $event['id']; ?>"><?php echo icon('download'); ?>Add to calendar</a>
              <?php endif; ?>
              <button class="ghost small" type="button" data-copy-link hidden><?php echo icon('link'); ?>Copy link</button>
            </div>
          </aside>
        </div>
      <?php endif; ?>
    </main>
<?php include 'includes/footer.php'; ?>
