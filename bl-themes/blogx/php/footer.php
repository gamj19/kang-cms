<footer class="footer footer-modern">
    <div class="container">
        <div class="row align-items-center">
            <?php if (defined('BLUDIT_PRO')): ?>
                <div class="col-12 text-center">
                    <p class="m-0 text-uppercase"><?php echo $site->footer(); ?></p>
                </div>
            <?php else: ?>
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <p class="m-0 text-uppercase"><?php echo $site->footer(); ?></p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="m-0">
                        Powered by <strong>Kang CMS</strong>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</footer>
