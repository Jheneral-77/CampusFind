<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';

$user = requireStudent();

$pageTitle = 'Report a Found Item | CampusFind';
$error = '';
$savedPath = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();

    try {
        $title = requiredText($_POST['title'] ?? null, 150);
        $description = requiredText($_POST['description'] ?? null, 5000);
        $category = requiredText($_POST['category'] ?? null, 80);
        $location = requiredText($_POST['location'] ?? null, 160);
        $itemDate = requiredText($_POST['item_date'] ?? null, 10);

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $itemDate);
        if (!$date || $date->format('Y-m-d') !== $itemDate) {
            throw new InvalidArgumentException('Please enter a valid item date.');
        }

        $imagePath = null;
        $upload = $_FILES['item_image'] ?? null;

        if ($upload && $upload['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($upload['error'] !== UPLOAD_ERR_OK) {
                throw new RuntimeException('The image could not be uploaded.');
            }

            if ($upload['size'] > 5 * 1024 * 1024) {
                throw new InvalidArgumentException('The image must not exceed 5 MB.');
            }

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($upload['tmp_name']);

            $allowed = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
            ];

            if (!isset($allowed[$mime])) {
                throw new InvalidArgumentException('Use a JPG, PNG or WebP image.');
            }

            $uploadDir = dirname(__DIR__, 2) . '/storage/uploads';

            if (!is_dir($uploadDir) &&
                !mkdir($uploadDir, 0700, true) &&
                !is_dir($uploadDir)) {
                throw new RuntimeException('Image storage is unavailable.');
            }

            $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
            $destination = $uploadDir . '/' . $filename;

            if (!move_uploaded_file($upload['tmp_name'], $destination)) {
                throw new RuntimeException('The image could not be saved.');
            }

            $savedPath = $destination;
            $imagePath = 'storage/uploads/' . $filename;
        }

        queryDb(
            "INSERT INTO items
            (user_id, title, description, category, location,
             item_type, image_path, item_date)
            VALUES (?, ?, ?, ?, ?, 'found', ?, ?)",
            [
                $user['id'],
                $title,
                $description,
                $category,
                $location,
                $imagePath,
                $itemDate
            ]
        );

        header('Location: /dashboard/');
        exit;

    } catch (InvalidArgumentException | RuntimeException $exception) {
        $error = $exception->getMessage();

        if ($savedPath && is_file($savedPath)) {
            unlink($savedPath);
        }
    } catch (Throwable $exception) {
        if ($savedPath && is_file($savedPath)) {
            unlink($savedPath);
        }

        $error = 'Something went wrong while saving your report. Please try again.';
    }
}

require __DIR__ . '/../../includes/header.php';
?>

<section class="wrap">
    <h1>Report a Found Item</h1>
    <p>Tell us about the item you found on campus.</p>

    <?php if ($error !== ''): ?>
        <p role="alert"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

        <div>
            <label for="title">Item name</label>
            <input type="text" id="title" name="title"
                maxlength="150" required
                value="<?= e(is_string($_POST['title'] ?? null) ? $_POST['title'] : '') ?>">
        </div>

        <div>
            <label for="description">Description</label>
            <textarea id="description" name="description"
                maxlength="5000" required><?= e(is_string($_POST['description'] ?? null) ? $_POST['description'] : '') ?></textarea>
        </div>

        <div>
            <label for="category">Category</label>
            <select id="category" name="category" required>
                <option value="">Select a category</option>
                <?php foreach (['Electronics', 'Books', 'Clothing', 'Bags', 'Documents', 'Keys', 'Other'] as $categoryOption): ?>
                    <option value="<?= e($categoryOption) ?>"
                        <?= ($_POST['category'] ?? '') === $categoryOption ? 'selected' : '' ?>>
                        <?= e($categoryOption) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="location">Where did you find it?</label>
            <input type="text" id="location" name="location"
                maxlength="160" required
                placeholder="e.g. TTU Library"
                value="<?= e(is_string($_POST['location'] ?? null) ? $_POST['location'] : '') ?>">
        </div>

        <div>
        <button type="submit">Submit Found Item Report</button>
            <input type="date" id="item_date" name="item_date" required
                value="<?= e(is_string($_POST['item_date'] ?? null) ? $_POST['item_date'] : '') ?>">
        </div>

        <div>
            <label for="item_image">Item photo (optional, maximum 5 MB)</label>
            <input type="file" id="item_image" name="item_image"
                accept="image/jpeg,image/png,image/webp">
        </div>

        <button type="submit">Submit Found Item Report</button>
    </form>
</section>

<?php require __DIR__ . '/../../includes/footer.php'; ?>

