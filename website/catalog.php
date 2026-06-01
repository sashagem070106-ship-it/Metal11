<?php
$pageTitle = 'Каталог профнастила';
require_once 'components/core.php';
require_once 'components/header.php';

$db = getDB();

// Получение параметров фильтрации и сортировки
$type_filter = $_GET['type'] ?? '';
$thickness_filter = $_GET['thickness'] ?? '';
$color_filter = $_GET['color'] ?? '';
$stock_filter = $_GET['stock'] ?? '';
$sort = $_GET['sort'] ?? 'popular';

// Базовый запрос
$sql = "SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.is_active = 1";
$params = [];

// Фильтр по типу
if (!empty($type_filter)) {
    $sql .= " AND p.type = ?";
    $params[] = $type_filter;
}

// Фильтр по толщине
if (!empty($thickness_filter)) {
    $sql .= " AND p.thickness = ?";
    $params[] = (float)$thickness_filter;
}

// Фильтр по цвету
if (!empty($color_filter)) {
    $sql .= " AND p.color = ?";
    $params[] = $color_filter;
}

// Фильтр по наличию
if ($stock_filter === 'instock') {
    $sql .= " AND p.quantity > 0";
} elseif ($stock_filter === 'preorder') {
    $sql .= " AND p.quantity = 0";
}

// Сортировка
switch ($sort) {
    case 'price_asc':
        $sql .= " ORDER BY p.price ASC";
        break;
    case 'price_desc':
        $sql .= " ORDER BY p.price DESC";
        break;
    case 'thickness_asc':
        $sql .= " ORDER BY p.thickness ASC";
        break;
    case 'thickness_desc':
        $sql .= " ORDER BY p.thickness DESC";
        break;
    case 'popular':
    default:
        $sql .= " ORDER BY p.sales_count DESC, p.id DESC";
        break;
}

$stmt = $db->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Уникальные значения для фильтров
$thicknesses = $db->query("SELECT DISTINCT thickness FROM products WHERE thickness IS NOT NULL AND is_active=1 ORDER BY thickness")->fetchAll();
$colors = $db->query("SELECT DISTINCT color FROM products WHERE color IS NOT NULL AND color != '' AND is_active=1 ORDER BY color")->fetchAll();
$total_products = count($products);
?>

