<?php
require_once __DIR__ . '/../includes/bootstrap.php';
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit('Not found.');
}
if ($argc !== 3 || !filter_var($argv[1], FILTER_VALIDATE_EMAIL) || strlen($argv[2]) < 12) {
    fwrite(STDERR, "Usage: php admin/create-admin.php email@example.com 'long-unique-password'\nPassword must be at least 12 characters.\n");
    exit(1);
}
$statement = db()->prepare('INSERT INTO admins (email, password_hash) VALUES (:email, :password_hash)');
$statement->execute(array(':email' => $argv[1], ':password_hash' => password_hash($argv[2], PASSWORD_DEFAULT)));
fwrite(STDOUT, "Admin account created for " . $argv[1] . "\n");
