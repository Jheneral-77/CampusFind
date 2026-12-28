<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';

// Only authenticated students can access this page.
$user = requireStudent();

$pageTitle = 'CampusFind | Student Dashboard';

// Get the student's report statistics.
$totalReports = (int) queryDb(
    'SELECT COUNT(*) FROM items WHERE user_id = ?',
    [$user['id']]
)->fetchColumn();

$lostItems = (int) queryDb(
    "SELECT COUNT(*) FROM items WHERE user_id = ? AND item_type = 'lost'",
    [$user['id']]
)->fetchColumn();

$foundItems = (int) queryDb(
    "SELECT COUNT(*) FROM items WHERE user_id = ? AND item_type = 'found'",
    [$user['id']]
)->fetchColumn();

$pendingClaims = (int) queryDb(
    "SELECT COUNT(*) FROM claims WHERE claimant_id = ? AND status = 'pending'",
    [$user['id']]
)->fetchColumn();

$returnedItems = (int) queryDb(
    "SELECT COUNT(*) FROM items WHERE user_id = ? AND status = 'returned'",
    [$user['id']]
)->fetchColumn();

// Get the student's five most recent reports.
$recentReports = queryDb(
    'SELECT id, title, category, location, item_type, status, item_date
     FROM items
     WHERE user_id = ?
     ORDER BY created_at DESC
     LIMIT 5',
    [$user['id']]
)->fetchAll();

require __DIR__ . '/../../includes/header.php';
?>

<section class="container py-5">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <p class="text-primary fw-semibold mb-1">STUDENT DASHBOARD</p>
            <h1 class="fw-bold">Welcome, <?= e($user['full_name']) ?>!</h1>
            <p class="text-secondary mb-0">
                Here's an overview of your CampusFind activity.
            </p>
        </div>

        <form method="post" action="/auth/logout.php">
            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
            <button type="submit" class="btn btn-outline-danger">
                Sign out
            </button>
        </form>
    </div>

    <div class="row g-3 mb-5">

        <div class="col-12 col-sm-6 col-lg">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <p class="text-secondary mb-2">My Reports</p>
                    <h2 class="fw-bold"><?= $totalReports ?></h2>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <p class="text-secondary mb-2">Lost Items</p>
                    <h2 class="fw-bold text-danger"><?= $lostItems ?></h2>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <p class="text-secondary mb-2">Found Items</p>
                    <h2 class="fw-bold text-success"><?= $foundItems ?></h2>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <p class="text-secondary mb-2">Pending Claims</p>
                    <h2 class="fw-bold text-warning"><?= $pendingClaims ?></h2>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <p class="text-secondary mb-2">Returned Reports</p>
                    <h2 class="fw-bold text-primary"><?= $returnedItems ?></h2>
                </div>
            </div>
        </div>

    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <h2 class="h4 fw-bold mb-3">My Recent Reports</h2>

            <?php if (!$recentReports): ?>

                <p class="text-secondary mb-0">
                    You haven't submitted any lost or found reports yet.
                    Your reports will appear here when you create them.
                </p>

            <?php else: ?>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Category</th>
                                <th>Type</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($recentReports as $report): ?>
                                <tr>
                                    <td><?= e($report['title']) ?></td>
                                    <td><?= e($report['category']) ?></td>
                                    <td><?= e(ucfirst($report['item_type'])) ?></td>
                                    <td><?= e($report['location']) ?></td>
                                    <td><?= e(ucfirst($report['status'])) ?></td>
                                    <td>
                                        <?= e(date('d M Y', strtotime($report['item_date']))) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

        </div>
    </div>

    <div class="mt-4">
        <a href="/" class="btn btn-primary">
            Browse CampusFind
        </a>
    </div>

</section>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
