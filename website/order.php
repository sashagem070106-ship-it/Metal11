<?php
$pageTitle = 'Детали заказа';
require_once 'components/core.php';
require_once 'components/auth-check.php';

if (!isset($_GET['id'])) {
    header('Location: profile.php');
    exit;
}

$db = getDB();
$user = getCurrentUser();


$stmt = $db->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$_GET['id'], $user['id']]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: profile.php');
    exit;
}


$stmt = $db->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$order['id']]);
$items = $stmt->fetchAll();

require_once 'components/header.php';
?>

<main class="container">
    <div style="margin-bottom: 1.5rem;">
        <a href="profile.php" style="color: #1f5f7a; text-decoration: none;">← Вернуться в личный кабинет</a>
    </div>
    
    <h1 class="catalog-main-title">Заказ #<?php echo e($order['order_number']); ?></h1>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
        <div style="background: white; border-radius: 30px; padding: 2rem;">
            <h3 style="font-size: 1.4rem; color: #0b2b40; margin-bottom: 1rem;">📋 Информация о заказе</h3>
            <p><strong>Дата:</strong> <?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></p>
            <p><strong>Статус:</strong> 
                <?php
                $statuses = [
                    'pending' => '⏳ В обработке',
                    'processing' => '🔄 Собирается',
                    'shipped' => '🚚 Отправлен',
                    'delivered' => '✅ Доставлен',
                    'cancelled' => '❌ Отменен'
                ];
                echo $statuses[$order['status']] ?? $order['status'];
                ?>
            </p>
            <p><strong>Сумма заказа:</strong> <span style="font-size: 1.5rem; font-weight: bold; color: #0f4e6b;"><?php echo e(number_format($order['total_amount'], 0, '', ' ')); ?> ₽</span></p>
        </div>
        
        <div style="background: white; border-radius: 30px; padding: 2rem;">
            <h3 style="font-size: 1.4rem; color: #0b2b40; margin-bottom: 1rem;">📍 Адрес доставки</h3>
            <p><?php echo nl2br(e($order['delivery_address'] ?? 'Не указан')); ?></p>
            <?php if ($order['notes']): ?>
                <p><strong>Примечание:</strong> <?php echo e($order['notes']); ?></p>
            <?php endif; ?>
        </div>
    </div>
    
    <div style="background: white; border-radius: 30px; padding: 2rem; margin-top: 2rem;">
        <h3 style="font-size: 1.4rem; color: #0b2b40; margin-bottom: 1rem;">🛍️ Состав заказа</h3>
        
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f0f7fc; border-bottom: 2px solid #ffaa33;">
                        <th style="padding: 1rem; text-align: left;">Товар</th>
                        <th style="padding: 1rem; text-align: left;">Цена</th>
                        <th style="padding: 1rem; text-align: left;">Количество</th>
                        <th style="padding: 1rem; text-align: left;">Сумма</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr style="border-bottom: 1px solid #d0dee7;">
                        <td style="padding: 1rem;"><?php echo e($item['product_name']); ?></td>
                        <td style="padding: 1rem;"><?php echo e(number_format($item['product_price'], 0, '', ' ')); ?> ₽</td>
                        <td style="padding: 1rem;"><?php echo e($item['quantity']); ?> шт.</td>
                        <td style="padding: 1rem; font-weight: bold;"><?php echo e(number_format($item['product_price'] * $item['quantity'], 0, '', ' ')); ?> ₽</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="background: #f8f9fa;">
                        <td colspan="3" style="padding: 1rem; text-align: right; font-weight: bold; font-size: 1.2rem;">Итого:</td>
                        <td style="padding: 1rem; font-weight: bold; font-size: 1.5rem; color: #0f4e6b;"><?php echo e(number_format($order['total_amount'], 0, '', ' ')); ?> ₽</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</main>

<?php require_once 'components/footer.php'; ?>