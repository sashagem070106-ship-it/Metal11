<?php

?>
    <footer class="footer">
        <div class="footer-content">
            <div class="copy">© <?php echo date('Y'); ?> <?php echo e($siteConfig['name']); ?> — профнастил в <?php echo e($siteConfig['city']); ?>е</div>
            <div class="city"><?php echo e($siteConfig['region']); ?>, г. <?php echo e($siteConfig['city']); ?></div>
            <div><a href="tel:<?php echo e($siteConfig['phone_link']); ?>" style="color:#ffaa33; font-weight:600;"><?php echo e($siteConfig['phone']); ?></a></div>
        </div>
    </footer>
</body>
</html>