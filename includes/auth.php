<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

ini_set('display_errors', '0');

set_exception_handler(static function (Throwable $error): void {
    error_log((string) $error);

    http_response_code(503);
    exit('Authentication is temporarily unavailable. Please try again later.');
});

startSecureSession();

header('Cache-Control: no-store');

function currentUser(): ?array
{
    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    $user = queryDb(
        'SELECT id, full_name, role FROM users WHERE id = ?',
        [$_SESSION['user_id']]
    )->fetch();

    if (!$user || $user['role'] !== ($_SESSION['role'] ?? null)) {
        $_SESSION = [];
        return null;
    }

    return $user;
}

function isLoggedIn(): bool
{
    return currentUser() !== null;
}

function authRedirect(string $path): void
{
    header('Location: ' . $path, true, 303);
    exit;
}

function requireLogin(): array
{
    $user = currentUser();

    if (!$user) {
        authRedirect('/auth/login.php');
    }

    return $user;
}

function requireAdmin(): array
{
    $user = requireLogin();

    requireUser('admin');

    return $user;
}

function requireStudent(): array
{
    $user = requireLogin();

    requireUser('student');

    return $user;
}

function dashboard(string $role): void
{
    $path = $role === 'admin'
        ? '/admin/index.php'
        : '/dashboard/index.php';

    authRedirect(
        is_file(__DIR__ . '/../public' . $path)
            ? $path
            : '/auth/account.php'
    );
}

// Reserve an attempt before expensive verification.
function loginLimit(string $key, int $limit, bool $reset = false): bool
{
    $dir = __DIR__ . '/../storage/auth-limits';

    if (!is_dir($dir) && !@mkdir($dir, 0700, true) && !is_dir($dir)) {
        throw new RuntimeException('Unable to create authentication limits directory.');
    }

    $handle = fopen(
        $dir . '/' . hash('sha256', $key) . '.log',
        'c+'
    );

    if (!$handle || !flock($handle, LOCK_EX)) {
        if ($handle) {
            fclose($handle);
        }

        throw new RuntimeException('Unable to access authentication limits file.');
    }

    try {
        $attempts = array_filter(
            explode(',', stream_get_contents($handle)),
            static fn($time) => (int) $time > time() - 600
        );

        if (!$reset && count($attempts) >= $limit) {
            return false;
        }

        $data = $reset
            ? ''
            : implode(',', [...$attempts, time()]);

        rewind($handle);

        if (
            !ftruncate($handle, 0) ||
            fwrite($handle, $data) !== strlen($data) ||
            !fflush($handle)
        ) {
            throw new RuntimeException('Unable to save authentication attempt.');
        }

        return true;
    } finally {
        flock($handle, LOCK_UN);
        fclose($handle);
    }
}
