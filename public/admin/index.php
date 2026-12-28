<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';

$admin = requireAdmin();

$pageTitle = 'Admin Dashboard | CampusFind';

$stats = queryDb(
    "SELECT
        (SELECT COUNT(*) FROM users) AS total_users,
        (SELECT COUNT(*) FROM items) AS total_items,
        (SELECT COUNT(*) FROM claims WHERE status = 'pending') AS pending_claims,
        (SELECT COUNT(*) FROM claims WHERE status = 'approved') AS approved_claims
    "
)->fetch(PDO::FETCH_ASSOC);

require __DIR__ . '/../../includes/header.php';
?>

<section class="container py-5">

    <h1 class="fw-bold mb-2">Admin Dashboard</h1>

    <p class="text-muted mb-4">
        Welcome, <?= htmlspecialchars($admin['full_name'], ENT_QUOTES, 'UTF-8') ?>.
        Manage CampusFind users, reports and ownership claims.
    </p>

    <div class="row g-4">

        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 text-muted">Total Users</h2>
                    <p class="display-5 fw-bold">
                        <?= (int) $stats['total_users'] ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 text-muted">Total Items</h2>
                    <p class="display-5 fw-bold">
                        <?= (int) $stats['total_items'] ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 text-muted">Pending Claims</h2>
                    <p class="display-5 fw-bold text-warning">
                        <?= (int) $stats['pending_claims'] ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 text-muted">Approved Claims</h2>
                    <p class="display-5 fw-bold text-success">
                        <?= (int) $stats['approved_claims'] ?>
                    </p>
                </div>
            </div>
        </div>

    </div>

    <div class="card shadow-sm mt-5">
        <div class="card-body">
            <h2 class="h4 fw-bold">Claim Management</h2>

            <p class="text-muted">
                Review ownership claims submitted by students.
            </p>

            <a href="/admin/claims.php" class="btn btn-primary">
                Review Claims
            </a>
        </div>
    </div>

</section>

<?php require __DIR__ . '/../../includes/footer.php'; ?>