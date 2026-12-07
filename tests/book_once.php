<?php
// Tries to book one seat from the command line.
// Usage: php tests/book_once.php <user_id> <event_id> <seat_number>
require __DIR__ . '/../includes/bootstrap.php';

[, $userId, $eventId, $seatNumber] = $argv;
$st = db()->prepare('SELECT id FROM event_seats WHERE event_id = ? AND seat_number = ?');
$st->execute([(int) $eventId, (int) $seatNumber]);
$seatId = (int) $st->fetchColumn();

$result = book_seat(db(), (int) $userId, (int) $eventId, $seatId);
echo ($result['ok'] ? 'OK   ' . $result['reference'] : 'FAIL ' . $result['error']) . "\n";
