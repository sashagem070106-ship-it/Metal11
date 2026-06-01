<?php
$pageTitle = 'Услуги';
require_once 'components/core.php';
require_once 'components/header.php';

// Обработка отправки формы (если POST запрос)
$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['service_form'])) {
    $service_type = $_POST['service_type'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $params = $_POST['params'] ?? [];
    $total_price = $_POST['total_price'] ?? 0;
    
    if (empty($name) || empty($phone)) {
        $error = 'Пожалуйста, укажите имя и телефон';
    } else {
        // Формируем письмо администратору
        $to = $siteConfig['email'];
        $subject = "Заявка на услугу: $service_type";
        $message = "Имя: $name\nТелефон: $phone\nУслуга: $service_type\nПараметры: " . print_r($params, true) . "\nИтоговая стоимость: $total_price руб.";
        $headers = "From: no-reply@{$_SERVER['HTTP_HOST']}\r\nReply-To: $email\r\n";
        if (mail($to, $subject, $message, $headers)) {
            $success = 'Заявка отправлена! Мы свяжемся с вами в ближайшее время.';
        } else {
            $error = 'Ошибка отправки. Пожалуйста, позвоните нам.';
        }
    }
}
?>

<main class="container">
    <div style="margin-bottom: 1.5rem; color: #1f5f7a;">
        <a href="index.php" style="color: #1f5f7a; text-decoration: none;">Главная</a> <span style="margin: 0 0.5rem;">›</span> 
        <span style="font-weight: 600;">Услуги</span>
    </div>

    <h1 class="services-main-title">Услуги</h1>
    <div class="services-subtitle">Профессиональная работа с профнастилом в Омске. Быстро, качественно, с гарантией.</div>

    <?php if ($success): ?>
        <div style="background: #efe; border: 2px solid #4caf50; color: #2e7d32; padding: 1rem; border-radius: 15px; margin-bottom: 1.5rem;">
            <?= e($success) ?>
        </div>
    <?php elseif ($error): ?>
        <div style="background: #fee; border: 2px solid #f44; color: #c33; padding: 1rem; border-radius: 15px; margin-bottom: 1.5rem;">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <div class="services-grid">
        <!-- Услуга 1: Резка профнастила -->
        <div class="service-card">
            <div class="service-img service-img-1">
                <div class="service-icon">✂️</div>
            </div>
            <div class="service-content">
                <h3 class="service-title">Резка профнастила</h3>
                <p class="service-desc">Точный раскрой листов любого размера на профессиональном оборудовании.</p>
                <ul class="service-features">
                    <li><span>📐</span> Точность ±1 мм</li>
                    <li><span>⚙️</span> Без заусенцев</li>
                    <li><span>🔄</span> Любая геометрия</li>
                </ul>
                <div class="service-price">от 50 ₽/рез</div>
                <a href="#" class="btn-service" data-service="cutting">Заказать резку</a>
            </div>
        </div>

        <!-- Услуга 2: Гибка металла -->
        <div class="service-card">
            <div class="service-img service-img-2">
                <div class="service-icon">🔧</div>
            </div>
            <div class="service-content">
                <h3 class="service-title">Гибка металла</h3>
                <p class="service-desc">Изготовление доборных элементов, коньков, карнизов, отливов по вашим размерам.</p>
                <ul class="service-features">
                    <li><span>📏</span> Длина до 3 м</li>
                    <li><span>🎨</span> В цвет профнастила</li>
                    <li><span>🔨</span> Любой угол гиба</li>
                </ul>
                <div class="service-price">от 300 ₽/пог.м</div>
                <a href="#" class="btn-service" data-service="bending">Рассчитать гибку</a>
            </div>
        </div>

        <!-- Услуга 3: Доставка по Омску -->
        <div class="service-card">
            <div class="service-img service-img-3">
                <div class="service-icon">🚚</div>
            </div>
            <div class="service-content">
                <h3 class="service-title">Доставка по Омску</h3>
                <p class="service-desc">Собственный автопарк. Быстрая и аккуратная доставка до объекта.</p>
                <ul class="service-features">
                    <li><span>⏱️</span> От 2 часов</li>
                    <li><span>🏗️</span> Манипулятор</li>
                    <li><span>📦</span> Разгрузка входит</li>
                </ul>
                <div class="service-price">от 500 ₽</div>
                <a href="#" class="btn-service" data-service="delivery">Заказать доставку</a>
            </div>
        </div>

        <!-- Услуга 4: Монтаж кровли -->
        <div class="service-card">
            <div class="service-img service-img-4">
                <div class="service-icon">🏠</div>
            </div>
            <div class="service-content">
                <h3 class="service-title">Монтаж кровли</h3>
                <p class="service-desc">Профессиональная укладка профнастила на кровлю любой сложности.</p>
                <ul class="service-features">
                    <li><span>👷</span> Бригады с опытом</li>
                    <li><span>📋</span> Смета бесплатно</li>
                    <li><span>🔩</span> Все материалы</li>
                </ul>
                <div class="service-price">от 450 ₽/м²</div>
                <a href="#" class="btn-service" data-service="roofing">Вызвать замерщика</a>
            </div>
        </div>

        <!-- Услуга 5: Заборы под ключ -->
        <div class="service-card">
            <div class="service-img service-img-5">
                <div class="service-icon">🚧</div>
            </div>
            <div class="service-content">
                <h3 class="service-title">Заборы под ключ</h3>
                <p class="service-desc">Установка ограждений из профнастила с металлическими столбами.</p>
                <ul class="service-features">
                    <li><span>⛏️</span> Бурение лунок</li>
                    <li><span>⚓</span> Бетонирование</li>
                    <li><span>🔧</span> Ворота и калитки</li>
                </ul>
                <div class="service-price">от 1800 ₽/пог.м</div>
                <a href="#" class="btn-service" data-service="fence">Рассчитать забор</a>
            </div>
        </div>

        <!-- Услуга 6: Проектирование -->
        <div class="service-card">
            <div class="service-img service-img-6">
                <div class="service-icon">📐</div>
            </div>
            <div class="service-content">
                <h3 class="service-title">Проектирование</h3>
                <p class="service-desc">Составление чертежей, раскладка листов, расчет материалов.</p>
                <ul class="service-features">
                    <li><span>📊</span> Раскрой оптимизация</li>
                    <li><span>💻</span> 3D-визуализация</li>
                    <li><span>📝</span> Спецификация</li>
                </ul>
                <div class="service-price">от 2000 ₽</div>
                <a href="#" class="btn-service" data-service="design">Заказать проект</a>
            </div>
        </div>
    </div>

    <div class="why-us">
        <h3>Почему омичи доверяют нам монтаж и резку</h3>
        <div class="why-us-grid">
            <div class="why-item">
                <div class="why-emoji">⚡</div>
                <h4>Скорость</h4>
                <p>Резка за 30 минут, монтаж от 1 дня</p>
            </div>
            <div class="why-item">
                <div class="why-emoji">🔨</div>
                <h4>Опыт</h4>
                <p>Более 10 лет на рынке Омска</p>
            </div>
            <div class="why-item">
                <div class="why-emoji">📋</div>
                <h4>Гарантия</h4>
                <p>На все работы до 3 лет</p>
            </div>
            <div class="why-item">
                <div class="why-emoji">🤝</div>
                <h4>Индивидуально</h4>
                <p>Учитываем все пожелания</p>
            </div>
        </div>
    </div>

    <?php include 'components/info-block.php'; ?>
</main>

<!-- Модальное окно для калькулятора -->
<div id="modal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2 id="modal-title">Расчёт стоимости</h2>
        <form id="service-form" method="POST" action="">
            <input type="hidden" name="service_form" value="1">
            <input type="hidden" name="service_type" id="service_type">
            <input type="hidden" name="total_price" id="total_price">
            
            <div id="dynamic-fields"></div>
            
            <div class="form-group">
                <label>Ваше имя *</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Телефон *</label>
                <input type="tel" name="phone" required>
            </div>
            <div class="form-group">
                <label>Email (для ответа)</label>
                <input type="email" name="email">
            </div>
            <div id="total-display" style="font-size: 1.8rem; font-weight: bold; margin: 1rem 0; color: #0f4e6b;"></div>
            <button type="submit" class="btn-submit">Отправить заявку</button>
        </form>
    </div>
</div>

<style>
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.5);
}
.modal-content {
    background-color: #fefefe;
    margin: 5% auto;
    padding: 2rem;
    border: 2px solid #ffaa33;
    border-radius: 30px;
    width: 90%;
    max-width: 600px;
    position: relative;
}
.close {
    position: absolute;
    right: 25px;
    top: 15px;
    font-size: 2rem;
    font-weight: bold;
    cursor: pointer;
}
.close:hover {
    color: #d44c2f;
}
.modal-content .form-group {
    margin-bottom: 1rem;
}
.modal-content input, .modal-content select {
    width: 100%;
    padding: 0.8rem;
    border: 2px solid #d0dee7;
    border-radius: 15px;
}
.calc-field-group {
    margin-bottom: 1rem;
    display: flex;
    gap: 1rem;
    align-items: center;
    flex-wrap: wrap;
}
.calc-field-group label {
    width: 150px;
    font-weight: 600;
}
.calc-field-group input {
    flex: 1;
}
</style>

