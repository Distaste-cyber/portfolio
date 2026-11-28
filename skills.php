<?php
$active = 'skills'; $title = 'Skills & Education';
require __DIR__ . '/includes/header.php';
$grouped = [];
foreach (db()->query('SELECT name, category, level FROM skills ORDER BY category, level DESC') as $s) {
    $grouped[$s['category']][] = $s;
}
$edu = db()->query('SELECT * FROM education ORDER BY start_year DESC')->fetchAll();
?>
<h1 class="mb-4">Skills &amp; Education</h1>
<div class="row g-4">
  <section class="col-lg-7" aria-labelledby="skillsH">
    <h2 id="skillsH" class="h4 mb-3">Skills</h2>
    <?php foreach ($grouped as $cat => $list): ?>
      <h3 class="h6 text-uppercase text-body-secondary mt-3"><?= e($cat) ?></h3>
      <?php foreach ($list as $s): ?>
        <div class="mb-2">
          <div class="d-flex justify-content-between small"><span><?= e($s['name']) ?></span><span><?= (int)$s['level'] ?>%</span></div>
          <div class="progress" role="progressbar" aria-label="<?= e($s['name']) ?>" aria-valuenow="<?= (int)$s['level'] ?>" aria-valuemin="0" aria-valuemax="100">
            <div class="progress-bar" style="width: <?= (int)$s['level'] ?>%"></div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </section>
  <section class="col-lg-5" aria-labelledby="eduH">
    <h2 id="eduH" class="h4 mb-3">Education</h2>
    <ul class="list-unstyled timeline">
      <?php foreach ($edu as $r): ?>
        <li class="mb-4">
          <strong><?= e($r['degree']) ?></strong><br>
          <?= e($r['institution']) ?><br>
          <span class="text-body-secondary small"><?= (int)$r['start_year'] ?> &ndash; <?= $r['end_year'] ? (int)$r['end_year'] : 'Present' ?></span>
          <?php if ($r['details']): ?><p class="small mb-0"><?= e($r['details']) ?></p><?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
