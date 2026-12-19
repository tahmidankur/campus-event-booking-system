<?php
include 'includes/db.php';

// Download one event as a calendar file (.ics) that Google Calendar, Outlook or Apple Calendar can open.
// e.g. event-ics.php?id=2
$eventId = (int) ($_GET['id'] ?? 0);

$sql = "SELECT events.*, venues.name AS venue
        FROM events
        JOIN venues ON events.venue_id = venues.id
        WHERE events.id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $eventId);
mysqli_stmt_execute($stmt);
$event = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$event) {
    header('Location: events.php');
    exit;
}

// Calendar text must escape commas, semicolons and new lines.
function icsText($text)
{
    return str_replace(["\\", ',', ';', "\r\n", "\n"], ["\\\\", '\\,', '\\;', '\\n', '\\n'], $text);
}

// The events table has a start time only, so the calendar entry lasts 2 hours.
$start = strtotime($event['event_date'] . ' ' . $event['event_time']);
$end = $start + 2 * 60 * 60;

header('Content-Type: text/calendar; charset=utf-8');
header('Content-Disposition: attachment; filename="campus-event-' . $event['id'] . '.ics"');

$lines = [
    'BEGIN:VCALENDAR',
    'VERSION:2.0',
    'PRODID:-//Campus Events//Booking System//EN',
    'BEGIN:VEVENT',
    'UID:event-' . $event['id'] . '@campus-events.local',
    'DTSTAMP:' . gmdate('Ymd\THis\Z'),
    'DTSTART:' . date('Ymd\THis', $start),
    'DTEND:' . date('Ymd\THis', $end),
    'SUMMARY:' . icsText($event['title']),
    'LOCATION:' . icsText($event['venue']),
    'DESCRIPTION:' . icsText($event['description']),
    'END:VEVENT',
    'END:VCALENDAR',
];
echo implode("\r\n", $lines) . "\r\n";
