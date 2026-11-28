<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$id = isset($_GET['id']) ? (int)$_GET['id'] : (int)($_POST['id'] ?? 0);
$data = ['title' => '', 'description' => '', 'category' => '', 'tech_stack' => '', 'image_url' => '', 'project_url' => ''];
$errors = [];

if ($id > 0) {
    $st = db()->prepare('SELECT * FROM projects WHERE id = ?');
    $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) { flash('err', 'Project not found.'); header('Location: index.php'); exit; }
    $data = array_intersect_key($row, $data);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$errors, $data] = validate_project($_POST);
    if (!csrf_ok()) $errors[] = 'Session expired. Please try again.';
    if (!$errors) {
        $vals = [$data['title'], $data['description'], $data['category'], $data['tech_stack'],
                 $data['image_url'] ?: null, $data['project_url'] ?: null];
        if ($id > 0) {
            $st = db()->prepare('UPDATE projects SET title=?, description=?, category=?, tech_stack=?, image_url=?, project_url=? WHERE id=?');
            $st->execute([...$vals, $id]);
            flash('ok', 'Project updated.');
        } else {
            $st = db()->prepare('INSERT INTO projects (title, description, category, tech_stack, image_url, project_url) VALUES (?,?,?,?,?,?)');
            $st->execute($vals);
            flash('ok', 'Project added.');
        }
        header('Location: index.php');
        exit;
    }
}
$base = '../'; $active = 'admin'; $title = $id ? 'Edit Project' : 'Add Project';
require __DIR__ . '/../includes/header.php';
$fields = ['title' => 'Title', 'category' => 'Category', 'tech_stack' => 'Tech stack', 'image_url' => 'Image URL (optional)', 'project_url' => 'Project URL (optional)'];
?>
<h1 class="h3 mb-4"><?= e($title) ?></h1>
<?php if ($errors): ?>
  <div class="alert alert-danger" role="alert"><ul class="mb-0"><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
<form method="post" class="col-lg-8" novalidate>
  <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
  <?php foreach ($fields as $k => $label): ?>
    <div class="mb-3">
      <label class="form-label" for="<?= $k ?>"><?= e($label) ?></label>
      <input class="form-control" id="<?= $k ?>" name="<?= $k ?>" value="<?= e($data[$k]) ?>">
    </div>
  <?php endforeach; ?>
  <div class="mb-3">
    <label class="form-label" for="description">Description</label>
    <textarea class="form-control" id="description" name="description" rows="5"><?= e($data['description']) ?></textarea>
  </div>
  <button class="btn btn-primary" type="submit">Save</button>
  <a class="btn btn-link" href="index.php">Cancel</a>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
