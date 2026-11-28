<?php
require_once __DIR__ . '/../includes/functions.php';
if (is_admin()) { header('Location: index.php'); exit; }
$error = '';
$_SESSION['attempts'] = $_SESSION['attempts'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        $error = 'Session expired. Please try again.';
    } elseif ($_SESSION['attempts'] >= 5) {
        $error = 'Too many failed attempts. Close the browser and try again later.';
    } else {
        $st = db()->prepare('SELECT id, password_hash FROM admins WHERE username = ?');
        $st->execute([trim((string)($_POST['username'] ?? ''))]);
        $row = $st->fetch();
        if ($row && password_verify((string)($_POST['password'] ?? ''), $row['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$row['id'];
            $_SESSION['attempts'] = 0;
            header('Location: index.php');
            exit;
        }
        $_SESSION['attempts']++;
        $error = 'Invalid username or password.';
    }
}
$base = '../'; $active = 'admin'; $title = 'Admin Login';
require __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-5 col-lg-4">
  <h1 class="h3 mb-3">Admin login</h1>
  <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="post" autocomplete="off">
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label" for="username">Username</label>
      <input class="form-control" id="username" name="username" required></div>
    <div class="mb-3"><label class="form-label" for="password">Password</label>
      <input class="form-control" type="password" id="password" name="password" required></div>
    <button class="btn btn-primary w-100" type="submit">Log in</button>
  </form>
</div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