<main class="container">
    <div style="margin-bottom: 1.5rem; color: #1f5f7a;">
        <a href="index.php" style="color: #1f5f7a; text-decoration: none;">Главная</a> <span style="margin: 0 0.5rem;">›</span> 
        <span style="font-weight: 600;">Каталог профнастила</span>
    </div>

    <h1 class="catalog-main-title">Каталог профнастила</h1>
    <div class="catalog-subtitle">В наличии на складе в Омске. Более 20 видов покрытий и цветов RAL.</div>

    <!-- Форма фильтров -->
    <form method="GET" action="" class="catalog-filters">
        <div class="filter-group">
            <span class="filter-label">Тип</span>
            <select name="type" class="filter-select" onchange="this.form.submit()">
                <option value="">Все типы</option>
                <option value="wall" <?= $type_filter == 'wall' ? 'selected' : '' ?>>Стеновой</option>
                <option value="roof" <?= $type_filter == 'roof' ? 'selected' : '' ?>>Кровельный</option>
                <option value="load-bearing" <?= $type_filter == 'load-bearing' ? 'selected' : '' ?>>Несущий</option>
                <option value="universal" <?= $type_filter == 'universal' ? 'selected' : '' ?>>Универсальный</option>
            </select>
        </div>
        <div class="filter-group">
            <span class="filter-label">Толщина</span>
            <select name="thickness" class="filter-select" onchange="this.form.submit()">
                <option value="">Любая</option>
                <?php foreach ($thicknesses as $t): ?>
                    <option value="<?= e($t['thickness']) ?>" <?= $thickness_filter == $t['thickness'] ? 'selected' : '' ?>>
                        <?= e($t['thickness']) ?> мм
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="filter-group">
            <span class="filter-label">Цвет</span>
            <select name="color" class="filter-select" onchange="this.form.submit()">
                <option value="">Все цвета</option>
                <?php foreach ($colors as $c): ?>
                    <option value="<?= e($c['color']) ?>" <?= $color_filter == $c['color'] ? 'selected' : '' ?>>
                        <?= e($c['color']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="filter-group">
            <span class="filter-label">Наличие</span>
            <select name="stock" class="filter-select" onchange="this.form.submit()">
                <option value="">Все</option>
                <option value="instock" <?= $stock_filter == 'instock' ? 'selected' : '' ?>>В наличии</option>
                <option value="preorder" <?= $stock_filter == 'preorder' ? 'selected' : '' ?>>Под заказ</option>
            </select>
        </div>
    </form>

    <!-- Быстрые ссылки на категории -->
    <div class="catalog-categories">
        <a href="?type=wall" class="category-tag <?= $type_filter == 'wall' ? 'active' : '' ?>">Стеновой С-8</a>
        <a href="?type=roof" class="category-tag <?= $type_filter == 'roof' ? 'active' : '' ?>">Кровельный МП-20</a>
        <a href="?type=load-bearing" class="category-tag <?= $type_filter == 'load-bearing' ? 'active' : '' ?>">Несущий Н-60</a>
        <a href="?type=universal" class="category-tag <?= $type_filter == 'universal' ? 'active' : '' ?>">Универсальный С-21</a>
        <a href="?stock=instock" class="category-tag">В наличии</a>
        <a href="?" class="category-tag">Сбросить фильтры</a>
    </div>

    <!-- Сортировка и количество товаров -->
    <div class="catalog-toolbar">
        <div class="total-products">Найдено <?= $total_products ?> товаров</div>
        <div class="sort-group">
            <span>Сортировать:</span>
            <select name="sort" class="filter-select" onchange="window.location.href='?<?= http_build_query(array_merge($_GET, ['sort' => this.value])) ?>'">
                <option value="popular" <?= $sort == 'popular' ? 'selected' : '' ?>>по популярности</option>
                <option value="price_asc" <?= $sort == 'price_asc' ? 'selected' : '' ?>>по цене (возр.)</option>
                <option value="price_desc" <?= $sort == 'price_desc' ? 'selected' : '' ?>>по цене (убыв.)</option>
                <option value="thickness_asc" <?= $sort == 'thickness_asc' ? 'selected' : '' ?>>по толщине (возр.)</option>
                <option value="thickness_desc" <?= $sort == 'thickness_desc' ? 'selected' : '' ?>>по толщине (убыв.)</option>
            </select>
        </div>
    </div>

    <!-- Список товаров -->
    <div class="catalog-grid-large">
        <?php if (empty($products)): ?>
            <p style="text-align:center; width:100%;">Товаров не найдено. Попробуйте изменить фильтры.</p>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
                <?php
                $badge = '';
                if ($product['is_hit']) $badge = 'Хит продаж';
                elseif ($product['is_new']) $badge = 'Новинка';
                if ($product['old_price'] && $product['old_price'] > $product['price']) $badge = 'Акция';
                ?>
                <div class="product-card">
                    <?php if ($badge): ?>
                        <div class="product-badge" style="background: <?= $badge == 'Акция' ? '#d44c2f' : ($badge == 'Новинка' ? '#1f5f7a' : '#ffaa33') ?>; color: white;">
                            <?= e($badge) ?>
                        </div>
                    <?php endif; ?>
                    <!-- Для изображений можно использовать заглушки, либо добавить поле image в БД -->
                    <div class="product-img img<?= ($product['id'] % 8) + 1 ?>"></div>
                    <div class="product-info">
                        <div class="product-title"><?= e($product['name']) ?></div>
                        <div class="product-desc"><?= e($product['short_description'] ?: $product['category_name'] . ', ' . ($product['coating'] ?: 'оцинкованный')) ?></div>
                        <div class="product-specs">
                            <?php if ($product['thickness']): ?>
                                <span class="spec-item">📏 толщина <?= e($product['thickness']) ?> мм</span>
                            <?php endif; ?>
                            <?php if ($product['color']): ?>
                                <span class="spec-item">🎨 <?= e($product['color']) ?></span>
                            <?php endif; ?>
                            <span class="spec-item"><?= $product['quantity'] > 0 ? '✅ в наличии' : '⏳ под заказ' ?></span>
                        </div>
                        <div class="product-price">
                            <?= number_format($product['price'], 0, '', ' ') ?> ₽/м²
                            <?php if ($product['old_price']): ?>
                                <small style="text-decoration:line-through; color:#999;"><?= number_format($product['old_price'], 0, '', ' ') ?> ₽</small>
                            <?php endif; ?>
                        </div>
                        <a href="#" class="btn-small">Подробнее</a>
                        <?php if (isLoggedIn()): ?>
                            <a href="cart.php?add=<?= $product['id'] ?>&name=<?= urlencode($product['name']) ?>&price=<?= $product['price'] ?>" class="btn-cart" style="display: block; text-align: center; text-decoration: none;">➕ В корзину</a>
                        <?php else: ?>
                            <a href="login.php" class="btn-cart" style="display: block; text-align: center; text-decoration: none;">🔑 Войдите, чтобы добавить</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <?php include 'components/info-block.php'; ?>
</main>

<?php require_once 'components/footer.php'; ?>