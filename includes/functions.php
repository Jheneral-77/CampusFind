<?php
declare(strict_types=1);

function db(): PDO
{
    static $pdo;
    if (!$pdo) {
        $c = require __DIR__ . '/../config/database.php';
        $dsn = "mysql:host={$c['host']};port={$c['port']};dbname={$c['name']};charset=utf8mb4";
        $pdo = new PDO($dsn, $c['user'], $c['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec("SET time_zone = '+00:00'");
    }
    return $pdo;
}

function queryDb(string $sql, array $params = []): PDOStatement
{
    $statement = db()->prepare($sql);
    $statement->execute($params);
    return $statement;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}


function requiredText(mixed $value, int $limit): string
{
    $text = is_string($value) ? trim($value) : '';

    if (
        $text === '' ||
        !preg_match('//u', $text) ||
        mb_strlen($text, 'UTF-8') > $limit
    ) {
        throw new InvalidArgumentException(
            'Enter valid text within the character limit.'
        );
    }

    return $text;
}

function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $local = empty($_SERVER['HTTPS']) && in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'], true)
        && PHP_SAPI === 'cli-server';
    if (!session_start([
        'use_strict_mode' => 1, 'use_only_cookies' => 1,
        'cookie_secure' => !$local, 'cookie_httponly' => true,
        'cookie_samesite' => 'Lax', 'cookie_path' => '/',
    ])) {
        throw new RuntimeException('Session unavailable');
    }
    if (isset($_SESSION['user_id'])) {
        $timeout = max(1, (int) (getenv('CAMPUSFIND_IDLE_SECONDS') ?: 1800));
        if (time() - ($_SESSION['active_at'] ?? 0) >= $timeout) {
            $_SESSION = [];
            if (!session_regenerate_id(true)) {
                throw new RuntimeException('Session unavailable');
            }
            $_SESSION['notice'] = 'Your session expired. Please sign in again.';
        } else {
            $_SESSION['active_at'] = time();
        }
    }
}

function csrfToken(): string
{
    startSecureSession();
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function requireCsrf(): void
{
    $token = $_POST['csrf'] ?? null;
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST'
        || !is_string($token) || !hash_equals(csrfToken(), $token)) {
        http_response_code(403);
        exit('Invalid request');
    }
}

function requireUser(?string $role = null): int
{
    startSecureSession();
    $id = $_SESSION['user_id'] ?? null;
    $current = $_SESSION['role'] ?? null;
    if (!is_int($id) || $id < 1 || !in_array($current, ['student', 'admin'], true)
        || ($role !== null && $current !== $role)) {
        http_response_code(403);
        exit('Access denied');
    }
    return $id;
}
