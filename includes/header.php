<?php require_once __DIR__ . '/functions.php'; ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'CampusFind') ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link rel="stylesheet" href="/assets/css/shared.css">
<?php if (($pageTitle ?? '') === 'CampusFind | Lost it? Found it?'): ?>
<link rel="stylesheet" href="/assets/css/homepage.css">
<?php endif; ?>
<script defer src="/assets/js/shared.js"></script>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<?php require __DIR__ . '/navbar.php'; ?>
<main id="main">
