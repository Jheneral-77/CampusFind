<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';

$user = requireStudent();

$pageTitle = 'Claim Found Item | CampusFind';

$error = '';
$success = false;
$item = null;

$itemIdInput = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? ($_POST['item_id'] ?? null)
    : ($_GET['item_id'] ?? null);

$itemId = filter_var(
    $itemIdInput,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if ($itemId === false) {
    $error = 'Invalid item ID.';
} else {
    $item = queryDb(
        "SELECT id, user_id, title, description, category,
                location, item_date, status, item_type
         FROM items
         WHERE id = ?",
        [$itemId]
    )->fetch();

    if (!$item) {
        $error = 'The requested item could not be found.';
    } elseif ($item['item_type'] !== 'found') {
        $error = 'You can only claim items that have been reported as found.';
    } elseif ($item['status'] !== 'open') {
        $error = 'This item is no longer available for claims.';
    } elseif ((int) $item['user_id'] === (int) $user['id']) {
        $error = 'You cannot claim an item you reported yourself.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $error === '') {
    requireCsrf();

    try {
        $ownershipProof = requiredText(
            $_POST['ownership_proof'] ?? null,
            5000
        );

        queryDb(
            "INSERT INTO claims
                (item_id, claimant_id, ownership_proof, status)
             VALUES (?, ?, ?, 'pending')",
            [
                $itemId,
                $user['id'],
                $ownershipProof
            ]
        );

        $success = true;

    } catch (InvalidArgumentException $exception) {
        $error = $exception->getMessage();

    } catch (PDOException $exception) {
        if ($exception->getCode() === '23000') {
            $error = 'You have already submitted a claim for this item.';
        } else {
            $error = 'Something went wrong while submitting your claim. Please try again.';
        }

    } catch (Throwable $exception) {
        $error = 'Something went wrong while submitting your claim. Please try again.';
    }
}

require __DIR__ . '/../../includes/header.php';
?>

<section class="wrap">
    <h1>Claim Found Item</h1>

    <?php if ($error !== ''): ?>
        <p role="alert"><?= e($error) ?></p>
    <?php endif; ?>

    <?php if ($success): ?>

        <h2>Claim Submitted Successfully</h2>
        <p>Your ownership claim has been submitted.</p>
        <p>An administrator will review your claim.</p>

        <a href="/items/view.php?id=<?= (int) $item['id'] ?>">
            Return to Item Details
        </a>

    <?php elseif ($item && $error === ''): ?>

        <h2><?= e($item['title']) ?></h2>

        <p><strong>Category:</strong> <?= e($item['category']) ?></p>
        <p><strong>Location:</strong> <?= e($item['location']) ?></p>
        <p><strong>Description:</strong> <?= e($item['description']) ?></p>

        <p>
            Explain how you can prove that this item belongs to you.
            Do not include sensitive personal information.
        </p>

        <form method="POST">
            <input
                type="hidden"
                name="csrf"
                value="<?= e(csrfToken()) ?>"
            >

            <input
                type="hidden"
                name="item_id"
                value="<?= (int) $item['id'] ?>"
            >

            <div>
                <label for="ownership_proof">
                    Ownership Explanation
                </label>

                <textarea
                    id="ownership_proof"
                    name="ownership_proof"
                    maxlength="5000"
                    required
                ><?= e(
                    is_string($_POST['ownership_proof'] ?? null)
                        ? $_POST['ownership_proof']
                        : ''
                ) ?></textarea>
            </div>

            <button type="submit">
                Submit Claim
            </button>
        </form>

    <?php endif; ?>
</section>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
