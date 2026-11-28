<?php
$active = 'projects'; $title = 'Projects';
require __DIR__ . '/includes/header.php';
$projects   = db()->query('SELECT * FROM projects ORDER BY created_at DESC, id DESC')->fetchAll();
$categories = array_values(array_unique(array_column($projects, 'category')));
sort($categories);
?>
<h1 class="mb-4">Projects</h1>
<div class="row g-2 mb-4">
  <div class="col-md-6">
    <label for="search" class="visually-hidden">Search projects</label>
    <input id="search" type="search" class="form-control" placeholder="Search by title, tech or description...">
  </div>
  <div class="col-md-6 d-flex flex-wrap gap-2 align-items-center" id="filters">
    <button type="button" class="btn btn-sm btn-primary" data-cat="all">All</button>
    <?php foreach ($categories as $c): ?>
      <button type="button" class="btn btn-sm btn-outline-primary" data-cat="<?= e($c) ?>"><?= e($c) ?></button>
    <?php endforeach; ?>
  </div>
</div>
<div class="row g-4" id="projectGrid">
  <?php foreach ($projects as $p): ?>
    <div class="col-md-6 col-lg-4 project-item" data-cat="<?= e($p['category']) ?>"
         data-text="<?= e(mb_strtolower($p['title'] . ' ' . $p['tech_stack'] . ' ' . $p['description'])) ?>">
      <article class="card h-100 hover-lift">
        <?php if ($p['image_url']): ?>
          <img src="<?= e($p['image_url']) ?>" class="card-img-top" alt="Screenshot of <?= e($p['title']) ?>" loading="lazy">
        <?php endif; ?>
        <div class="card-body">
          <span class="badge text-bg-light border mb-2"><?= e($p['category']) ?></span>
          <h2 class="h5 card-title"><?= e($p['title']) ?></h2>
          <p class="card-text"><?= e($p['description']) ?></p>
          <p class="small text-body-secondary mb-0"><?= e($p['tech_stack']) ?></p>
        </div>
        <?php if ($p['project_url']): ?>
          <div class="card-footer bg-transparent border-0 pb-3">
            <a href="<?= e($p['project_url']) ?>" class="btn btn-sm btn-outline-secondary" rel="noopener">View project</a>
          </div>
        <?php endif; ?>
      </article>
    </div>
  <?php endforeach; ?>
</div>
<p id="noResults" class="text-body-secondary d-none">No projects match your search.</p>
<?php require __DIR__ . '/includes/footer.php'; ?>
