<?php
$pageTitle = 'Корзина';
require_once 'components/core.php';
require_once 'components/auth-check.php';

$db = getDB();
$user = getCurrentUser();


if (isset($_GET['add'])) {
    $product_id = $_GET['add'];
    $product_name = $_GET['name'] ?? 'Товар';
    $product_price = (float)($_GET['price'] ?? 0);
    
    
    $stmt = $db->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user['id'], $product_id]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        $stmt = $db->prepare("UPDATE cart SET quantity = quantity + 1 WHERE id = ?");
        $stmt->execute([$existing['id']]);
    } else {
        $stmt = $db->prepare("INSERT INTO cart (user_id, product_id, product_name, product_price, quantity) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user['id'], $product_id, $product_name, $product_price, 1]);
    }
    
    header('Location: cart.php');
    exit;
}


if (isset($_GET['remove'])) {
    $stmt = $db->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->execute([$_GET['remove'], $user['id']]);
    header('Location: cart.php');
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $id => $quantity) {
        if ($quantity > 0) {
            $stmt = $db->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
            $stmt->execute([$quantity, $id, $user['id']]);
        }
    }
    header('Location: cart.php');
    exit;
}

if (isset($_POST['checkout'])) {
    
    $stmt = $db->prepare("SELECT * FROM cart WHERE user_id = ?");
    $stmt->execute([$user['id']]);
    $cartItems = $stmt->fetchAll();
    
    if (empty($cartItems)) {
        header('Location: cart.php');
        exit;
    }

    
    $total = 0;
    foreach ($cartItems as $item) {
        $total += $item['product_price'] * $item['quantity'];
    }
    
    
    $order_number = 'ORD-' . date('Ymd') . '-' . rand(1000, 9999);
    
    
    $stmt = $db->prepare("INSERT INTO orders (user_id, order_number, total_amount, status, delivery_address) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$user['id'], $order_number, $total, 'pending', $_POST['delivery_address'] ?? '']);
    $order_id = $db->lastInsertId();
    
    
    $stmt = $db->prepare("INSERT INTO order_items (order_id, product_id, product_name, product_price, quantity) VALUES (?, ?, ?, ?, ?)");
    foreach ($cartItems as $item) {
        $stmt->execute([$order_id, $item['product_id'], $item['product_name'], $item['product_price'], $item['quantity']]);
    }
    
    
    $stmt = $db->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->execute([$user['id']]);
    
    $_SESSION['order_success'] = $order_number;
    header('Location: profile.php');
    exit;
}


$stmt = $db->prepare("SELECT * FROM cart WHERE user_id = ?");
$stmt->execute([$user['id']]);
$cartItems = $stmt->fetchAll();


$total = 0;
foreach ($cartItems as $item) {
    $total += $item['product_price'] * $item['quantity'];
}

require_once 'components/header.php';
?>

<main class="container">
    <div style="margin-bottom: 1.5rem;">
        <a href="index.php" style="color: #1f5f7a; text-decoration: none;">← На главную</a>
    </div>
    
    <h1 class="catalog-main-title">Корзина</h1>
    <div class="catalog-subtitle">Ваши выбранные товары</div>
    
    <?php if (empty($cartItems)): ?>
        <div style="text-align: center; padding: 4rem; background: white; border-radius: 30px;">
            <div style="font-size: 4rem; margin-bottom: 1rem;">🛒</div>
            <h3 style="color: #0b2b40; margin-bottom: 1rem;">Ваша корзина пуста</h3>
            <p style="color: #5a7f91; margin-bottom: 2rem;">Добавьте товары из каталога, чтобы оформить заказ</p>
            <a href="catalog.php" class="btn">Перейти в каталог</a>
        </div>
    <?php else: ?>
        <form method="POST" action="">
            <div style="overflow-x: auto; background: white; border-radius: 30px; padding: 1.5rem;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f0f7fc; border-bottom: 2px solid #ffaa33;">
                            <th style="padding: 1rem; text-align: left;">Товар</th>
                            <th style="padding: 1rem; text-align: left;">Цена</th>
                            <th style="padding: 1rem; text-align: left;">Количество</th>
                            <th style="padding: 1rem; text-align: left;">Сумма</th>
                            <th style="padding: 1rem; text-align: left;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cartItems as $item): ?>
                        <tr style="border-bottom: 1px solid #d0dee7;">
                            <td style="padding: 1rem;">
                                <strong><?php echo e($item['product_name']); ?></strong>
                            </td>
                            <td style="padding: 1rem;"><?php echo e(number_format($item['product_price'], 0, '', ' ')); ?> ₽</td>
                            <td style="padding: 1rem;">
                                <input type="number" name="quantity[<?php echo e($item['id']); ?>]" value="<?php echo e($item['quantity']); ?>" min="1" style="width: 80px; padding: 0.5rem; border: 2px solid #d0dee7; border-radius: 10px;">
                            </td>
                            <td style="padding: 1rem; font-weight: bold;"><?php echo e(number_format($item['product_price'] * $item['quantity'], 0, '', ' ')); ?> ₽</td>
                            <td style="padding: 1rem;">
                                <a href="cart.php?remove=<?php echo e($item['id']); ?>" style="color: #d44c2f; text-decoration: none;" onclick="return confirm('Удалить товар из корзины?')">✕ Удалить</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr style="background: #f8f9fa;">
                            <td colspan="3" style="padding: 1rem; text-align: right; font-weight: bold; font-size: 1.2rem;">Итого:</td>
                            <td colspan="2" style="padding: 1rem; font-weight: bold; font-size: 1.5rem; color: #0f4e6b;"><?php echo e(number_format($total, 0, '', ' ')); ?> ₽</td>
                        </tr>
                    </tfoot>
                </table>
                
                <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: flex-end;">
                    <button type="submit" name="update_cart" class="btn-small" style="background: #1f5f7a; color: white; padding: 0.8rem 2rem;">Обновить корзину</button>
                </div>
            </div>
        </form>
        
        
        <div style="background: white; border-radius: 30px; padding: 2rem; margin-top: 2rem;">
            <h3 style="font-size: 1.6rem; color: #0b2b40; margin-bottom: 1.5rem;">Оформление заказа</h3>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #0b2b40;">Адрес доставки</label>
                    <textarea name="delivery_address" rows="3" required style="width: 100%; padding: 0.8rem; border: 2px solid #d0dee7; border-radius: 15px;" placeholder="Укажите адрес для доставки"><?php echo e($user['address'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #0b2b40;">Примечание к заказу</label>
                    <textarea name="notes" rows="2" style="width: 100%; padding: 0.8rem; border: 2px solid #d0dee7; border-radius: 15px;" placeholder="Дополнительная информация"></textarea>
                </div>
                
                <button type="submit" name="checkout" class="btn" style="width: 100%; margin-top: 1rem;">Оформить заказ на <?php echo e(number_format($total, 0, '', ' ')); ?> ₽</button>
            </form>
        </div>
    <?php endif; ?>
</main>

<?php require_once 'components/footer.php'; ?>