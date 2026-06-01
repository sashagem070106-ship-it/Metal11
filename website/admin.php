<?php
require_once 'components/core.php';

// Проверка прав администратора
if (!isAdmin()) {
    header('Location: login.php');
    exit;
}

$db = getDB();
$message = '';
$error = '';

// Обработка POST-запросов
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Изменение статуса заказа
    if (isset($_POST['update_order_status'])) {
        $order_id = (int)$_POST['order_id'];
        $new_status = $_POST['status'];
        $stmt = $db->prepare("UPDATE orders SET status = ? WHERE id = ?");
        if ($stmt->execute([$new_status, $order_id])) {
            $message = "Статус заказа #$order_id обновлён";
        } else {
            $error = "Ошибка обновления статуса";
        }
    }
    // Удаление пользователя
    elseif (isset($_POST['delete_user'])) {
        $user_id = (int)$_POST['user_id'];
        if ($user_id == $_SESSION['user_id']) {
            $error = "Нельзя удалить себя";
        } else {
            $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
            if ($stmt->execute([$user_id])) {
                $message = "Пользователь удалён";
            } else {
                $error = "Ошибка удаления";
            }
        }
    }
    // Добавление товара
    elseif (isset($_POST['add_product'])) {
        $name = trim($_POST['name']);
        $sku = trim($_POST['sku']);
        $price = (float)$_POST['price'];
        $category_id = (int)$_POST['category_id'];
        $quantity = (int)$_POST['quantity'];
        $thickness = !empty($_POST['thickness']) ? (float)$_POST['thickness'] : null;
        $color = !empty($_POST['color']) ? $_POST['color'] : null;
        $type = $_POST['type'];
        $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9-]+/', '-', $name), '-'));
        
        if (empty($name) || empty($sku) || $price <= 0) {
            $error = "Заполните обязательные поля (название, артикул, цена)";
        } else {
            $stmt = $db->prepare("INSERT INTO products (category_id, sku, name, slug, price, quantity, thickness, color, type, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
            if ($stmt->execute([$category_id, $sku, $name, $slug, $price, $quantity, $thickness, $color, $type])) {
                $message = "Товар '$name' добавлен";
            } else {
                $error = "Ошибка добавления товара (возможно, артикул уже существует)";
            }
        }
    }
}

// Получение данных для отображения
$tab = $_GET['tab'] ?? 'orders';

// Фильтр заказов по статусу
$status_filter = $_GET['status'] ?? '';
$orders_sql = "SELECT o.*, u.username, u.full_name, u.email FROM orders o LEFT JOIN users u ON o.user_id = u.id";
if ($status_filter) {
    $orders_sql .= " WHERE o.status = :status";
    $orders_stmt = $db->prepare($orders_sql);
    $orders_stmt->execute(['status' => $status_filter]);
} else {
    $orders_stmt = $db->prepare($orders_sql);
    $orders_stmt->execute();
}
$orders = $orders_stmt->fetchAll();

// Список пользователей
$users = $db->query("SELECT id, username, email, full_name, phone, role, created_at FROM users ORDER BY id")->fetchAll();

// Категории для формы добавления товара
$categories = $db->query("SELECT id, name FROM categories ORDER BY sort_order")->fetchAll();

