    </div> <!-- End Main wrapper -->

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom Admin JS -->
    <script src="<?= ADMIN_ASSETS_URL ?>js/admin.js"></script>
    <script>window.INI_CSRF_TOKEN = <?= json_encode(csrf_token()) ?>;</script>
    <script src="<?= ADMIN_ASSETS_URL ?>js/admin-crud.js"></script>
    <script src="<?= ADMIN_ASSETS_URL ?>js/admin-actions.js"></script>
    <script src="<?= ADMIN_ASSETS_URL ?>js/admin-i18n.js"></script>

    <!-- Per-page extra JS (dynamic injection, safe for dashboard: empty skips) -->
    <?php if (!empty($extra_js) && is_array($extra_js)): foreach ($extra_js as $js): ?>
        <?php $js_url = str_replace('/assets/', ADMIN_ASSETS_URL, $js); ?>
        <script src="<?= htmlspecialchars($js_url) ?>"></script>
    <?php endforeach; endif; ?>
</body>
</html>
