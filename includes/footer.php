</main>
<footer class="border-top py-4 text-center text-body-secondary small">
  &copy; <?= date('Y') ?> <?= e($pf['name'] ?? '') ?> &middot;
  <a href="<?= e($pf['github'] ?? '#') ?>" rel="noopener">GitHub</a>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $base ?>assets/js/main.js"></script>
</body>
</html>
