<?php
// Creates a new event, or edits one when ?id= is given.
require_once 'includes/bootstrap.php';
$pdo = db();
$user = require_admin();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$event = null;
$hasBookings = false;
if ($id) {
    $st = $pdo->prepare('SELECT * FROM events WHERE id = ?');
    $st->execute([$id]);
    $event = $st->fetch();
    if (!$event) {
        http_response_code(404);
        exit('Event not found.');
    }
    $st = $pdo->prepare('SELECT COUNT(*) FROM bookings WHERE event_id = ?');   // cancelled ones count too
    $st->execute([$id]);
    $hasBookings = (int) $st->fetchColumn() > 0;
}
$title = $event ? 'Edit Event' : 'Create Event';

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$venues = $pdo->query('SELECT id, name, max_seats FROM venues ORDER BY name')->fetchAll();
$venueMax = array_column($venues, 'max_seats', 'id');

$errors = [];
$f = [
    'title'       => $event['title'] ?? '',
    'date'        => $event ? date('Y-m-d', strtotime($event['starts_at'])) : '',
    'time'        => $event ? date('H:i', strtotime($event['starts_at'])) : '',
    'venue_id'    => $event['venue_id'] ?? '',
    'category_id' => $event['category_id'] ?? '',
    'seat_count'  => $event['seat_count'] ?? '',
    'description' => $event['description'] ?? '',
];

if (is_post()) {
    csrf_check();
    foreach (array_keys($f) as $k) {
        $f[$k] = post($k);
    }
    if ($hasBookings) {
        $f['seat_count'] = (string) $event['seat_count'];   // the seat layout is locked once bookings exist
    }
    $start = DateTime::createFromFormat('Y-m-d H:i', $f['date'] . ' ' . $f['time']);

    if ($f['title'] === '' || mb_strlen($f['title']) > 150) {
        $errors[] = 'Enter an event title (up to 150 characters).';
    }
    if (!$start || $start->format('Y-m-d H:i') !== $f['date'] . ' ' . $f['time']) {
        $errors[] = 'Enter a valid date and start time.';
    } elseif (!$event && $start <= new DateTime()) {
        $errors[] = 'The start time must be in the future.';
    }
    if (!isset($venueMax[(int) $f['venue_id']])) {
        $errors[] = 'Choose a venue.';
    }
    if (!in_array((int) $f['category_id'], array_column($categories, 'id'), true) || $f['category_id'] === '') {
        $errors[] = 'Choose a category.';
    }
    $seats = (int) $f['seat_count'];
    if (!ctype_digit($f['seat_count']) || $seats < 1) {
        $errors[] = 'Seat count must be a whole number of 1 or more.';
    } elseif (isset($venueMax[(int) $f['venue_id']]) && $seats > (int) $venueMax[(int) $f['venue_id']]) {
        $errors[] = 'That venue holds at most ' . (int) $venueMax[(int) $f['venue_id']] . ' seats.';
    }
    if ($f['description'] === '' || mb_strlen($f['description']) > 2000) {
        $errors[] = 'Enter a description (up to 2000 characters).';
    }

    if (!$errors) {
        $startsAt = $start->format('Y-m-d H:i:00');
        try {
            if ($event) {
                $pdo->prepare('UPDATE events SET title = ?, description = ?, category_id = ?, venue_id = ?, starts_at = ? WHERE id = ?')
                    ->execute([$f['title'], $f['description'], (int) $f['category_id'], (int) $f['venue_id'], $startsAt, $id]);
                if (!$hasBookings && $seats !== (int) $event['seat_count']) {
                    // no bookings yet, so the seat layout may change: rebuild the numbered seats
                    $pdo->beginTransaction();
                    $pdo->prepare('DELETE FROM event_seats WHERE event_id = ?')->execute([$id]);
                    $ins = $pdo->prepare('INSERT INTO event_seats (event_id, seat_number, created_by) VALUES (?, ?, ?)');
                    for ($n = 1; $n <= $seats; $n++) {
                        $ins->execute([$id, $n, $user['id']]);
                    }
                    $pdo->prepare('UPDATE events SET seat_count = ? WHERE id = ?')->execute([$seats, $id]);
                    $pdo->commit();
                }
                flash('success', 'Event updated.');
            } else {
                // the event and all its seats are saved together or not at all
                $pdo->beginTransaction();
                $pdo->prepare("INSERT INTO events (title, description, category_id, venue_id, starts_at, seat_count, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)")
                    ->execute([$f['title'], $f['description'], (int) $f['category_id'], (int) $f['venue_id'], $startsAt, $seats, $user['id']]);
                $newId = (int) $pdo->lastInsertId();
                $ins = $pdo->prepare('INSERT INTO event_seats (event_id, seat_number, created_by) VALUES (?, ?, ?)');
                for ($n = 1; $n <= $seats; $n++) {
                    $ins->execute([$newId, $n, $user['id']]);
                }
                $pdo->commit();
                flash('success', 'Event created with ' . $seats . ' numbered seats.');
            }
            redirect('manage-events.php');
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            log_error('save event: ' . $e->getMessage());
            $errors[] = 'The event could not be saved. Please try again.';
        }
    }
}

require 'includes/header.php';
require 'includes/admin_nav.php';
?>
<h1><?= e($title) ?></h1>
<p>Set the details and the number of numbered seats. The seat count cannot change once anyone has booked.</p>
<section class="panel form-panel">
  <?php foreach ($errors as $err): ?><p class="notice error" role="alert"><?= e($err) ?></p><?php endforeach; ?>
  <form method="post" action="create-event.php<?= $id ? '?id=' . $id : '' ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $id ?>" />
    <label for="title">Event title</label>
    <input id="title" name="title" type="text" maxlength="150" value="<?= e($f['title']) ?>" required />
    <label for="date">Event date</label>
    <input id="date" name="date" type="date" value="<?= e($f['date']) ?>" required />
    <label for="time">Start time</label>
    <input id="time" name="time" type="time" value="<?= e($f['time']) ?>" required />
    <label for="venue_id">Venue</label>
    <select id="venue_id" name="venue_id" required>
      <option value="">Choose a venue</option>
      <?php foreach ($venues as $v): ?><option value="<?= (int) $v['id'] ?>"<?= (int) $f['venue_id'] === (int) $v['id'] ? ' selected' : '' ?>><?= e($v['name']) ?> (up to <?= (int) $v['max_seats'] ?> seats)</option><?php endforeach; ?>
    </select>
    <label for="category_id">Category</label>
    <select id="category_id" name="category_id" required>
      <option value="">Choose a category</option>
      <?php foreach ($categories as $c): ?><option value="<?= (int) $c['id'] ?>"<?= (int) $f['category_id'] === (int) $c['id'] ? ' selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
    </select>
    <label for="seat_count">Number of seats</label>
    <input id="seat_count" name="seat_count" type="number" min="1" max="500" value="<?= e($f['seat_count']) ?>" <?= $hasBookings ? 'readonly' : '' ?> required />
    <?php if ($hasBookings): ?><p>Seats are locked because this event already has bookings.</p><?php endif; ?>
    <label for="description">Description</label>
    <textarea id="description" name="description" rows="5" maxlength="2000" required><?= e($f['description']) ?></textarea>
    <button type="submit"><?= $event ? 'Save changes' : 'Create event' ?></button>
  </form>
</section>
<?php require 'includes/footer.php'; ?>
