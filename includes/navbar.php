
<?php
require_once __DIR__ . '/auth.php';

$navUser = currentUser();
?>

<nav class="campus-nav" aria-label="Primary">
    <div class="wrap nav-inner">

        <a class="brand" href="/">
            <span aria-hidden="true">◎</span>
            CampusFind
        </a>

        <button
            class="menu"
            type="button"
            hidden
            aria-controls="links"
            aria-expanded="false"
        >
            ☰ Menu
        </button>

        <div id="links" class="nav-links">

            <a class="nav-link" href="/items/index.php">
                Browse Items
            </a>

            <?php if ($navUser && $navUser['role'] === 'student'): ?>

                <a class="nav-link" href="/lost/create.php">Report Lost</a>
                <a class="nav-link" href="/found/create.php">Report Found</a>
                <a class="nav-link" href="/dashboard/index.php">Dashboard</a>
                <a class="nav-link" href="/claims/index.php">My Claims</a>
                <a class="nav-account" href="/auth/account.php">My Account</a>

            <?php elseif ($navUser && $navUser['role'] === 'admin'): ?>

                <a class="nav-link" href="/admin/index.php">Admin Dashboard</a>
                <a class="nav-link" href="/admin/claims.php">Review Claims</a>
                <a class="nav-account" href="/auth/account.php">My Account</a>

            <?php else: ?>

                <a class="nav-link" href="/auth/login.php">Login</a>
                <a class="nav-account" href="/auth/register.php">Register</a>

            <?php endif; ?>

        </div>
    </div>
</nav>