<script>
// Конфигурация цен для услуг
const servicePrices = {
    cutting: { base: 50, unit: 'рез' },       // резка: 50 руб за рез
    bending: { base: 300, unit: 'пог.м' },    // гибка: 300 руб за погонный метр
    delivery: { base: 500, unit: 'доставка', tariffs: { city: 500, region: 1000 } },
    roofing: { base: 450, unit: 'м²' },       // монтаж кровли: 450 руб/м²
    fence: { base: 1800, unit: 'пог.м' },     // забор: 1800 руб/пог.м
    design: { base: 2000, unit: 'проект' }
};

// Получить элементы
const modal = document.getElementById('modal');
const modalTitle = document.getElementById('modal-title');
const dynamicFields = document.getElementById('dynamic-fields');
const totalDisplay = document.getElementById('total-display');
const totalPriceInput = document.getElementById('total_price');
const serviceTypeInput = document.getElementById('service_type');
const serviceForm = document.getElementById('service-form');

// Открыть модальное окно с определённой услугой
document.querySelectorAll('.btn-service').forEach(btn => {
    btn.addEventListener('click', (e) => {
        e.preventDefault();
        const service = btn.dataset.service;
        serviceTypeInput.value = service;
        loadForm(service);
        modal.style.display = 'block';
    });
});

