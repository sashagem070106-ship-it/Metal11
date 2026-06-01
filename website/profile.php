<?php
$pageTitle = 'Личный кабинет';
require_once 'components/core.php';
require_once 'components/auth-check.php';

$user = getCurrentUser();
$error = '';
$success = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Введите корректный email адрес';
    } else {
        $db = getDB();
        
        // Check if email is taken by another user
        $stmt = $db->prepare("SELECT COUNT(*) FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $user['id']]);
        if ($stmt->fetchColumn() > 0) {
            $error = 'Email уже используется другим пользователем';
        } else {
            $stmt = $db->prepare("UPDATE users SET full_name = ?, phone = ?, email = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
            if ($stmt->execute([$full_name, $phone, $email, $user['id']])) {
                $success = 'Профиль успешно обновлен';
                $user = getCurrentUser(); // Refresh user data
            } else {
                $error = 'Ошибка при обновлении профиля';
            }
        }
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = 'Пожалуйста, заполните все поля';
    } elseif (strlen($new_password) < 6) {
        $error = 'Новый пароль должен содержать минимум 6 символов';
    } elseif ($new_password !== $confirm_password) {
        $error = 'Пароли не совпадают';
    } else {
        $db = getDB();
        $stmt = $db->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$user['id']]);
        $dbUser = $stmt->fetch();
        
        if (password_verify($current_password, $dbUser['password'])) {
            $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE users SET password = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
            if ($stmt->execute([$hashedPassword, $user['id']])) {
                $success = 'Пароль успешно изменен';
            } else {
                $error = 'Ошибка при изменении пароля';
            }
        } else {
            $error = 'Текущий пароль неверен';
        }
    }
}

// Get user orders
$db = getDB();
$stmt = $db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
$stmt->execute([$user['id']]);
$orders = $stmt->fetchAll();

require_once 'components/header.php';
?>

<main class="container">
    <div style="margin-bottom: 1.5rem;">
        <a href="index.php" style="color: #1f5f7a; text-decoration: none;">← На главную</a>
    </div>
    
    <h1 class="catalog-main-title">Личный кабинет</h1>
    <div class="catalog-subtitle">Добро пожаловать, <?php echo e($user['username']); ?>!</div>
    
    <?php if ($error): ?>
        <div style="background: #fee; border: 2px solid #f44; color: #c33; padding: 1rem; border-radius: 15px; margin-bottom: 1.5rem;">
            <?php echo e($error); ?>
        </div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div style="background: #efe; border: 2px solid #4caf50; color: #2e7d32; padding: 1rem; border-radius: 15px; margin-bottom: 1.5rem;">
            <?php echo e($success); ?>
        </div>
    <?php endif; ?>
    
    <div class="profile-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 2rem;">
        <!-- Profile Info -->
        <div style="background: white; border-radius: 30px; padding: 2rem; box-shadow: 0 15px 25px -10px rgba(0,40,60,0.15);">
            <h3 style="font-size: 1.6rem; color: #0b2b40; margin-bottom: 1.5rem;">👤 Информация о профиле</h3>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #0b2b40;">Имя пользователя</label>
                    <input type="text" value="<?php echo e($user['username']); ?>" disabled style="width: 100%; padding: 0.8rem; border: 2px solid #d0dee7; border-radius: 15px; background: #f5f5f5;">
                    <small style="color: #5a7f91;">Имя пользователя нельзя изменить</small>
                </div>
                
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #0b2b40;">Email *</label>
                    <input type="email" name="email" value="<?php echo e($user['email']); ?>" required style="width: 100%; padding: 0.8rem; border: 2px solid #d0dee7; border-radius: 15px;">
                </div>
                
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #0b2b40;">ФИО</label>
                    <input type="text" name="full_name" value="<?php echo e($user['full_name'] ?? ''); ?>" style="width: 100%; padding: 0.8rem; border: 2px solid #d0dee7; border-radius: 15px;">
                </div>
                
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #0b2b40;">Телефон</label>
                    <input type="tel" name="phone" value="<?php echo e($user['phone'] ?? ''); ?>" style="width: 100%; padding: 0.8rem; border: 2px solid #d0dee7; border-radius: 15px;">
                </div>
                
                <button type="submit" name="update_profile" class="btn-submit">Обновить профиль</button>
            </form>
        </div>
        
        <!-- Change Password -->
        <div style="background: white; border-radius: 30px; padding: 2rem; box-shadow: 0 15px 25px -10px rgba(0,40,60,0.15);">
            <h3 style="font-size: 1.6rem; color: #0b2b40; margin-bottom: 1.5rem;">🔒 Сменить пароль</h3>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #0b2b40;">Текущий пароль</label>
                    <input type="password" name="current_password" required style="width: 100%; padding: 0.8rem; border: 2px solid #d0dee7; border-radius: 15px;">
                </div>
                
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #0b2b40;">Новый пароль</label>
                    <input type="password" name="new_password" required style="width: 100%; padding: 0.8rem; border: 2px solid #d0dee7; border-radius: 15px;">
                    <small style="color: #5a7f91;">Минимум 6 символов</small>
                </div>
                
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #0b2b40;">Подтверждение пароля</label>
                    <input type="password" name="confirm_password" required style="width: 100%; padding: 0.8rem; border: 2px solid #d0dee7; border-radius: 15px;">
                </div>
                
                <button type="submit" name="change_password" class="btn-submit">Изменить пароль</button>
            </form>
        </div>
    </div>
    
    <!-- Orders History -->
    <div style="background: white; border-radius: 30px; padding: 2rem; margin-top: 2rem; box-shadow: 0 15px 25px -10px rgba(0,40,60,0.15);">
        <h3 style="font-size: 1.6rem; color: #0b2b40; margin-bottom: 1.5rem;">📦 История заказов</h3>
        
        <?php if (empty($orders)): ?>
            <p style="color: #5a7f91; text-align: center; padding: 2rem;">У вас пока нет заказов</p>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f0f7fc; border-bottom: 2px solid #ffaa33;">
                            <th style="padding: 1rem; text-align: left;">№ заказа</th>
                            <th style="padding: 1rem; text-align: left;">Дата</th>
                            <th style="padding: 1rem; text-align: left;">Сумма</th>
                            <th style="padding: 1rem; text-align: left;">Статус</th>
                            <th style="padding: 1rem; text-align: left;">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                        <tr style="border-bottom: 1px solid #d0dee7;">
                            <td style="padding: 1rem;">#<?php echo e($order['order_number']); ?></td>
                            <td style="padding: 1rem;"><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></td>
                            <td style="padding: 1rem;"><?php echo e(number_format($order['total_amount'], 0, '', ' ')); ?> ₽</td>
                            <td style="padding: 1rem;">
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
                            </td>
                            <td style="padding: 1rem;">
                                <a href="order.php?id=<?php echo e($order['id']); ?>" style="color: #1f5f7a;">Подробнее</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once 'components/footer.php'; ?>