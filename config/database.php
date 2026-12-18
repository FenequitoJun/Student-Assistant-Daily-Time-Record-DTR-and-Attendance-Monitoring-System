<?php
declare(strict_types=1);

/*
 * XAMPP defaults:
 * Host: localhost
 * Database: student_assistant_dtr
 * Username: root
 * Password: (blank)
 *
 * Change these values if your local MySQL credentials differ.
 */
const DB_HOST = '127.0.0.1';
const DB_NAME = 'student_assistant_dtr';
const DB_USER = 'root';
const DB_PASS = '';

function getPDO(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        // attendance TIME values are stored as Philippine wall-clock time; keep SQL session functions aligned.
        $pdo->exec("SET time_zone = '+08:00'");
        date_default_timezone_set('Asia/Manila');
        return $pdo;
    } catch (PDOException $exception) {
        // Log detailed errors on the server; show a generic message to visitors.
        error_log('Database connection failed: ' . $exception->getMessage());
        throw new RuntimeException(
            'Could not connect to the database. Check config/database.php and confirm MySQL is running.'
        );
    }
}
