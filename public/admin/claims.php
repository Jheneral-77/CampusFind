<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';

$admin = requireAdmin();

/*
|--------------------------------------------------------------------------
| Handle claim approval, rejection and item return
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();

    $claimId = filter_var(
        $_POST['claim_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    $action = $_POST['action'] ?? '';

    if (
        !$claimId ||
        $claimId < 1 ||
        !in_array($action, ['approve', 'reject', 'return'], true)
    ) {
        http_response_code(400);
        exit('Invalid review request.');
    }

    db()->beginTransaction();

    try {
        /*
         * Mark an approved item's physical handover as complete.
         */
        if ($action === 'return') {
            $statement = queryDb(
                "UPDATE items
                 INNER JOIN claims ON claims.item_id = items.id
                 SET items.status = 'returned'
                 WHERE claims.id = ?
                   AND claims.status = 'approved'
                   AND items.status IN ('open', 'claimed')",
                [$claimId]
            );

            if ($statement->rowCount() !== 1) {
                db()->rollBack();

                header(
                    'Location: /admin/claims.php?result=return_failed',
                    true,
                    303
                );
                exit;
            }

            db()->commit();

            header(
                'Location: /admin/claims.php?result=returned',
                true,
                303
            );
            exit;
        }

        /*
         * Approve or reject a pending ownership claim.
         */
        $newStatus = $action === 'approve'
            ? 'approved'
            : 'rejected';

        $statement = queryDb(
            "UPDATE claims
             SET status = ?,
                 reviewed_by = ?,
                 reviewed_at = UTC_TIMESTAMP()
             WHERE id = ?
               AND status = 'pending'",
            [$newStatus, $admin['id'], $claimId]
        );

        if ($statement->rowCount() !== 1) {
            db()->rollBack();

            header(
                'Location: /admin/claims.php?result=already_reviewed',
                true,
                303
            );
            exit;
        }

        db()->commit();

        header(
            'Location: /admin/claims.php?result=' . $newStatus,
            true,
            303
        );
        exit;

    } catch (Throwable $error) {
        if (db()->inTransaction()) {
            db()->rollBack();
        }

        throw $error;
    }
}

/*
|--------------------------------------------------------------------------
| Retrieve all ownership claims
|--------------------------------------------------------------------------
*/

$claims = queryDb(
    "SELECT
        claims.id AS claim_id,
        claims.ownership_proof,
        claims.status,
        claims.created_at,
        items.id AS item_id,
        items.title AS item_title,
        items.location,
        items.status AS item_status,
        users.full_name AS claimant_name,
        users.email AS claimant_email
     FROM claims
     INNER JOIN items ON items.id = claims.item_id
     INNER JOIN users ON users.id = claims.claimant_id
     ORDER BY
        CASE WHEN claims.status = 'pending' THEN 0 ELSE 1 END,
        claims.created_at DESC"
)->fetchAll(PDO::FETCH_ASSOC);

$result = $_GET['result'] ?? '';

require __DIR__ . '/../../includes/header.php';
?>

<section class="container py-5">

    <h1 class="fw-bold mb-2">Review Ownership Claims</h1>

    <p class="text-muted mb-4">
        Welcome,
        <?= htmlspecialchars($admin['full_name'], ENT_QUOTES, 'UTF-8') ?>.
        Review students' ownership explanations and claim statuses.
    </p>

    <a href="/admin/" class="btn btn-outline-secondary mb-4">
        Back to Dashboard
    </a>

    <!-- Operation messages -->

    <?php if ($result === 'approved'): ?>

        <div class="alert alert-success">
            Claim approved successfully.
        </div>

    <?php elseif ($result === 'rejected'): ?>

        <div class="alert alert-warning">
            Claim rejected successfully.
        </div>

    <?php elseif ($result === 'already_reviewed'): ?>

        <div class="alert alert-info">
            This claim has already been reviewed or no longer exists.
        </div>

    <?php elseif ($result === 'returned'): ?>

        <div class="alert alert-success">
            Item successfully marked as returned.
        </div>

    <?php elseif ($result === 'return_failed'): ?>

        <div class="alert alert-warning">
            The item could not be marked as returned.
            Check that its claim is approved and the item has not
            already been returned.
        </div>

    <?php endif; ?>

    <?php if (empty($claims)): ?>

        <div class="alert alert-info">
            There are no ownership claims to review yet.
        </div>

    <?php else: ?>

        <div class="row g-4">

            <?php foreach ($claims as $claim): ?>

                <div class="col-12">

                    <article class="card shadow-sm">

                        <div class="card-body">

                            <h2 class="h5 fw-bold">
                                <?= htmlspecialchars(
                                    $claim['item_title'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </h2>

                            <p>
                                <strong>Claim ID:</strong>
                                <?= (int) $claim['claim_id'] ?>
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
                                <strong>Claimant:</strong>
                                <?= htmlspecialchars(
                                    $claim['claimant_name'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </p>

                            <p>
                                <strong>Email:</strong>
                                <?= htmlspecialchars(
                                    $claim['claimant_email'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </p>

                            <h3 class="h6 fw-bold mt-3">
                                Ownership Explanation
                            </h3>

                            <p class="bg-light rounded p-3">
                                <?= nl2br(htmlspecialchars(
                                    $claim['ownership_proof'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                )) ?>
                            </p>

                            <p>
                                <strong>Claim Status:</strong>

                                <span class="badge <?= $claim['status'] === 'approved'
                                    ? 'text-bg-success'
                                    : ($claim['status'] === 'rejected'
                                        ? 'text-bg-danger'
                                        : 'text-bg-warning') ?>">

                                    <?= ucfirst(htmlspecialchars(
                                        $claim['status'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    )) ?>

                                </span>
                            </p>

                            <p>
                                <strong>Item Status:</strong>

                                <span class="badge <?= $claim['item_status'] === 'returned'
                                    ? 'text-bg-success'
                                    : 'text-bg-secondary' ?>">

                                    <?= ucfirst(htmlspecialchars(
                                        $claim['item_status'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    )) ?>

                                </span>
                            </p>

                            <p class="text-muted">
                                <strong>Submitted:</strong>
                                <?= htmlspecialchars(
                                    $claim['created_at'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </p>

                            <!-- Mark item as returned -->

                            <?php if (
                                $claim['status'] === 'approved' &&
                                $claim['item_status'] !== 'returned'
                            ): ?>

                                <form method="POST" class="mt-3">

                                    <input
                                        type="hidden"
                                        name="csrf"
                                        value="<?= htmlspecialchars(
                                            csrfToken(),
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="claim_id"
                                        value="<?= (int) $claim['claim_id'] ?>"
                                    >

                                    <button
                                        type="submit"
                                        name="action"
                                        value="return"
                                        class="btn btn-primary"
                                        onclick="return confirm('Confirm that this item has been physically handed over to the student?');"
                                    >
                                        Mark as Returned
                                    </button>

                                </form>

                            <?php elseif (
                                $claim['status'] === 'approved' &&
                                $claim['item_status'] === 'returned'
                            ): ?>

                                <p class="text-success fw-bold mt-3">
                                    <span aria-hidden="true">&#10003;</span>
                                    This item has already been returned.
                                </p>

                            <?php endif; ?>

                        </div>

                    </article>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
