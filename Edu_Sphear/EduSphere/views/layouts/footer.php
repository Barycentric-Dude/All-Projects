        </main>
    </div>
    <footer class="footer py-3 bg-light mt-auto">
        <div class="container text-center">
            <span class="text-muted">&copy; <?= date('Y') ?> <?= SITE_NAME ?>. All rights reserved. v<?= APP_VERSION ?></span>
        </div>
    </footer>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="<?= assetUrl('js/app.js') ?>"></script>
    <?php if (isset($extra_js)): foreach ((array)$extra_js as $js): ?>
    <script src="<?= $js ?>"></script>
    <?php endforeach; endif; ?>
</body>
</html>
