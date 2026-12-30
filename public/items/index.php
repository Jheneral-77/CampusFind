<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';

$pageTitle = 'CampusFind | Browse Items';

$keyword = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$location = trim($_GET['location'] ?? '');
$type = trim($_GET['type'] ?? '');
$status = trim($_GET['status'] ?? 'open');

$allowedTypes = ['lost', 'found'];
$allowedStatuses = ['open', 'claimed', 'returned'];

if (!in_array($type, $allowedTypes, true)) {
    $type = '';
}

if (!in_array($status, $allowedStatuses, true) && $status !== '') {
    $status = '';
}

$conditions = [];
$params = [];

if ($keyword !== '') {
    $conditions[] = '(items.title LIKE ? OR items.description LIKE ?)';
    $params[] = "%{$keyword}%";
    $params[] = "%{$keyword}%";
}

if ($category !== '') {
    $conditions[] = 'items.category = ?';
    $params[] = $category;
}

if ($location !== '') {
    $conditions[] = 'items.location LIKE ?';
    $params[] = "%{$location}%";
}

if ($type !== '') {
    $conditions[] = 'items.item_type = ?';
    $params[] = $type;
}

if ($status !== '') {
    $conditions[] = 'items.status = ?';
    $params[] = $status;
}

$sql = "
    SELECT items.id, items.title, items.description,
           items.category, items.location, items.item_type,
           items.item_date, items.status, items.created_at,
           users.full_name
    FROM items
    INNER JOIN users ON users.id = items.user_id
";

if ($conditions) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}

$sql .= ' ORDER BY items.created_at DESC LIMIT 50';

$items = queryDb($sql, $params)->fetchAll(PDO::FETCH_ASSOC);

$categories = queryDb(
    'SELECT DISTINCT category FROM items ORDER BY category'
)->fetchAll(PDO::FETCH_COLUMN);

require __DIR__ . '/../../includes/header.php';
?>

<section class="container browse-page">
    <div class="mb-4">
        <p class="text-primary fw-semibold mb-2">CAMPUSFIND</p>
        <h1 class="fw-bold">Browse Items</h1>
        <p class="text-muted">
            Search for missing belongings or items found around campus.
        </p>
    </div>

    <form method="GET" action="/items/" class="card card-body shadow-sm mb-4 filter-card">
        <div class="row g-3">
            <div class="col-md-6">
                <label for="q" class="form-label">Search items</label>
                <input
                    type="search"
                    name="q"
                    id="q"
                    class="form-control"
                    placeholder="Enter item name or description"
                    value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div class="col-md-6">
                <label for="category" class="form-label">Category</label>
                <select name="category" id="category" class="form-select">
                    <option value="">All categories</option>
                    <?php foreach ($categories as $option): ?>
                        <option
                            value="<?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>"
                            <?= $category === $option ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label for="location" class="form-label">Location</label>
                <input
                    type="text"
                    name="location"
                    id="location"
                    class="form-control"
                    placeholder="Search by campus location"
                    value="<?= htmlspecialchars($location, ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div class="col-md-4">
                <label for="type" class="form-label">Item type</label>
                <select name="type" id="type" class="form-select">
                    <option value="">Lost and found</option>
                    <option value="lost" <?= $type === 'lost' ? 'selected' : '' ?>>Lost</option>
                    <option value="found" <?= $type === 'found' ? 'selected' : '' ?>>Found</option>
                </select>
            </div>

            <div class="col-md-4">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">All statuses</option>
                    <option value="open" <?= $status === 'open' ? 'selected' : '' ?>>Open</option>
                    <option value="claimed" <?= $status === 'claimed' ? 'selected' : '' ?>>Claimed</option>
                    <option value="returned" <?= $status === 'returned' ? 'selected' : '' ?>>Returned</option>
                </select>
            </div>

            <div class="col-12 d-flex gap-2 filter-actions">
                <button type="submit" class="btn btn-primary">Search Items</button>
                <a href="/items/" class="btn btn-outline-secondary">Clear Filters</a>
            </div>
        </div>
    </form>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0">Campus Reports</h2>
        <span class="text-muted">
            <?= count($items) ?> item(s) found
        </span>
    </div>

    <?php if (!$items): ?>
        <div class="alert alert-info">
            No items match your search. Try changing your filters.
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($items as $item): ?>
                <div class="col-md-6 col-lg-4">
                    <article class="card h-100 shadow-sm item-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="badge <?= $item['item_type'] === 'lost' ? 'text-bg-danger' : 'text-bg-success' ?>">
                                    <?= ucfirst($item['item_type']) ?>
                                </span>

                                <span class="badge text-bg-secondary">
                                    <?= ucfirst($item['status']) ?>
                                </span>
                            </div>

                            <h3 class="h5 fw-bold">
                                <?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>

                            <p class="text-muted">
                                <?= htmlspecialchars(mb_strimwidth($item['description'], 0, 120, '...'), ENT_QUOTES, 'UTF-8') ?>
                            </p>

                            <p class="mb-1">
                                <strong>Category:</strong>
                                <?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8') ?>
                            </p>

                            <p class="mb-1">
                                <strong>Location:</strong>
                                <?= htmlspecialchars($item['location'], ENT_QUOTES, 'UTF-8') ?>
                            </p>

                            <p class="mb-1">
                                <strong>Date:</strong>
                                <?= htmlspecialchars($item['item_date'], ENT_QUOTES, 'UTF-8') ?>
                            </p>

                            <p class="text-muted small mb-0">
                                Reported by
                                <?= htmlspecialchars($item['full_name'], ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <a href="/items/view.php?id=<?= (int) $item['id'] ?>"
                                  class="btn btn-primary mt-3">
                               View Details
                             </a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
