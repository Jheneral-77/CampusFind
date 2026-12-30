<?php
require_once __DIR__ . '/auth.php';
if ($user = currentUser()) {
    dashboard($user['role']);
}
$notice = $_SESSION['notice'] ?? '';
unset($_SESSION['notice']);
$name = $email = '';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();
    $field = static fn($key) => is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
    $name = trim($field('full_name'));
    $email = strtolower(trim($field('email')));
    $password = $field('password');
    if ($register && (!$name || !mb_check_encoding($name, 'UTF-8') ||
        mb_strlen($name, 'UTF-8') > 120 || preg_match('/[\p{Cc}]|^\s+$/u', $name))) {
        $errors['full_name'] = 'Enter your full name (up to 120 characters).';
    }
    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }
    $length = mb_strlen($password, 'UTF-8');
    if (!$length || $length > 256 || !mb_check_encoding($password, 'UTF-8') || str_contains($password, "\0")) {
        $errors['password'] = 'Enter a valid password of up to 256 characters.';
    } elseif ($register && ($length < 15 || preg_match('/^\s+$/u', $password))) {
        $errors['password'] = 'Use at least 15 characters, including a non-space character.';
    }
    if ($register && (!$field('confirm_password') || $password !== $field('confirm_password'))) {
        $errors['confirm_password'] = 'Enter matching passwords.';
    }

    try {
        if (!$errors && $register) {
            $hash = password_hash($password, PASSWORD_ARGON2ID);
            queryDb("INSERT INTO users (full_name,email,password_hash,role) VALUES (?,?,?,'student')",
                [$name, $email, $hash]);
            $_SESSION['notice'] = 'Account created. Sign in to continue.';
            authRedirect('/auth/login.php');
        } elseif (!$errors) {
            $ip = $_SERVER['REMOTE_ADDR'];
            $key = $ip . ':' . $email;
            if (!loginLimit($ip, 40) || !loginLimit($key, 5)) {
                http_response_code(429);
                $errors['form'] = 'Too many attempts. Try again in 10 minutes.';
            } else {
                $row = queryDb('SELECT id, role, password_hash FROM users WHERE email = ?', [$email])->fetch();
                $valid = $row ? password_verify($password, $row['password_hash']) : false;
                if (!$row) {
                    password_hash($password, PASSWORD_ARGON2ID);
                }
                if ($valid && in_array($row['role'], ['student', 'admin'], true)) {
                    loginLimit($key, 5, true);
                    if (!session_regenerate_id(true)) {
                        throw new RuntimeException();
                    }
                    $_SESSION = ['user_id' => (int) $row['id'], 'role' => $row['role'], 'active_at' => time()];
                    dashboard($row['role']);
                }
                $errors['form'] = 'Incorrect email or password.';
            }
        }
    } catch (PDOException $error) {
        if ($register && ($error->errorInfo[1] ?? null) === 1062) {
            $errors['email'] = 'This email is already registered. Please sign in.';
        } else {
            http_response_code(503);
            $errors['form'] = 'Account service unavailable. Please try again later.';
        }
    }
}
$title = $register ? 'Create account' : 'Welcome back';
require __DIR__ . '/auth-layout.php';
$fields = ['email' => 'Email address', 'password' => 'Password'];
if ($register) {
    $fields = ['full_name' => 'Full name'] + $fields + ['confirm_password' => 'Confirm password'];
}
?>
<p class="kicker">CampusFind &nbsp; / &nbsp; <?= $register ? 'Registration' : 'Sign in' ?></p>
<h1><?= $title ?></h1>
<p><?= $register ? 'Join your campus lost and found.' : 'Sign in to your CampusFind account.' ?></p>
<?php if ($notice): ?><p class="notice" role="status"><?= e($notice) ?></p><?php endif ?>
<?php if ($errors): ?><p class="error" role="alert"><?= e($errors['form'] ?? 'Please check the highlighted fields.') ?></p><?php endif ?>
<form method="post" novalidate>
<input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<?php foreach ($fields as $id => $label):
    $secret = str_contains($id, 'password');
    $hint = $register && $id === 'password';
    $type = $secret ? 'password' : ($id === 'email' ? 'email' : 'text');
    $auto = $secret ? ($register ? 'new-password' : 'current-password') : ($id === 'email' ? 'username' : 'name');
?>
<label for="<?= $id ?>"><?= $label ?></label>
<div class="control">
<svg aria-hidden="true"><use href="#icon-<?= $type ?>"/></svg>
<input id="<?= $id ?>" name="<?= $id ?>" type="<?= $type ?>" autocomplete="<?= $auto ?>" required
    <?php if (!$secret): ?>value="<?= e($id === 'email' ? $email : $name) ?>"<?php endif ?>
    aria-invalid="<?= isset($errors[$id]) ? 'true' : 'false' ?>"
    aria-describedby="<?= $id ?>-error<?= $hint ? ' policy' : '' ?>">
<?php if ($secret): ?>
<button type="button" hidden aria-controls="<?= $id ?>" aria-label="Show <?= strtolower($label) ?>">
    <svg viewBox="0 0 24 24" aria-hidden="true">
        <path d="M2 12Q12 -3 22 12Q12 27 2 12Z"/>
        <circle cx="12" cy="12" r="3"/>
        <path class="slash" d="M3 3L21 21"/>
    </svg>
</button>
<?php endif ?>
</div>
<small class="error" id="<?= $id ?>-error"><?= e($errors[$id] ?? '') ?></small>
<?php if ($hint): ?><small id="policy" aria-live="polite">Use 15–256 characters. Spaces are welcome.</small><?php endif ?>
<?php endforeach ?>
<button class="primary"><?= $register ? 'Create Account' : 'Sign In' ?> <span aria-hidden="true">→</span></button>
</form>
<p class="switch"><?= $register ? 'Already have an account? <a href="/auth/login.php">Sign in</a>' : 'Don’t have an account? <a href="/auth/register.php">Create account</a>' ?></p>
</section></main></body></html>
