<?php
declare(strict_types=1);
$envFile = dirname(__DIR__) . '/.env';

if (file_exists($envFile)) {
    $env = parse_ini_file($envFile);

    foreach ($env as $key => $value) {
        $_ENV[$key] = $value;
        putenv("$key=$value");
    }
}
final class Database
{
    private static $connection;

    private static function environmentValue(string $name)
    {
        $value = getenv($name);
        if ($value !== false) {
            return $value;
        }
        if (isset($_SERVER[$name])) {
            return (string) $_SERVER[$name];
        }
        if (isset($_ENV[$name])) {
            return (string) $_ENV[$name];
        }
        return false;
    }

    public static function connection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $host = self::environmentValue('DB_HOST');
        $name = self::environmentValue('DB_NAME');
        $user = self::environmentValue('DB_USER');
        $password = self::environmentValue('DB_PASSWORD');
        $port = self::environmentValue('DB_PORT');

        if ($host === false || $host === '') {
            $host = 'sql205.infinityfree.com';
        }
        if ($name === false || $name === '') {
            $name = 'if0_43659293_funeral_booking_db';
        }
        if ($user === false || $user === '') {
            $user = 'if0_43659293';
        }
        if ($port === false || $port === '') {
            $port = '3306';
        }
        $port = filter_var($port, FILTER_VALIDATE_INT, array(
            'options' => array('min_range' => 1, 'max_range' => 65535),
        ));
        if ($port === false) {
            throw new RuntimeException('Invalid DB_PORT. Set it to a valid MySQL port number.');
        }

        if ($name === false || $name === '' || $password === false) {
            throw new RuntimeException('Database configuration is incomplete. Set DB_HOST, DB_NAME, DB_USER, and DB_PASSWORD.');
        }

        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $host, $port, $name);
        self::$connection = new PDO($dsn, $user, $password, array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ));

        return self::$connection;
    }
}