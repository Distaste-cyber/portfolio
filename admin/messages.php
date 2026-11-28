<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$msgs = db()->query('SELECT * FROM messages ORDER BY created_at DESC, id DESC')->fetchAll();
$base = '../'; $active = 'admin'; $title = 'Messages';
require __DIR__ . '/../includes/header.php';
?>
<h1 class="h3 mb-4">Contact messages</h1>
<a class="btn btn-link ps-0" href="index.php">&larr; Back to dashboard</a>
<?php foreach ($msgs as $m): ?>
  <div class="card mb-3"><div class="card-body">
    <h2 class="h6"><?= e($m['subject']) ?></h2>
    <p class="small text-body-secondary mb-2"><?= e($m['name']) ?> &lt;<?= e($m['email']) ?>&gt; &middot; <?= e($m['created_at']) ?></p>
    <p class="mb-0"><?= nl2br(e($m['message'])) ?></p>
  </div></div>
<?php endforeach; ?>
<?php if (!$msgs): ?><p class="text-body-secondary">No messages yet.</p><?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