// Закрыть модальное окно
document.querySelector('.close').addEventListener('click', () => {
    modal.style.display = 'none';
});
window.addEventListener('click', (e) => {
    if (e.target == modal) modal.style.display = 'none';
});

// Загрузка полей формы в зависимости от услуги
function loadForm(service) {
    let html = '';
    let title = '';
    
    switch(service) {
        case 'cutting':
            title = 'Резка профнастила';
            html = `
                <div class="calc-field-group">
                    <label>Количество резов:</label>
                    <input type="number" id="cuts" value="1" min="1" step="1">
                </div>
            `;
            break;
        case 'bending':
            title = 'Гибка металла';
            html = `
                <div class="calc-field-group">
                    <label>Длина (пог.м):</label>
                    <input type="number" id="length" value="1" min="0.5" step="0.5">
                </div>
                <div class="calc-field-group">
                    <label>Количество гибов:</label>
                    <input type="number" id="bends" value="1" min="1" step="1">
                </div>
            `;
            break;
        case 'delivery':
            title = 'Доставка';
            html = `
                <div class="calc-field-group">
                    <label>Зона доставки:</label>
                    <select id="zone">
                        <option value="city">По Омску (500 руб)</option>
                        <option value="region">Область (1000 руб)</option>
                    </select>
                </div>
                <div class="calc-field-group">
                    <label>Вес груза (кг):</label>
                    <input type="number" id="weight" value="500" min="0" step="100">
                </div>
                <small>Стоимость может быть скорректирована менеджером при превышении веса.</small>
            `;
            break;
        case 'roofing':
            title = 'Монтаж кровли';
            html = `
                <div class="calc-field-group">
                    <label>Площадь кровли (м²):</label>
                    <input type="number" id="area" value="50" min="10" step="10">
                </div>
                <div class="calc-field-group">
                    <label>Сложность:</label>
                    <select id="complexity">
                        <option value="1">Простая (от 450 руб/м²)</option>
                        <option value="1.2">Средняя (от 540 руб/м²)</option>
                        <option value="1.5">Сложная (от 675 руб/м²)</option>
                    </select>
                </div>
            `;
            break;
        case 'fence':
            title = 'Забор под ключ';
            html = `
                <div class="calc-field-group">
                    <label>Длина забора (пог.м):</label>
                    <input type="number" id="length" value="20" min="5" step="5">
                </div>
                <div class="calc-field-group">
                    <label>Высота (м):</label>
                    <select id="height">
                        <option value="1.5">1.5 м (от 1800 руб/пог.м)</option>
                        <option value="2.0">2.0 м (от 2200 руб/пог.м)</option>
                        <option value="2.5">2.5 м (от 2600 руб/пог.м)</option>
                    </select>
                </div>
            `;
            break;
        case 'design':
            title = 'Проектирование';
            html = `
                <div class="calc-field-group">
                    <label>Площадь объекта (м²):</label>
                    <input type="number" id="area" value="100" min="10" step="10">
                </div>
                <div class="calc-field-group">
                    <label>Тип проекта:</label>
                    <select id="project_type">
                        <option value="simple">Простой (от 2000 руб)</option>
                        <option value="complex">Сложный (от 5000 руб)</option>
                    </select>
                </div>
            `;
            break;
    }
    
    dynamicFields.innerHTML = html;
    modalTitle.innerText = title;
    
    // Добавить обработчики событий для расчёта
    const inputs = dynamicFields.querySelectorAll('input, select');
    inputs.forEach(input => {
        input.addEventListener('input', () => calculatePrice(service));
        input.addEventListener('change', () => calculatePrice(service));
    });
    calculatePrice(service);
}

