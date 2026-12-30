<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';

$itemId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$itemId || $itemId < 1) {
    http_response_code(400);
    exit('Invalid item ID.');
}

$item = queryDb(
    'SELECT items.id, items.title, items.description,
            items.category, items.location, items.item_type,
            items.item_date, items.status, items.created_at,
            users.full_name
     FROM items
     INNER JOIN users ON users.id = items.user_id
     WHERE items.id = ?',
    [$itemId]
)->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    http_response_code(404);
    exit('The requested item could not be found.');
}

$pageTitle = 'CampusFind | ' . $item['title'];

require __DIR__ . '/../../includes/header.php';
?>

<section class="container py-5">
    <a href="/items/" class="btn btn-outline-secondary mb-4">
        &larr; Back to Browse Items
    </a>

    <article class="card shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between mb-3">
                <span class="badge <?= $item['item_type'] === 'lost' ? 'text-bg-danger' : 'text-bg-success' ?>">
                    <?= ucfirst($item['item_type']) ?>
                </span>

                <span class="badge text-bg-secondary">
                    <?= ucfirst($item['status']) ?>
                </span>
            </div>

            <h1 class="fw-bold mb-3">
                <?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?>
            </h1>

            <h2 class="h5">Item Description</h2>
            <p>
                <?= nl2br(htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8')) ?>
            </p>

            <hr>

            <h2 class="h5">Item Information</h2>

            <p>
                <strong>Category:</strong>
                <?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <p>
                <strong>Location:</strong>
                <?= htmlspecialchars($item['location'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <p>
                <strong>Date:</strong>
                <?= htmlspecialchars($item['item_date'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <p>
                <strong>Reported by:</strong>
                <?= htmlspecialchars($item['full_name'], ENT_QUOTES, 'UTF-8') ?>
            </p>
        </div>
    </article>
</section>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