// Статистика
$total_orders = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_users = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_products = $db->query("SELECT COUNT(*) FROM products")->fetchColumn();
$pending_orders = $db->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель - СтальСтандарт</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Roboto, sans-serif; }
        body { background: #f0f7fc; }
        .admin-wrapper { max-width: 1400px; margin: 2rem auto; padding: 0 2rem; }
        .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem; }
        .admin-header h1 { color: #0b2b40; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: white; padding: 1.5rem; border-radius: 30px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .stat-number { font-size: 2.5rem; font-weight: bold; color: #0f4e6b; }
        .tabs { display: flex; gap: 0.5rem; margin-bottom: 2rem; border-bottom: 2px solid #c9dae4; flex-wrap: wrap; }
        .tab-btn { padding: 0.8rem 2rem; background: none; border: none; font-size: 1.1rem; font-weight: 600; cursor: pointer; color: #2d5f74; border-radius: 40px 40px 0 0; transition: 0.2s; }
        .tab-btn.active { background: white; color: #0b2b40; border-bottom: 3px solid #ffaa33; }
        .tab-pane { display: none; background: white; border-radius: 30px; padding: 2rem; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .tab-pane.active { display: block; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { padding: 0.8rem; text-align: left; border-bottom: 1px solid #d0dee7; }
        th { background: #f0f7fc; color: #0b2b40; }
        tr:hover { background: #fafafa; }
        .status-badge { padding: 0.2rem 0.6rem; border-radius: 30px; font-size: 0.8rem; font-weight: 600; display: inline-block; }
        .status-pending { background: #ffaa33; color: #0b2b40; }
        .status-processing { background: #1f5f7a; color: white; }
        .status-shipped { background: #2196f3; color: white; }
        .status-delivered { background: #4caf50; color: white; }
        .status-cancelled { background: #d44c2f; color: white; }
        .btn { background: #1f5f7a; color: white; border: none; padding: 0.4rem 1rem; border-radius: 40px; cursor: pointer; font-size: 0.9rem; text-decoration: none; display: inline-block; }
        .btn-sm { padding: 0.3rem 0.8rem; font-size: 0.8rem; }
        .btn-warning { background: #d44c2f; }
        .btn-warning:hover { background: #b83c1f; }
        .btn-success { background: #4caf50; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.3rem; font-weight: 600; color: #0b2b40; }
        input, select, textarea { width: 100%; padding: 0.6rem; border: 2px solid #d0dee7; border-radius: 20px; font-size: 1rem; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .message { background: #d4edda; color: #155724; padding: 1rem; border-radius: 20px; margin-bottom: 1rem; }
        .error { background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 20px; margin-bottom: 1rem; }
        .filter-bar { margin-bottom: 1rem; display: flex; gap: 1rem; align-items: center; flex-wrap: wrap; }
        select.filter-select { width: auto; }
        .btn-logout { background: #6c757d; }
        .btn-logout:hover { background: #5a6268; }
        @media (max-width: 700px) {
            .admin-wrapper { padding: 0 1rem; }
            .form-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="admin-wrapper">
    <div class="admin-header">
        <h1>🔧 Панель администратора</h1>
        <div>
            <a href="index.php" class="btn" style="background: #ffaa33; color: #0b2b40;">На сайт</a>
            <a href="logout.php" class="btn btn-logout">Выйти</a>
        </div>
    </div>

    <div class="stats">
        <div class="stat-card"><div class="stat-number"><?= $total_orders ?></div><div>Всего заказов</div></div>
        <div class="stat-card"><div class="stat-number"><?= $pending_orders ?></div><div>В обработке</div></div>
        <div class="stat-card"><div class="stat-number"><?= $total_users ?></div><div>Пользователей</div></div>
        <div class="stat-card"><div class="stat-number"><?= $total_products ?></div><div>Товаров</div></div>
    </div>

    <?php if ($message): ?><div class="message"><?= htmlspecialchars($message) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <div class="tabs">
        <button class="tab-btn <?= $tab == 'orders' ? 'active' : '' ?>" data-tab="orders">📦 Заказы</button>
        <button class="tab-btn <?= $tab == 'users' ? 'active' : '' ?>" data-tab="users">👥 Пользователи</button>
        <button class="tab-btn <?= $tab == 'products' ? 'active' : '' ?>" data-tab="products">➕ Добавить товар</button>
        <button class="tab-btn <?= $tab == 'settings' ? 'active' : '' ?>" data-tab="settings">⚙️ Настройки</button>
    </div>

    <!-- Вкладка Заказы -->
    <div id="ordersTab" class="tab-pane <?= $tab == 'orders' ? 'active' : '' ?>">
        <div class="filter-bar">
            <form method="GET" style="display: flex; gap: 0.5rem; align-items: center;">
                <input type="hidden" name="tab" value="orders">
                <label>Фильтр по статусу:</label>
                <select name="status" class="filter-select" onchange="this.form.submit()">
                    <option value="">Все</option>
                    <option value="pending" <?= $status_filter == 'pending' ? 'selected' : '' ?>>В обработке</option>
                    <option value="processing" <?= $status_filter == 'processing' ? 'selected' : '' ?>>Собирается</option>
                    <option value="shipped" <?= $status_filter == 'shipped' ? 'selected' : '' ?>>Отправлен</option>
                    <option value="delivered" <?= $status_filter == 'delivered' ? 'selected' : '' ?>>Доставлен</option>
                    <option value="cancelled" <?= $status_filter == 'cancelled' ? 'selected' : '' ?>>Отменён</option>
                </select>
                <button type="submit" class="btn btn-sm">Применить</button>
                <a href="?tab=orders" class="btn btn-sm">Сбросить</a>
            </form>
        </div>
        <table>
            <thead>
                <tr>
                    <th>№ заказа</th>
                    <th>Пользователь</th>
                    <th>Сумма</th>
                    <th>Статус</th>
                    <th>Дата</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="6" style="text-align: center;">Заказов не найдено</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?= htmlspecialchars($order['order_number']) ?></td>
                        <td><?= htmlspecialchars($order['full_name'] ?: $order['username']) ?><br><small><?= htmlspecialchars($order['email']) ?></small></td>
                        <td><?= number_format($order['total_amount'], 0, '', ' ') ?> ₽</td>
                        <td>
                            <span class="status-badge status-<?= htmlspecialchars($order['status']) ?>">
                                <?= ['pending'=>'В обработке','processing'=>'Собирается','shipped'=>'Отправлен','delivered'=>'Доставлен','cancelled'=>'Отменён'][$order['status']] ?>
                            </span>
                        </td>
                        <td><?= date('d.m.Y', strtotime($order['created_at'])) ?></td>
                        <td>
                            <form method="POST" style="display: inline-flex; gap: 0.3rem;">
                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                <select name="status">
                                    <option value="pending" <?= $order['status']=='pending' ? 'selected' : '' ?>>В обработке</option>
                                    <option value="processing" <?= $order['status']=='processing' ? 'selected' : '' ?>>Собирается</option>
                                    <option value="shipped" <?= $order['status']=='shipped' ? 'selected' : '' ?>>Отправлен</option>
                                    <option value="delivered" <?= $order['status']=='delivered' ? 'selected' : '' ?>>Доставлен</option>
                                    <option value="cancelled" <?= $order['status']=='cancelled' ? 'selected' : '' ?>>Отменён</option>
                                </select>
                                <button type="submit" name="update_order_status" class="btn btn-sm">Изменить</button>
                            </form>
                            <a href="order.php?id=<?= $order['id'] ?>" class="btn btn-sm" style="background: #6c757d;">Детали</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Вкладка Пользователи -->
    <div id="usersTab" class="tab-pane <?= $tab == 'users' ? 'active' : '' ?>">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Имя пользователя</th>
                    <th>Email</th>
                    <th>ФИО</th>
                    <th>Телефон</th>
                    <th>Роль</th>
                    <th>Дата регистрации</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= htmlspecialchars($user['username']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= htmlspecialchars($user['full_name'] ?: '-') ?></td>
                    <td><?= htmlspecialchars($user['phone'] ?: '-') ?></td>
                    <td><?= htmlspecialchars($user['role']) ?></td>
                    <td><?= date('d.m.Y', strtotime($user['created_at'])) ?></td>
                    <td>
                        <?php if ($user['id'] != $_SESSION['user_id']): ?>
                        <form method="POST" onsubmit="return confirm('Удалить пользователя <?= htmlspecialchars($user['username']) ?>?')">
                            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                            <button type="submit" name="delete_user" class="btn btn-sm btn-warning">Удалить</button>
                        </form>
                        <?php else: ?>
                        <span style="color: #999;">Текущий</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Вкладка Добавить товар -->
    <div id="productsTab" class="tab-pane <?= $tab == 'products' ? 'active' : '' ?>">
        <h3 style="margin-bottom: 1rem;">Добавление нового товара</h3>
        <form method="POST">
            <div class="form-row">
                <div class="form-group"><label>Название товара *</label><input type="text" name="name" required></div>
                <div class="form-group"><label>Артикул (SKU) *</label><input type="text" name="sku" required></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Цена (₽/м²) *</label><input type="number" step="0.01" name="price" required></div>
                <div class="form-group"><label>Количество на складе (м²)</label><input type="number" name="quantity" value="0"></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Категория</label>
                    <select name="category_id">
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group"><label>Тип</label>
                    <select name="type">
                        <option value="wall">Стеновой</option>
                        <option value="roof">Кровельный</option>
                        <option value="load-bearing">Несущий</option>
                        <option value="universal">Универсальный</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Толщина (мм)</label><input type="number" step="0.01" name="thickness"></div>
                <div class="form-group"><label>Цвет (RAL)</label><input type="text" name="color" placeholder="например RAL 3005"></div>
            </div>
            <button type="submit" name="add_product" class="btn btn-success">➕ Добавить товар</button>
        </form>
    </div>

    <!-- Вкладка Настройки -->
    <div id="settingsTab" class="tab-pane <?= $tab == 'settings' ? 'active' : '' ?>">
        <h3>Настройки сайта</h3>
        <p>Здесь можно будет редактировать контактную информацию, слайдер и т.д. (в разработке)</p>
        <hr style="margin: 1rem 0;">
        <p><strong>Текущие данные из config:</strong></p>
        <ul>
            <li>Название: <?= htmlspecialchars($siteConfig['name']) ?></li>
            <li>Телефон: <?= htmlspecialchars($siteConfig['phone']) ?></li>
            <li>Email: <?= htmlspecialchars($siteConfig['email']) ?></li>
            <li>Адрес: <?= htmlspecialchars($siteConfig['address']) ?></li>
        </ul>
    </div>
</div>

<script>
    // Переключение вкладок без перезагрузки (меняет URL)
    const btns = document.querySelectorAll('.tab-btn');
    const panes = document.querySelectorAll('.tab-pane');
    btns.forEach(btn => {
        btn.addEventListener('click', () => {
            const tabId = btn.getAttribute('data-tab');
            const url = new URL(window.location.href);
            url.searchParams.set('tab', tabId);
            window.history.pushState({}, '', url);
            panes.forEach(pane => pane.classList.remove('active'));
            document.getElementById(tabId + 'Tab').classList.add('active');
            btns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        });
    });
    // При загрузке активируем вкладку из URL
    const urlParams = new URLSearchParams(window.location.search);
    const tabParam = urlParams.get('tab');
    if (tabParam && ['orders','users','products','settings'].includes(tabParam)) {
        const activeBtn = document.querySelector(`.tab-btn[data-tab="${tabParam}"]`);
        if (activeBtn) activeBtn.click();
    }
</script>
</body>
</html>