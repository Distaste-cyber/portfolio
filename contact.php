<?php
require_once __DIR__ . '/includes/functions.php';
$errors = [];
$old = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) $old[$k] = trim((string)($_POST[$k] ?? ''));
    if (!csrf_ok()) $errors[] = 'Session expired. Please try again.';
    if (!empty($_POST['website'])) $errors[] = 'Spam detected.'; // honeypot
    if ($old['name'] === '' || mb_strlen($old['name']) > 80) $errors[] = 'Name is required (max 80 characters).';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 120) $errors[] = 'A valid email is required.';
    if ($old['subject'] === '' || mb_strlen($old['subject']) > 120) $errors[] = 'Subject is required (max 120 characters).';
    if (mb_strlen($old['message']) < 10 || mb_strlen($old['message']) > 2000) $errors[] = 'Message must be 10-2000 characters.';

    if (!$errors) {
        $st = db()->prepare('INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)');
        $st->execute([$old['name'], $old['email'], $old['subject'], $old['message']]);
        flash('ok', 'Thanks! Your message has been sent.');
        header('Location: contact.php');
        exit;
    }
}
$active = 'contact'; $title = 'Contact';
require __DIR__ . '/includes/header.php';
?>
<h1 class="mb-4">Contact</h1>
<div class="row g-4">
  <div class="col-lg-7">
    <?php if ($errors): ?>
      <div class="alert alert-danger" role="alert"><ul class="mb-0"><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <form id="contactForm" method="post" action="contact.php" novalidate>
      <?= csrf_field() ?>
      <div class="d-none" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" class="form-control" id="name" name="name" maxlength="80" required value="<?= e($old['name']) ?>">
        <div class="invalid-feedback">Please enter your name.</div>
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" maxlength="120" required value="<?= e($old['email']) ?>">
        <div class="invalid-feedback">Please enter a valid email address.</div>
      </div>
      <div class="mb-3">
        <label for="subject" class="form-label">Subject</label>
        <input type="text" class="form-control" id="subject" name="subject" maxlength="120" required value="<?= e($old['subject']) ?>">
        <div class="invalid-feedback">Please enter a subject.</div>
      </div>
      <div class="mb-3">
        <label for="message" class="form-label">Message</label>
        <textarea class="form-control" id="message" name="message" rows="5" minlength="10" maxlength="2000" required><?= e($old['message']) ?></textarea>
        <div class="invalid-feedback">Message must be at least 10 characters.</div>
      </div>
      <button class="btn btn-primary" type="submit">Send message</button>
    </form>
  </div>
  <aside class="col-lg-5">
    <h2 class="h5">Other ways to reach me</h2>
    <ul class="list-unstyled">
      <li>Email: <a href="mailto:<?= e($pf['email'] ?? '') ?>"><?= e($pf['email'] ?? '') ?></a></li>
      <li>GitHub: <a href="<?= e($pf['github'] ?? '#') ?>" rel="noopener">Distaste-cyber</a></li>
    </ul>
  </aside>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
