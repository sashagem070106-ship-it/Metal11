<?php
$pageTitle = 'Контакты';
require_once 'components/core.php';
require_once 'components/header.php';
?>

<main class="container">
    <div style="margin-bottom: 1.5rem; color: #1f5f7a;">
        <a href="index.php" style="color: #1f5f7a; text-decoration: none;">Главная</a> <span style="margin: 0 0.5rem;">›</span> 
        <span style="font-weight: 600;">Контакты</span>
    </div>

    
    <h1 class="contacts-main-title">Контакты</h1>
    <div class="contacts-subtitle">Как с нами связаться и где находится склад в Омске</div>

    
    <div class="contacts-grid">
        <div class="contact-card">
            <div class="contact-icon">📞</div>
            <h3>Телефон</h3>
            <p class="contact-large"><?php echo e($siteConfig['phone']); ?></p>
            <p>Ежедневно с 9:00 до 20:00</p>
            <p class="contact-small">Бесплатные консультации</p>
            <a href="tel:<?php echo e($siteConfig['phone_link']); ?>" class="contact-link">Позвонить сейчас</a>
        </div>

        <div class="contact-card">
            <div class="contact-icon">📧</div>
            <h3>Email</h3>
            <p class="contact-large"><?php echo e($siteConfig['email']); ?></p>
            <p>Для заявок и вопросов</p>
            <p class="contact-small">Отвечаем в течение 2 часов</p>
            <a href="mailto:<?php echo e($siteConfig['email']); ?>" class="contact-link">Написать письмо</a>
        </div>

        <div class="contact-card">
            <div class="contact-icon">📍</div>
            <h3>Адрес склада</h3>
            <p><?php echo e($siteConfig['address']); ?></p>
            <p>Территория промзоны</p>
            <p class="contact-small">Въезд со стороны ул. Нефтезаводской</p>
            <a href="#map" class="contact-link">Проложить маршрут</a>
        </div>

        <div class="contact-card">
            <div class="contact-icon">💬</div>
            <h3>Мессенджеры</h3>
            <p>WhatsApp: +7 (913) 123-45-67</p>
            <p>Telegram: @stalstd_omsk</p>
            <p class="contact-small">Отвечаем быстро</p>
            <a href="#" class="contact-link">Написать в WhatsApp</a>
        </div>
    </div>

    
    <div class="contact-main-block">
        <div class="contact-map" id="map">
            <h3><span>🗺️</span> Схема проезда</h3>
            <div class="map-placeholder">
                <div class="map-static">
                    <div class="big-pin">📍</div>
                    <p><?php echo e($siteConfig['address']); ?></p>
                    <p>Координаты: 55.0123° с.ш., 73.4567° в.д.</p>
                    <a href="#" class="btn-map">Открыть в Яндекс.Картах</a>
                    <div style="margin-top: 1rem; background: #e9f0f5; padding: 0.8rem; border-radius: 20px;">
                        🚗 Ориентир: остановка «ПО Полет», далее 300 м пешком
                    </div>
                </div>
            </div>
        </div>

        <div class="contact-form">
            <h3>✉️ Напишите нам</h3>
            <form method="POST" action="">
                <div class="form-group">
                    <input type="text" name="name" placeholder="Ваше имя">
                </div>
                <div class="form-group">
                    <input type="tel" name="phone" placeholder="Телефон">
                </div>
                <div class="form-group">
                    <input type="email" name="email" placeholder="Email">
                </div>
                <div class="form-group">
                    <textarea name="message" placeholder="Сообщение (укажите интересующий товар или вопрос)"></textarea>
                </div>
                <button type="submit" class="btn-submit">Отправить сообщение</button>
            </form>
            <p style="margin-top: 1rem; font-size: 0.9rem; color: #5a7f91;">
                Нажимая "Отправить", вы соглашаетесь с обработкой персональных данных
            </p>
        </div>
    </div>

    
    <div class="info-block" style="margin-top: 2rem;">
        <div class="info-text">
            <h3>🏢 СтальСтандарт в Омске</h3>
            <p><strong>Юридический адрес:</strong> 644123, <?php echo e($siteConfig['address']); ?>, офис 5</p>
            <p><strong>Фактический адрес склада:</strong> <?php echo e($siteConfig['address']); ?> (промзона)</p>
            
            <div style="margin: 2rem 0;">
                <h4 style="font-size: 1.5rem; color: #0b2b40; margin-bottom: 1rem;">Часы работы</h4>
                <div class="hours-table" style="padding: 0;">
                    <div class="hours-row">
                        <span class="hours-day">Понедельник - Пятница</span>
                        <span class="hours-time"><?php echo e($siteConfig['work_hours']['weekdays']); ?></span>
                    </div>
                    <div class="hours-row">
                        <span class="hours-day">Суббота</span>
                        <span class="hours-time"><?php echo e($siteConfig['work_hours']['weekend']); ?></span>
                    </div>
                    <div class="hours-row">
                        <span class="hours-day">Воскресенье</span>
                        <span class="hours-time"><?php echo e($siteConfig['work_hours']['weekend']); ?></span>
                    </div>
                    <div class="note">
                        * В праздничные дни возможны изменения, уточняйте по телефону
                    </div>
                </div>
            </div>

            <p><strong>Как проехать:</strong> От остановки «ПО Полет» автобусами 23, 45, 67 до остановки «2-я Солнечная», далее пешком 5 минут. Либо маршрутное такси 123 до проходной промзоны.</p>
        </div>
        <div class="info-map">
            <div class="map-pin">🚛</div>
            <div style="font-size: 1.3rem;">Схема проезда</div>
            <p style="margin-top: 1rem;">2-я Солнечная, 23<br>Омск, 644123</p>
            <div style="background: #adc9db; padding: 0.5rem; border-radius: 12px; margin-top: 0.8rem;">
                <strong>КПП:</strong> проходная №3, сразу направо
            </div>
        </div>
    </div>

    
    <div class="company-details">
        <h3 class="details-title">Реквизиты компании</h3>
        <div class="details-grid">
            <div class="details-item">
                <h4>ООО "СтальСтандарт"</h4>
                <p>ИНН <span class="detail-value">5504123456</span></p>
                <p>КПП <span class="detail-value">550401001</span></p>
                <p>ОГРН <span class="detail-value">1155543123456</span></p>
            </div>
            <div class="details-item">
                <h4>Банковские реквизиты</h4>
                <p>р/с <span class="detail-value">40702810123450001234</span></p>
                <p>к/с <span class="detail-value">30101810100000000789</span></p>
                <p>БИК <span class="detail-value">045209789</span></p>
                <p>Банк: ПАО "Омск-Банк"</p>
            </div>
            <div class="details-item">
                <h4>Для юридических лиц</h4>
                <p>Директор: Иванов Петр Сергеевич</p>
                <p>Действует на основании Устава</p>
                <p>Email для договоров: <span class="detail-value">b2b@stalstd.ru</span></p>
            </div>
        </div>
    </div>

    
    <div class="social-section">
        <h3 class="social-title">Мы в соцсетях</h3>
        <div class="social-icons">
            <a href="#" class="social-icon">📱</a>
            <a href="#" class="social-icon">📘</a>
            <a href="#" class="social-icon">📷</a>
            <a href="#" class="social-icon">▶️</a>
            <a href="#" class="social-icon">💬</a>
        </div>
        <p style="margin-top: 1.5rem; color: #235b72;">Подписывайтесь, чтобы быть в курсе акций и новинок</p>
    </div>

    <div class="calc-preview">
        <div class="calc-text">
            <h4>Остались вопросы?</h4>
            <p>Позвоните или напишите — мы поможем с выбором и рассчитаем заказ</p>
        </div>
        <a href="tel:<?php echo e($siteConfig['phone_link']); ?>" class="btn-calc">Позвонить →</a>
    </div>
</main>

<?php require_once 'components/footer.php'; ?>