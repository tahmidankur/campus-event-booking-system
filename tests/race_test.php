<?php
// Key test: two students try to book the same seat at the same moment.
// Exactly one must succeed. Usage: php tests/race_test.php
// Reset the data first: run sql/schema.sql and then sql/sample_data.sql

$eventId = 4;   // "Intro to Web Development Workshop" has no bookings in the sample data
$seat = 7;
$students = [3, 4, 5];   // Alex, Jordan and Sam all go for the same seat

$procs = [];
foreach ($students as $userId) {
    $cmd = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__DIR__ . '/book_once.php') . " $userId $eventId $seat";
    $procs[] = popen($cmd, 'r');   // all of them start before we read any output
}

$ok = 0;
foreach ($procs as $p) {
    $line = trim((string) stream_get_contents($p));
    pclose($p);
    echo $line . "\n";
    if (str_starts_with($line, 'OK')) {
        $ok++;
    }
}

echo $ok === 1 ? "PASS: exactly one booking succeeded.\n" : "FAIL: $ok bookings succeeded.\n";
exit($ok === 1 ? 0 : 1);
