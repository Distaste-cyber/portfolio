<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    $st = db()->prepare('DELETE FROM projects WHERE id = ?');
    $st->execute([(int)($_POST['id'] ?? 0)]);
    flash('ok', 'Project deleted.');
} else {
    flash('err', 'Invalid delete request.');
}
header('Location: index.php');
exit;