function calculatePrice(service) {
    let total = 0;
    let priceInfo = '';
    
    switch(service) {
        case 'cutting':
            const cuts = parseFloat(document.getElementById('cuts')?.value) || 0;
            total = cuts * 50;
            priceInfo = `${cuts} резов × 50 руб = ${total} руб`;
            break;
        case 'bending':
            const length = parseFloat(document.getElementById('length')?.value) || 0;
            const bends = parseFloat(document.getElementById('bends')?.value) || 0;
            total = length * 300 * bends;
            priceInfo = `${length} пог.м × 300 руб × ${bends} гиб(ов) = ${total} руб`;
            break;
        case 'delivery':
            const zone = document.getElementById('zone')?.value;
            let baseDelivery = zone === 'city' ? 500 : 1000;
            const weight = parseFloat(document.getElementById('weight')?.value) || 0;
            let extra = 0;
            if (weight > 1000) extra = Math.ceil((weight - 1000) / 500) * 200;
            total = baseDelivery + extra;
            priceInfo = `Доставка: ${baseDelivery} руб${extra > 0 ? ` + перегруз ${extra} руб` : ''} = ${total} руб`;
            break;
        case 'roofing':
            const area = parseFloat(document.getElementById('area')?.value) || 0;
            const complexity = parseFloat(document.getElementById('complexity')?.value) || 1;
            total = area * 450 * complexity;
            priceInfo = `${area} м² × 450 руб × коэфф.${complexity} = ${total} руб`;
            break;
        case 'fence':
            const fenceLength = parseFloat(document.getElementById('length')?.value) || 0;
            const heightPrice = parseFloat(document.getElementById('height')?.value) || 1800;
            total = fenceLength * heightPrice;
            priceInfo = `${fenceLength} пог.м × ${heightPrice} руб = ${total} руб`;
            break;
        case 'design':
            const designArea = parseFloat(document.getElementById('area')?.value) || 0;
            const projectType = document.getElementById('project_type')?.value;
            let baseDesign = projectType === 'simple' ? 2000 : 5000;
            total = baseDesign + (designArea > 100 ? Math.ceil((designArea - 100) / 50) * 500 : 0);
            priceInfo = `Базово ${baseDesign} руб + доп. за площадь = ${total} руб`;
            break;
    }
    
    totalDisplay.innerText = `Итого: ${total.toLocaleString()} руб`;
    totalPriceInput.value = total;
}
</script>

<?php require_once 'components/footer.php'; ?>