<?php
$pageTitle = 'Доставка';
require_once 'components/core.php';
require_once 'components/header.php';
?>

<main class="container">
    <div style="margin-bottom: 1.5rem; color: #1f5f7a;">
        <a href="index.php" style="color: #1f5f7a; text-decoration: none;">Главная</a> <span style="margin: 0 0.5rem;">›</span> 
        <span style="font-weight: 600;">Доставка</span>
    </div>

    <h1 class="delivery-main-title">Доставка</h1>
    <div class="delivery-subtitle">Быстрая и надежная доставка профнастила по Омску и области</div>

    <div class="delivery-hero">
        <div class="delivery-hero-text">
            <h3>🚚 Доставим сегодня-завтра</h3>
            <p>Собственный автопарк. Аккуратная разгрузка. Работаем без выходных.</p>
        </div>
        <div class="delivery-hero-icon">🚛</div>
    </div>

    <h2 class="section-title">Тарифы на доставку</h2>
    <div class="delivery-tariffs">
        <div class="tariff-card">
            <div class="tariff-icon">🚐</div>
            <h3 class="tariff-title">Эконом</h3>
            <div class="tariff-price">500 ₽ <small>по Омску</small></div>
            <ul class="tariff-features">
                <li><span>✓</span> До 500 кг</li>
                <li><span>✓</span> Газель до 3 м</li>
                <li><span>✓</span> Разгрузка 1 час</li>
                <li><span>✓</span> На следующий день</li>
            </ul>
            <button class="btn-tariff" onclick="openDeliveryCalculator('Эконом', 500)">Заказать</button>
        </div>
        <div class="tariff-card">
            <div class="tariff-popular">ХИТ</div>
            <div class="tariff-icon">🚛</div>
            <h3 class="tariff-title">Оптима</h3>
            <div class="tariff-price">1000 ₽ <small>по городу</small></div>
            <ul class="tariff-features">
                <li><span>✓</span> До 1500 кг</li>
                <li><span>✓</span> Газель 4-5 м</li>
                <li><span>✓</span> Разгрузка 2 часа</li>
                <li><span>✓</span> В день заказа</li>
                <li><span>✓</span> Подъем на этаж</li>
            </ul>
            <button class="btn-tariff" onclick="openDeliveryCalculator('Оптима', 1000)">Заказать</button>
        </div>
        <div class="tariff-card">
            <div class="tariff-icon">🚚</div>
            <h3 class="tariff-title">Премиум</h3>
            <div class="tariff-price">2000 ₽ <small>область</small></div>
            <ul class="tariff-features">
                <li><span>✓</span> До 5 тонн</li>
                <li><span>✓</span> Манипулятор</li>
                <li><span>✓</span> До 100 км от Омска</li>
                <li><span>✓</span> Точное время</li>
                <li><span>✓</span> Краном разгрузка</li>
            </ul>
            <button class="btn-tariff" onclick="openDeliveryCalculator('Премиум', 2000)">Заказать</button>
        </div>
    </div>

    <!-- Блок онлайн-расчёта стоимости доставки -->
    <div class="calc-preview" id="calcBlock">
        <div class="calc-text">
            <h4>📦 Онлайн-расчёт доставки</h4>
            <p>Укажите параметры и получите точную стоимость</p>
        </div>
        <div style="flex:1; min-width:250px;">
            <label>Район / расстояние (км): 
                <select id="deliveryZone" style="width:100%; padding:0.6rem; margin-top:0.5rem;">
                    <option value="0">Центр (0-5 км)</option>
                    <option value="1">Советский (5-10 км)</option>
                    <option value="2">Кировский (10-15 км)</option>
                    <option value="3">Ленинский (10-15 км)</option>
                    <option value="4">Октябрьский (5-10 км)</option>
                    <option value="5">Амурский (15-20 км)</option>
                    <option value="custom">Свой вариант (км)</option>
                </select>
            </label>
            <div id="customDistanceDiv" style="display:none; margin-top:0.5rem;">
                <input type="number" id="customDistance" placeholder="Расстояние в км" style="width:100%; padding:0.6rem;">
            </div>
            <label style="margin-top:1rem; display:block;">Вес груза (кг): 
                <input type="number" id="calcWeight" value="500" style="width:100%; padding:0.6rem; margin-top:0.5rem;">
            </label>
            <label style="margin-top:1rem; display:block;">Тариф: 
                <select id="calcTariff" style="width:100%; padding:0.6rem;">
                    <option value="500">Эконом (база 500 ₽, до 500 кг, +10 ₽/км)</option>
                    <option value="1000" selected>Оптима (база 1000 ₽, до 1500 кг, +15 ₽/км)</option>
                    <option value="2000">Премиум (база 2000 ₽, до 5000 кг, +20 ₽/км, +5 ₽/кг свыше 2т)</option>
                </select>
            </label>
            <button id="calcDeliveryBtn" class="btn-calc" style="margin-top:1.5rem; font-size:1.2rem;">Рассчитать стоимость →</button>
            <div id="calcResult" style="margin-top:1rem; font-weight:bold; font-size:1.4rem; color:#0f4e6b;"></div>
        </div>
    </div>

    <div class="delivery-zones">
        <div class="zones-title"><span>📍</span> Зоны доставки по Омску</div>
        <div class="zones-grid">
            <div class="zone-item"><h4>Центр</h4><div class="zone-price">от 500 ₽</div><div class="zone-time">30-60 мин</div></div>
            <div class="zone-item"><h4>Советский</h4><div class="zone-price">от 500 ₽</div><div class="zone-time">40-70 мин</div></div>
            <div class="zone-item"><h4>Кировский</h4><div class="zone-price">от 600 ₽</div><div class="zone-time">50-80 мин</div></div>
            <div class="zone-item"><h4>Ленинский</h4><div class="zone-price">от 600 ₽</div><div class="zone-time">50-80 мин</div></div>
            <div class="zone-item"><h4>Октябрьский</h4><div class="zone-price">от 500 ₽</div><div class="zone-time">40-70 мин</div></div>
            <div class="zone-item"><h4>Амурский</h4><div class="zone-price">от 700 ₽</div><div class="zone-time">60-90 мин</div></div>
        </div>
    </div>

    <div class="delivery-process">
        <h2 class="section-title">Как мы доставляем</h2>
        <div class="process-steps">
            <div class="step"><div class="step-number">1</div><h4>Оформление заказа</h4><p>Звонок или онлайн-заявка. Менеджер уточняет адрес и время.</p></div>
            <div class="step"><div class="step-number">2</div><h4>Сборка и резка</h4><p>Готовим заказ на складе, нарезаем в размер, упаковываем.</p></div>
            <div class="step"><div class="step-number">3</div><h4>Погрузка</h4><p>Аккуратно грузим в машину, фиксируем для безопасности.</p></div>
            <div class="step"><div class="step-number">4</div><h4>Доставка</h4><p>Водитель выезжает и доставляет точно в срок.</p></div>
            <div class="step"><div class="step-number">5</div><h4>Разгрузка</h4><p>Помогаем разгрузить, поднимаем на этаж (по тарифу).</p></div>
        </div>
    </div>

    <div class="delivery-faq">
        <h3 class="faq-title">Частые вопросы о доставке</h3>
        <div class="faq-grid">
            <div class="faq-item"><div class="faq-question"><span>⏱️</span> Как быстро доставите?</div><div class="faq-answer">По Омску — от 2 часов, в область — день в день или на следующий.</div></div>
            <div class="faq-item"><div class="faq-question"><span>💰</span> Есть ли бесплатная доставка?</div><div class="faq-answer">Да! При заказе от 30 000 рублей доставка по Омску бесплатно.</div></div>
            <div class="faq-item"><div class="faq-question"><span>🔧</span> Разгружаете сами?</div><div class="faq-answer">Обязательно. Водитель помогает сгрузить материалы.</div></div>
            <div class="faq-item"><div class="faq-question"><span>📦</span> Доставляете в область?</div><div class="faq-answer">Да, работаем с Омским, Марьяновским, Любинским и другими районами.</div></div>
        </div>
    </div>

    <?php include 'components/info-block.php'; ?>
