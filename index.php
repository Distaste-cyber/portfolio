<?php
$active = 'index'; $title = 'About';
require __DIR__ . '/includes/header.php';
$latest = db()->query('SELECT id, title, description, category FROM projects ORDER BY created_at DESC, id DESC LIMIT 3')->fetchAll();
$total  = (int)db()->query('SELECT COUNT(*) FROM projects')->fetchColumn();
?>
<section class="row align-items-center g-4 mb-5">
  <div class="col-md-8">
    <p class="text-uppercase small text-body-secondary mb-1">Hello, I'm</p>
    <h1 class="display-5 fw-bold"><?= e($pf['name'] ?? '') ?></h1>
    <p class="lead"><?= e($pf['tagline'] ?? '') ?></p>
    <p><?= nl2br(e($pf['bio'] ?? '')) ?></p>
    <p class="mb-4">
      <span class="badge text-bg-primary fs-6">
        <span id="expYears" data-start="<?= e($pf['career_start'] ?? '') ?>">0</span>+ years coding
      </span>
      <span class="badge text-bg-secondary fs-6"><?= $total ?> projects</span>
    </p>
    <a class="btn btn-primary me-2" href="projects.php">View projects</a>
    <a class="btn btn-outline-secondary" href="contact.php">Get in touch</a>
  </div>
  <div class="col-md-4 text-center">
    <div class="avatar mx-auto" role="img" aria-label="Initials avatar">MA</div>
  </div>
</section>

<section>
  <h2 class="h4 mb-3">Latest projects</h2>
  <div class="row g-3">
    <?php foreach ($latest as $p): ?>
      <div class="col-md-4">
        <div class="card h-100 hover-lift">
          <div class="card-body">
            <span class="badge text-bg-light border mb-2"><?= e($p['category']) ?></span>
            <h3 class="h5 card-title"><?= e($p['title']) ?></h3>
            <p class="card-text small"><?= e(mb_strimwidth($p['description'], 0, 110, '...')) ?></p>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
    <?php if (!$latest): ?><p class="text-body-secondary">No projects yet.</p><?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
