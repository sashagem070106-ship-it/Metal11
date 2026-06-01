<?php

?>
<div class="info-block">
    <div class="info-text">
        <h3>❄️ СтальСтандарт в <?php echo e($siteConfig['city']); ?>е</h3>
        <p>📍 Адрес склада: <?php echo e($siteConfig['address']); ?> (территория промзоны, въезд со стороны ул. Нефтезаводской).</p>
        <p>📞 Телефон: <strong><?php echo e($siteConfig['phone']); ?></strong> — консультация по размерам, цветам и наличию.</p>
        <p>⏰ Часы работы: Пн–Пт <?php echo e($siteConfig['work_hours']['weekdays']); ?>, Сб–Вс <?php echo e($siteConfig['work_hours']['weekend']); ?>.</p>
        <p><em>Работаем с частными лицами и организациями. Наличный и безналичный расчёт.</em></p>
        
        <?php if (!isLoggedIn()): ?>
        <div style="margin-top: 1.5rem;">
            <a href="login.php" style="display: inline-block; background: #ffaa33; color: #0b2b40; padding: 0.6rem 1.5rem; border-radius: 40px; text-decoration: none; font-weight: 600; margin-right: 1rem;">🔑 Войти</a>
            <a href="register.php" style="display: inline-block; background: #1f5f7a; color: white; padding: 0.6rem 1.5rem; border-radius: 40px; text-decoration: none; font-weight: 600;">📝 Регистрация</a>
        </div>
        <?php else: ?>
        <div style="margin-top: 1.5rem;">
            <a href="profile.php" style="display: inline-block; background: #ffaa33; color: #0b2b40; padding: 0.6rem 1.5rem; border-radius: 40px; text-decoration: none; font-weight: 600; margin-right: 1rem;">👤 Личный кабинет</a>
            <a href="cart.php" style="display: inline-block; background: #1f5f7a; color: white; padding: 0.6rem 1.5rem; border-radius: 40px; text-decoration: none; font-weight: 600;">🛒 Корзина (<?php echo getCartCount(); ?>)</a>
        </div>
        <?php endif; ?>
    </div>
    <div class="info-map">
        <div class="map-pin">📍</div>
        <div style="font-size: 1.3rem;">Карта проезда</div>
        <p style="margin-top: 1rem;">2-я Солнечная, 23<br><?php echo e($siteConfig['city']); ?>, 644123</p>
        <div style="background: #adc9db; padding: 0.5rem; border-radius: 12px; margin-top: 0.8rem;">🚗 схема проезда от остановки «ПО Полет»</div>
    </div>
</div>