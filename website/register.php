<?php
$pageTitle = 'Регистрация';
require_once 'components/core.php';


if (isLoggedIn()) {
    header('Location: profile.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    
    
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Пожалуйста, заполните все обязательные поля';
    } elseif (strlen($username) < 3) {
        $error = 'Имя пользователя должно содержать минимум 3 символа';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Введите корректный email адрес';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль должен содержать минимум 6 символов';
    } elseif ($password !== $password_confirm) {
        $error = 'Пароли не совпадают';
    } else {
        $db = getDB();
        
        
        $stmt = $db->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetchColumn() > 0) {
            $error = 'Имя пользователя уже занято';
        }
        
        
        $stmt = $db->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetchColumn() > 0) {
            $error = 'Email уже зарегистрирован';
        }
        
        if (empty($error)) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO users (username, email, password, full_name, phone) VALUES (?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$username, $email, $hashedPassword, $full_name, $phone])) {
                $success = 'Регистрация успешно завершена! Теперь вы можете войти.';
                
                $_POST = [];
            } else {
                $error = 'Ошибка при регистрации. Попробуйте позже.';
            }
        }
    }
}

require_once 'components/header.php';
?>

<main class="container">
    <div style="max-width: 500px; margin: 0 auto;">
        <div style="margin-bottom: 1.5rem;">
            <a href="index.php" style="color: #1f5f7a; text-decoration: none;">← На главную</a>
        </div>
        
        <div class="auth-form" style="background: white; border-radius: 30px; padding: 2.5rem; box-shadow: 0 15px 25px -10px rgba(0,40,60,0.15);">
            <h1 style="font-size: 2rem; color: #0b2b40; margin-bottom: 0.5rem;">Регистрация</h1>
            <p style="color: #2d5f74; margin-bottom: 2rem;">Создайте аккаунт для оформления заказов</p>
            
            <?php if ($error): ?>
                <div style="background: #fee; border: 2px solid #f44; color: #c33; padding: 1rem; border-radius: 15px; margin-bottom: 1.5rem;">
                    <?php echo e($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div style="background: #efe; border: 2px solid #4caf50; color: #2e7d32; padding: 1rem; border-radius: 15px; margin-bottom: 1.5rem;">
                    <?php echo e($success); ?>
                    <p style="margin-top: 0.5rem;"><a href="login.php" style="color: #1f5f7a; font-weight: bold;">Войти в аккаунт →</a></p>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #0b2b40;">Имя пользователя *</label>
                    <input type="text" name="username" value="<?php echo e($_POST['username'] ?? ''); ?>" required style="width: 100%; padding: 0.8rem; border: 2px solid #d0dee7; border-radius: 15px;">
                </div>
                
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #0b2b40;">Email *</label>
                    <input type="email" name="email" value="<?php echo e($_POST['email'] ?? ''); ?>" required style="width: 100%; padding: 0.8rem; border: 2px solid #d0dee7; border-radius: 15px;">
                </div>
                
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #0b2b40;">Пароль *</label>
                    <input type="password" name="password" required style="width: 100%; padding: 0.8rem; border: 2px solid #d0dee7; border-radius: 15px;">
                    <small style="color: #5a7f91;">Минимум 6 символов</small>
                </div>
                
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #0b2b40;">Подтверждение пароля *</label>
                    <input type="password" name="password_confirm" required style="width: 100%; padding: 0.8rem; border: 2px solid #d0dee7; border-radius: 15px;">
                </div>
                
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #0b2b40;">ФИО</label>
                    <input type="text" name="full_name" value="<?php echo e($_POST['full_name'] ?? ''); ?>" style="width: 100%; padding: 0.8rem; border: 2px solid #d0dee7; border-radius: 15px;">
                </div>
                
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #0b2b40;">Телефон</label>
                    <input type="tel" name="phone" value="<?php echo e($_POST['phone'] ?? ''); ?>" style="width: 100%; padding: 0.8rem; border: 2px solid #d0dee7; border-radius: 15px;">
                </div>
                
                <button type="submit" class="btn-submit" style="margin-top: 1rem;">Зарегистрироваться</button>
            </form>
            
            <p style="margin-top: 2rem; text-align: center; color: #5a7f91;">
                Уже есть аккаунт? <a href="login.php" style="color: #1f5f7a; font-weight: 600;">Войти</a>
            </p>
        </div>
    </div>
</main>

<?php require_once 'components/footer.php'; ?>