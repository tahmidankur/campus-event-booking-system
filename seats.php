<?php
// JSON list of an event's seats. assets/app.js calls this to refresh availability.
require_once 'includes/bootstrap.php';
header('Content-Type: application/json');

$st = db()->prepare('SELECT id, seat_number, current_booking_id IS NOT NULL AS taken FROM event_seats WHERE event_id = ? ORDER BY seat_number');
$st->execute([(int) ($_GET['event_id'] ?? 0)]);
$seats = [];
foreach ($st as $row) {
    $seats[] = ['id' => (int) $row['id'], 'number' => (int) $row['seat_number'], 'taken' => (bool) $row['taken']];
}
echo json_encode(['seats' => $seats]);
