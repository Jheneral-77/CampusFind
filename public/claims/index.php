<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';

$user = requireStudent();

$pageTitle = 'My Claims | CampusFind';

$claims = queryDb(
    'SELECT claims.id, claims.status, claims.created_at,
            items.id AS item_id, items.title, items.item_type,
            items.location, items.item_date
     FROM claims
     INNER JOIN items ON items.id = claims.item_id
     WHERE claims.claimant_id = ?
     ORDER BY claims.created_at DESC',
    [$user['id']]
)->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/../../includes/header.php';
?>

<section class="container py-5">

    <h1 class="fw-bold mb-2">My Claims</h1>

    <p class="text-muted mb-4">
        View the items you have claimed and check the status of each claim.
    </p>

    <?php if (empty($claims)): ?>

        <div class="alert alert-info">
            You have not submitted any claims yet.
        </div>

        <a href="/items/" class="btn btn-primary">
            Browse Items
        </a>

    <?php else: ?>

        <div class="row g-4">

            <?php foreach ($claims as $claim): ?>

                <div class="col-md-6 col-lg-4">

                    <article class="card shadow-sm h-100">

                        <div class="card-body">

                            <h2 class="h5 fw-bold">
                                <?= htmlspecialchars(
                                    $claim['title'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </h2>

                            <p>
                                <strong>Item Type:</strong>
                                <?= ucfirst(htmlspecialchars(
                                    $claim['item_type'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                )) ?>
                            </p>

                            <p>
                                <strong>Location:</strong>
                                <?= htmlspecialchars(
                                    $claim['location'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </p>

                            <p>
                                <strong>Claim Submitted:</strong>
                                <?= htmlspecialchars(
                                    $claim['created_at'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </p>

                            <p>
                                <strong>Claim Status:</strong>

                                <?php
                                $statusClass = match ($claim['status']) {
                                    'approved' => 'text-bg-success',
                                    'rejected' => 'text-bg-danger',
                                    default => 'text-bg-warning'
                                };
                                ?>

                                <span class="badge <?= $statusClass ?>">
                                    <?= ucfirst(htmlspecialchars(
                                        $claim['status'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    )) ?>
                                </span>
                            </p>

                            <a
                                href="/items/view.php?id=<?= (int) $claim['item_id'] ?>"
                                class="btn btn-outline-primary"
                            >
                                View Item
                            </a>

                        </div>

                    </article>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
