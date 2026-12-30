<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';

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

<style>
.dashboard-page {
    padding-top: 38px;
    padding-bottom: 50px;
}

.dashboard-heading h1 {
    font-size: clamp(25px, 3vw, 34px);
    font-weight: 750;
    letter-spacing: -0.7px;
}

.dashboard-eyebrow {
    color: #2563eb;
    font-size: 12px;
    font-weight: 750;
    letter-spacing: 1px;
}

.dashboard-stat {
    border: 1px solid #e5eaf2;
    border-radius: 14px;
    background: #fff;
    transition: transform .2s ease, box-shadow .2s ease;
}

.dashboard-stat:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 22px rgba(15, 23, 42, .08) !important;
}

.stat-icon {
    width: 43px;
    height: 43px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 21px;
    margin-bottom: 15px;
}

.stat-label {
    color: #64748b;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 5px;
}

.stat-number {
    font-size: 29px;
    font-weight: 750;
    margin: 0;
    color: #0f172a;
}

.stat-blue { background: #eff6ff; }
.stat-red { background: #fef2f2; }
.stat-green { background: #f0fdf4; }
.stat-yellow { background: #fffbeb; }
.stat-purple { background: #f5f3ff; }

.dashboard-panel {
    border: 1px solid #e5eaf2;
    border-radius: 14px;
    background: #fff;
}

.quick-action {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 15px;
    min-height: 75px;
    border: 1px solid #e5eaf2;
    border-radius: 12px;
    color: #0f172a;
    text-decoration: none;
    transition: background .2s ease, border-color .2s ease;
}

.quick-action:hover {
    background: #f8fafc;
    border-color: #93b4f5;
    color: #1d4ed8;
}

.quick-action-icon {
    font-size: 23px;
}

.quick-action strong {
    display: block;
    font-size: 14px;
}

.quick-action small {
    color: #64748b;
    font-size: 12px;
}

.dashboard-table th {
    color: #64748b;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.dashboard-table td {
    font-size: 13px;
    vertical-align: middle;
}

.dashboard-table td,
.dashboard-table th {
    padding: 13px 12px;
}

.dashboard-signout {
    white-space: nowrap;
}

@media (max-width: 576px) {
    .dashboard-page {
        padding-top: 25px;
    }

    .dashboard-heading h1 {
        font-size: 25px;
    }

    .stat-number {
        font-size: 25px;
    }

    .dashboard-panel .card-body {
        padding: 18px !important;
    }
}
</style>

<section class="container dashboard-page">

    <div class="dashboard-heading d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <p class="dashboard-eyebrow mb-2">STUDENT DASHBOARD</p>
            <h1 class="mb-2">Welcome, <?= e($user['full_name']) ?>!</h1>
            <p class="text-secondary mb-0">
                Here's an overview of your CampusFind activity.
            </p>
        </div>

        <form method="post" action="/auth/logout.php">
            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
            <button type="submit" class="btn btn-outline-danger dashboard-signout">
                Sign out
            </button>
        </form>
    </div>

    <!-- Dashboard statistics -->
    <div class="row g-3 mb-4">

        <div class="col-6 col-md-4 col-xl">
            <div class="card dashboard-stat shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="stat-icon stat-blue">📋</div>
                    <p class="stat-label">My Reports</p>
                    <h2 class="stat-number"><?= $totalReports ?></h2>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl">
            <div class="card dashboard-stat shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="stat-icon stat-red">🔍</div>
                    <p class="stat-label">Lost Items</p>
                    <h2 class="stat-number text-danger"><?= $lostItems ?></h2>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl">
            <div class="card dashboard-stat shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="stat-icon stat-green">🎒</div>
                    <p class="stat-label">Found Items</p>
                    <h2 class="stat-number text-success"><?= $foundItems ?></h2>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-6 col-xl">
            <div class="card dashboard-stat shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="stat-icon stat-yellow">⏳</div>
                    <p class="stat-label">Pending Claims</p>
                    <h2 class="stat-number text-warning"><?= $pendingClaims ?></h2>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-6 col-xl">
            <div class="card dashboard-stat shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="stat-icon stat-purple">✓</div>
                    <p class="stat-label">Returned Items</p>
                    <h2 class="stat-number text-primary"><?= $returnedItems ?></h2>
                </div>
            </div>
        </div>

    </div>

    <!-- Quick actions -->
    <div class="dashboard-panel shadow-sm mb-4">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Quick Actions</h2>

            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <a href="/items/" class="quick-action">
                        <span class="quick-action-icon">🔎</span>
                        <span>
                            <strong>Browse Items</strong>
                            <small>Search lost and found items</small>
                        </span>
                    </a>
                </div>

                <div class="col-12 col-md-4">
                    <a href="#recent-reports" class="quick-action">
                        <span class="quick-action-icon">📑</span>
                        <span>
                            <strong>My Recent Reports</strong>
                            <small>View your latest submissions</small>
                        </span>
                    </a>
                </div>

                <div class="col-12 col-md-4">
                    <a href="/" class="quick-action">
                        <span class="quick-action-icon">🏠</span>
                        <span>
                            <strong>Homepage</strong>
                            <small>Return to CampusFind home</small>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent reports -->
    <div class="dashboard-panel shadow-sm" id="recent-reports">
        <div class="card-body p-4">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h5 fw-bold mb-0">My Recent Reports</h2>
                <span class="text-secondary small">Latest 5 reports</span>
            </div>

            <?php if (!$recentReports): ?>

                <div class="text-center py-4">
                    <div class="stat-icon stat-blue mx-auto">📋</div>
                    <h3 class="h6 fw-bold">No reports yet</h3>
                    <p class="text-secondary mb-0">
                        Your lost and found reports will appear here when you submit them.
                    </p>
                </div>

            <?php else: ?>

                <div class="table-responsive">
                    <table class="table table-hover align-middle dashboard-table mb-0">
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
                                    <td class="fw-semibold"><?= e($report['title']) ?></td>
                                    <td><?= e($report['category']) ?></td>
                                    <td><?= e(ucfirst($report['item_type'])) ?></td>
                                    <td><?= e($report['location']) ?></td>
                                    <td>
                                        <span class="badge rounded-pill text-bg-light border">
                                            <?= e(ucfirst($report['status'])) ?>
                                        </span>
                                    </td>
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

</section>

<?php require __DIR__ . '/../../includes/footer.php'; ?>