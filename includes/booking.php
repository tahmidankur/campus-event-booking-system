<?php
// Booking logic. Every function here is one short SERIALIZABLE transaction.
// Locks are always taken in the same order: event row, then seat row, then booking row.
// That order stops two requests from waiting on each other (deadlock).

function tx_fail(PDO $pdo, string $message): array
{
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    return ['ok' => false, 'error' => $message];
}

function tx_error(PDO $pdo, PDOException $e, string $where): array
{
    // any database error, deadlock or lock timeout: undo everything and log the details
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    log_error($where . ' failed: ' . $e->getMessage());
    return ['ok' => false, 'error' => 'That could not be completed. Please try again.'];
}

// Returns ['ok' => true, 'reference' => 'A1B2C3D4'] or ['ok' => false, 'error' => '...']
function book_seat(PDO $pdo, int $userId, int $eventId, int $seatId): array
{
    try {
        $pdo->exec('SET TRANSACTION ISOLATION LEVEL SERIALIZABLE');
        $pdo->beginTransaction();

        // 1. lock the event
        $st = $pdo->prepare('SELECT status, starts_at > NOW() AS upcoming FROM events WHERE id = ? FOR UPDATE');
        $st->execute([$eventId]);
        $event = $st->fetch();
        if (!$event || $event['status'] !== 'open' || !$event['upcoming']) {
            return tx_fail($pdo, 'This event is not open for booking.');
        }

        // 2. lock the seat
        $st = $pdo->prepare('SELECT current_booking_id FROM event_seats WHERE id = ? AND event_id = ? FOR UPDATE');
        $st->execute([$seatId, $eventId]);
        $seat = $st->fetch();
        if (!$seat) {
            return tx_fail($pdo, 'That seat does not exist.');
        }
        if ($seat['current_booking_id'] !== null) {
            return tx_fail($pdo, 'Sorry, that seat was just taken. Please pick another seat.');
        }

        // 3. one active booking per student per event
        $st = $pdo->prepare("SELECT id FROM bookings WHERE user_id = ? AND event_id = ? AND status = 'active'");
        $st->execute([$userId, $eventId]);
        if ($st->fetch()) {
            return tx_fail($pdo, 'You already have a seat for this event.');
        }

        // 4. save the booking and mark the seat as taken
        $reference = strtoupper(bin2hex(random_bytes(4)));
        $pdo->prepare('INSERT INTO bookings (reference, user_id, event_id, seat_id, created_by) VALUES (?, ?, ?, ?, ?)')
            ->execute([$reference, $userId, $eventId, $seatId, $userId]);
        $bookingId = (int) $pdo->lastInsertId();
        $pdo->prepare('UPDATE event_seats SET current_booking_id = ? WHERE id = ?')
            ->execute([$bookingId, $seatId]);

        $pdo->commit();
        return ['ok' => true, 'reference' => $reference];
    } catch (PDOException $e) {
        return tx_error($pdo, $e, 'book_seat');
    }
}

// A student can cancel their own booking; an admin can cancel any booking.
function cancel_booking(PDO $pdo, int $userId, int $bookingId, bool $isAdmin = false): array
{
    try {
        // find which event and seat to lock (plain read, no lock yet)
        $st = $pdo->prepare('SELECT event_id, seat_id FROM bookings WHERE id = ?');
        $st->execute([$bookingId]);
        $ids = $st->fetch();
        if (!$ids) {
            return ['ok' => false, 'error' => 'Booking not found.'];
        }

        $pdo->exec('SET TRANSACTION ISOLATION LEVEL SERIALIZABLE');
        $pdo->beginTransaction();

        $st = $pdo->prepare('SELECT starts_at > NOW() AS upcoming FROM events WHERE id = ? FOR UPDATE');
        $st->execute([$ids['event_id']]);
        $event = $st->fetch();

        $pdo->prepare('SELECT id FROM event_seats WHERE id = ? FOR UPDATE')->execute([$ids['seat_id']]);

        $st = $pdo->prepare('SELECT user_id, status FROM bookings WHERE id = ? FOR UPDATE');
        $st->execute([$bookingId]);
        $b = $st->fetch();

        if (!$b || (!$isAdmin && (int) $b['user_id'] !== $userId)) {
            return tx_fail($pdo, 'Booking not found.');
        }
        if ($b['status'] !== 'active') {
            return tx_fail($pdo, 'This booking is already cancelled.');
        }
        if (!$isAdmin && !$event['upcoming']) {
            return tx_fail($pdo, 'This event has already started, so the booking cannot be cancelled.');
        }

        $pdo->prepare("UPDATE bookings SET status = 'cancelled', cancelled_at = NOW() WHERE id = ?")->execute([$bookingId]);
        $pdo->prepare('UPDATE event_seats SET current_booking_id = NULL WHERE id = ?')->execute([$ids['seat_id']]);

        $pdo->commit();
        return ['ok' => true];
    } catch (PDOException $e) {
        return tx_error($pdo, $e, 'cancel_booking');
    }
}

// Admin cancels a whole event: the event, all its active bookings and its seats change together.
function cancel_event(PDO $pdo, int $eventId): array
{
    try {
        $pdo->exec('SET TRANSACTION ISOLATION LEVEL SERIALIZABLE');
        $pdo->beginTransaction();

        $st = $pdo->prepare('SELECT status FROM events WHERE id = ? FOR UPDATE');
        $st->execute([$eventId]);
        $event = $st->fetch();
        if (!$event) {
            return tx_fail($pdo, 'Event not found.');
        }
        if ($event['status'] === 'cancelled') {
            return tx_fail($pdo, 'This event is already cancelled.');
        }

        $pdo->prepare("UPDATE events SET status = 'cancelled' WHERE id = ?")->execute([$eventId]);
        $pdo->prepare("UPDATE bookings SET status = 'cancelled', cancelled_at = NOW() WHERE event_id = ? AND status = 'active'")->execute([$eventId]);
        $pdo->prepare('UPDATE event_seats SET current_booking_id = NULL WHERE event_id = ?')->execute([$eventId]);

        $pdo->commit();
        return ['ok' => true];
    } catch (PDOException $e) {
        return tx_error($pdo, $e, 'cancel_event');
    }
}
