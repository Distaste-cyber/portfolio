<?php
require_once __DIR__ . '/functions.php';
$base   = $base ?? '';
$active = $active ?? '';
$title  = $title ?? 'Portfolio';
$pf     = profile_all();
$f      = flash();
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> | <?= e($pf['name'] ?? 'Portfolio') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= $base ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
<a class="visually-hidden-focusable" href="#main">Skip to content</a>
<nav class="navbar navbar-expand-md sticky-top border-bottom bg-body">
  <div class="container">
    <a class="navbar-brand brand" href="<?= $base ?>index.php"><?= e($pf['name'] ?? 'Portfolio') ?></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"
            aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto align-items-md-center gap-md-1">
        <?php foreach (['index' => 'About', 'skills' => 'Skills & Education', 'projects' => 'Projects', 'contact' => 'Contact'] as $k => $label): ?>
          <li class="nav-item">
            <a class="nav-link <?= $active === $k ? 'active' : '' ?>" <?= $active === $k ? 'aria-current="page"' : '' ?>
               href="<?= $base . $k ?>.php"><?= e($label) ?></a>
          </li>
        <?php endforeach; ?>
        <li class="nav-item"><a class="nav-link <?= $active === 'admin' ? 'active' : '' ?>" href="<?= $base ?>admin/index.php">Admin</a></li>
        <li class="nav-item">
          <button id="themeToggle" class="btn btn-sm btn-outline-secondary ms-md-2" type="button" aria-label="Toggle dark mode">Theme</button>
        </li>
      </ul>
    </div>
  </div>
</nav>
<main id="main" class="container py-5">
<?php if ($f): ?>
  <div class="alert alert-<?= $f['type'] === 'ok' ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert">
    <?= e($f['msg']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>
