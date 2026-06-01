<?php
$pageTitle = 'Главная';
require_once 'components/core.php';
require_once 'components/header.php';
?>

<main class="container">
    <section class="hero">
        <h2>Профнастил в <?php echo e($siteConfig['city']); ?>е<br>от производителя</h2>
        <p>СтальСтандарт — собственный склад в Советском районе. Кровельный, стеновой, несущий. В наличии и под заказ.</p>
        
        <?php if (isLoggedIn()): ?>
            <?php $user = getCurrentUser(); ?>
            <div style="margin-bottom: 1.5rem; padding: 1rem; background: rgba(255,255,255,0.2); border-radius: 15px; display: inline-block;">
                <span style="font-size: 1.2rem;"> Добро пожаловать, <strong><?php echo e($user['full_name'] ?: $user['username']); ?></strong>!</span>
            </div>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="profile.php" class="btn" style="background: #1f5f7a; box-shadow: 0 8px 0 #0b4055;"> Личный кабинет</a>
                <a href="catalog.php" class="btn"> Перейти в каталог</a>
            </div>
        <?php else: ?>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="login.php" class="btn"> Войти в аккаунт</a>
                <a href="register.php" class="btn" style="background: #1f5f7a; box-shadow: 0 8px 0 #0b4055;"> Зарегистрироваться</a>
                <a href="catalog.php" class="btn" style="background: #ffaa33; box-shadow: 0 8px 0 #b1620f;"> Смотреть каталог</a>
            </div>
        <?php endif; ?>
    </section>

    <div class="features">
        <div class="feature-item">
            <div class="emoji">🏭</div>
            <h3>Омский склад</h3>
            <p>ул. 2-я Солнечная, 23 — всегда под рукой. Забрать сегодня.</p>
        </div>
        <div class="feature-item">
            <div class="emoji">🚚</div>
            <h3>Доставка по городу</h3>
            <p>От 2 часов. В любую точку Омска и области, аккуратно.</p>
        </div>
        <div class="feature-item">
            <div class="emoji">✂️</div>
            <h3>Резка в размер</h3>
            <p>Точный раскрой на складе — без отходов и лишних метров.</p>
        </div>
        <div class="feature-item">
            <div class="emoji">⭐</div>
            <h3>Скидки оптом</h3>
            <p>Для строительных бригад и СНТ — индивидуальные условия.</p>
        </div>
    </div>

    
    <h2 class="section-title">Популярный профнастил в Омске</h2>
    <div class="catalog-grid">
        <div class="product-card">
            <div class="product-img img1"></div>
            <div class="product-info">
                <div class="product-title">С-8 (0.45 мм)</div>
                <div class="product-desc">стеновой, оцинк. + полимер</div>
                <div class="product-price">520 ₽/м² <small>опт от 450</small></div>
                <a href="#" class="btn-small">Подробнее</a>
                <?php if (isLoggedIn()): ?>
                    <a href="cart.php?add=c8-045&name=С-8 (0.45 мм)&price=520" class="btn-cart" style="display: block; text-align: center; text-decoration: none; margin-top: 0.8rem;">➕ В корзину</a>
                <?php else: ?>
                    <a href="login.php" class="btn-cart" style="display: block; text-align: center; text-decoration: none; margin-top: 0.8rem;">🔑 Войдите, чтобы добавить</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="product-card">
            <div class="product-img img2"></div>
            <div class="product-info">
                <div class="product-title">МП-20 (0.5 мм)</div>
                <div class="product-desc">кровельный, RAL 3005</div>
                <div class="product-price">660 ₽/м² <small>в наличии</small></div>
                <a href="#" class="btn-small">Подробнее</a>
                <?php if (isLoggedIn()): ?>
                    <a href="cart.php?add=mp20-05&name=МП-20 (0.5 мм)&price=660" class="btn-cart" style="display: block; text-align: center; text-decoration: none; margin-top: 0.8rem;">➕ В корзину</a>
                <?php else: ?>
                    <a href="login.php" class="btn-cart" style="display: block; text-align: center; text-decoration: none; margin-top: 0.8rem;">🔑 Войдите, чтобы добавить</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="product-card">
            <div class="product-img img3"></div>
            <div class="product-info">
                <div class="product-title">Н-60 (0.7 мм)</div>
                <div class="product-desc">несущий, для перекрытий</div>
                <div class="product-price">890 ₽/м² <small>под заказ</small></div>
                <a href="#" class="btn-small">Подробнее</a>
                <?php if (isLoggedIn()): ?>
                    <a href="cart.php?add=n60-07&name=Н-60 (0.7 мм)&price=890" class="btn-cart" style="display: block; text-align: center; text-decoration: none; margin-top: 0.8rem;">➕ В корзину</a>
                <?php else: ?>
                    <a href="login.php" class="btn-cart" style="display: block; text-align: center; text-decoration: none; margin-top: 0.8rem;">🔑 Войдите, чтобы добавить</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="product-card">
            <div class="product-img img4"></div>
            <div class="product-info">
                <div class="product-title">С-21 (0.5 мм)</div>
                <div class="product-desc">универсальный, коричневый</div>
                <div class="product-price">610 ₽/м² <small>акция</small></div>
                <a href="#" class="btn-small">Подробнее</a>
                <?php if (isLoggedIn()): ?>
                    <a href="cart.php?add=s21-05&name=С-21 (0.5 мм)&price=610" class="btn-cart" style="display: block; text-align: center; text-decoration: none; margin-top: 0.8rem;">➕ В корзину</a>
                <?php else: ?>
                    <a href="login.php" class="btn-cart" style="display: block; text-align: center; text-decoration: none; margin-top: 0.8rem;">🔑 Войдите, чтобы добавить</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    
    <?php if (!isLoggedIn()): ?>
    <div style="background: linear-gradient(135deg, #ffaa33 0%, #ffbb4d 100%); border-radius: 30px; padding: 2rem; margin: 2rem 0; text-align: center;">
        <h3 style="color: #0b2b40; font-size: 1.8rem; margin-bottom: 1rem;">✨ Зарегистрируйтесь и получите преимущества!</h3>
        <p style="color: #0b2b40; margin-bottom: 1.5rem;">Создайте аккаунт, чтобы отслеживать заказы, получать персональные скидки и быстрее оформлять покупки.</p>
        <a href="register.php" class="btn" style="background: #0b2b40; color: #ffaa33; box-shadow: 0 8px 0 #05212e;">Создать аккаунт →</a>
    </div>
    <?php endif; ?>
    
    
    <?php if (isLoggedIn()): ?>
    <?php 
        $cartCount = getCartCount();
        $user = getCurrentUser();
    ?>
    <div style="background: linear-gradient(135deg, #1f5f7a 0%, #0b2b40 100%); border-radius: 30px; padding: 2rem; margin: 2rem 0; color: white; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h3 style="font-size: 1.6rem; margin-bottom: 0.5rem;">👋 С возвращением, <?php echo e($user['full_name'] ?: $user['username']); ?>!</h3>
            <p style="opacity: 0.9;">У вас в корзине <strong><?php echo e($cartCount); ?></strong> товар(ов). Продолжите покупки или оформите заказ.</p>
        </div>
        <div style="display: flex; gap: 1rem;">
            <a href="cart.php" class="btn" style="background: #ffaa33; color: #0b2b40;">🛒 Перейти в корзину (<?php echo e($cartCount); ?>)</a>
            <a href="catalog.php" class="btn" style="background: #ffaa33; color: #0b2b40;">📦 Продолжить покупки</a>
        </div>
    </div>
    <?php endif; ?>

    
    <?php include 'components/info-block.php'; ?>
</main>

<?php require_once 'components/footer.php'; ?>