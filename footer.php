</main>
<footer class="py-4 mt-5 customer-footer">
    <?php $footerSettings = get_settings($pdo); ?>
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
        <span>&copy; <?= date('Y') ?> <?= h($footerSettings['business_name'] ?? APP_NAME) ?>. Trendy ukay finds and easy online ordering.</span>
        <span><i class="fa-solid fa-location-dot"></i> <?= h($footerSettings['business_address'] ?? '') ?></span>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>
</body>
</html>
