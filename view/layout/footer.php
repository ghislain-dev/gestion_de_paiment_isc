<?php if (is_logged_in()): ?>
<footer class="app-footer">
    <span>&copy; <?= date('Y') ?> Gestion des paiements des frais academiques</span>
</footer>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(url('assets/app.js')) ?>"></script>
</body>
</html>
