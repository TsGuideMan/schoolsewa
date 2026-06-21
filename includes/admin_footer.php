    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js"></script>
<script src="<?= $asset_url ?>assets/js/script.js"></script>
<script src="<?= $asset_url ?>assets/js/bs-datepicker.js"></script>
<?php if (isset($extra_js)) echo $extra_js; ?>
<?php ob_end_flush(); ?>
</body>
</html>
