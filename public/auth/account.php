<?php
require_once __DIR__ . '/../../includes/auth.php';
$user = requireLogin();
$title = 'Signed in';
require __DIR__ . '/../../includes/auth-layout.php';
?>
<p class="kicker">Signed in</p>
<h1>Welcome, <?= e($user['full_name']) ?></h1>
<p>Your <?= e($user['role']) ?> account is active. Your dashboard is coming soon.</p>
<form method="post" action="/auth/logout.php">
<input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<button class="primary">Sign out</button>
</form>
</section></main></body></html>
