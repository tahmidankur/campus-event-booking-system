<?php
// One PDO connection per request, created the first time db() is called.

function log_error(string $message): void
{
    $dir = __DIR__ . '/../logs';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    @file_put_contents($dir . '/app.log', date('Y-m-d H:i:s') . ' ' . $message . "\n", FILE_APPEND);
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $file = __DIR__ . '/../config.local.php';
    if (!is_file($file)) {
        http_response_code(500);
        exit('Setup needed: copy config.example.php to config.local.php and enter your database details.');
    }
    $c = require $file;

    try {
        $pdo = new PDO(
            "mysql:host={$c['host']};port={$c['port']};dbname={$c['dbname']};charset=utf8mb4",
            $c['user'],
            $c['password'],
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_TIMEOUT            => 5,
            ]
        );
        $pdo->exec('SET SESSION innodb_lock_wait_timeout = 5');
    } catch (PDOException $e) {
        // log the real reason, show the visitor a safe message
        log_error('DB connection failed: ' . $e->getMessage());
        http_response_code(500);
        exit('The site cannot reach its database right now. Please try again later.');
    }
    return $pdo;
}