</main>

<script>
    // Переключение поля для своего расстояния
    const zoneSelect = document.getElementById('deliveryZone');
    const customDiv = document.getElementById('customDistanceDiv');
    zoneSelect.addEventListener('change', function() {
        customDiv.style.display = this.value === 'custom' ? 'block' : 'none';
    });
    
    // Функция для получения расстояния
    function getDistance() {
        if (zoneSelect.value === 'custom') {
            let km = parseFloat(document.getElementById('customDistance').value);
            return isNaN(km) ? 0 : km;
        }
        const distances = {0:5, 1:10, 2:15, 3:15, 4:10, 5:20};
        return distances[zoneSelect.value] || 10;
    }
    
    // Расчёт стоимости доставки
    function calculateDelivery() {
        let distance = getDistance();
        let weight = parseFloat(document.getElementById('calcWeight').value) || 0;
        let tariffBase = parseFloat(document.getElementById('calcTariff').value);
        let tariffName = document.getElementById('calcTariff').options[document.getElementById('calcTariff').selectedIndex].text;
        
        let extraWeight = 0;
        let perKm = 10;
        if (tariffBase === 500) { perKm = 10; extraWeight = weight > 500 ? (weight - 500) * 2 : 0; }
        else if (tariffBase === 1000) { perKm = 15; extraWeight = weight > 1500 ? (weight - 1500) * 3 : 0; }
        else if (tariffBase === 2000) { perKm = 20; extraWeight = weight > 2000 ? (weight - 2000) * 5 : 0; }
        
        let total = tariffBase + (distance * perKm) + extraWeight;
        total = Math.round(total);
        document.getElementById('calcResult').innerHTML = `💰 Итого: ${total} ₽`;
        return total;
    }
    
    document.getElementById('calcDeliveryBtn').addEventListener('click', calculateDelivery);
    
    // Функция для вызова калькулятора из тарифов (с предустановленным тарифом)
    function openDeliveryCalculator(tariffName, basePrice) {
        // Устанавливаем тариф в селекте
        const tariffSelect = document.getElementById('calcTariff');
        for(let i = 0; i < tariffSelect.options.length; i++) {
            if(tariffSelect.options[i].value == basePrice) {
                tariffSelect.selectedIndex = i;
                break;
            }
        }
        // Прокручиваем к блоку расчёта
        document.getElementById('calcBlock').scrollIntoView({ behavior: 'smooth' });
        // Автоматически рассчитываем
        calculateDelivery();
        // Дополнительно можно открыть форму заказа
        let phone = prompt('Оставьте ваш номер телефона для оформления доставки:', '+7');
        if(phone && phone.length > 5) {
            alert(`Спасибо! Ваша заявка на доставку (${tariffName}) принята. Мы свяжемся с вами по номеру ${phone}.`);
        }
    }
    
    // Вызов расчёта при изменении параметров
    document.getElementById('calcWeight').addEventListener('input', calculateDelivery);
    document.getElementById('calcTariff').addEventListener('change', calculateDelivery);
    zoneSelect.addEventListener('change', () => { setTimeout(calculateDelivery, 50); });
    if(document.getElementById('customDistance')) {
        document.getElementById('customDistance').addEventListener('input', calculateDelivery);
    }
    calculateDelivery(); // начальный расчёт
</script>

<?php require_once 'components/footer.php'; ?>