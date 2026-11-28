<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$projects = db()->query('SELECT id, title, category, created_at FROM projects ORDER BY created_at DESC, id DESC')->fetchAll();
$msgCount = (int)db()->query('SELECT COUNT(*) FROM messages')->fetchColumn();
$base = '../'; $active = 'admin'; $title = 'Admin Dashboard';
require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <h1 class="h3 mb-0">Manage projects</h1>
  <div class="d-flex gap-2">
    <a class="btn btn-primary" href="project_form.php">+ Add project</a>
    <a class="btn btn-outline-secondary" href="messages.php">Messages (<?= $msgCount ?>)</a>
    <form method="post" action="logout.php"><?= csrf_field() ?><button class="btn btn-outline-danger" type="submit">Log out</button></form>
  </div>
</div>
<div class="table-responsive">
  <table class="table table-hover align-middle">
    <thead><tr><th>Title</th><th>Category</th><th>Created</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
    <?php foreach ($projects as $p): ?>
      <tr>
        <td><?= e($p['title']) ?></td>
        <td><?= e($p['category']) ?></td>
        <td><?= e($p['created_at']) ?></td>
        <td class="text-end">
          <a class="btn btn-sm btn-outline-primary" href="project_form.php?id=<?= (int)$p['id'] ?>">Edit</a>
          <form class="d-inline" method="post" action="delete.php" onsubmit="return confirm('Delete this project?');">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
            <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$projects): ?><tr><td colspan="4" class="text-body-secondary">No projects yet.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
