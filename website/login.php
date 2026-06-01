<?php
$pageTitle = 'Вход';
require_once 'components/core.php';


if (isLoggedIn()) {
    $redirect = $_SESSION['redirect_after_login'] ?? 'profile.php';
    unset($_SESSION['redirect_after_login']);
    header('Location: ' . $redirect);
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Пожалуйста, заполните все поля';
    } else {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            $redirect = $_SESSION['redirect_after_login'] ?? 'profile.php';
            unset($_SESSION['redirect_after_login']);
            header('Location: ' . $redirect);
            exit;
        } else {
            $error = 'Неверное имя пользователя или пароль';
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
            <h1 style="font-size: 2rem; color: #0b2b40; margin-bottom: 0.5rem;">Вход в аккаунт</h1>
            <p style="color: #2d5f74; margin-bottom: 2rem;">Войдите, чтобы продолжить покупки</p>
            
            <?php if ($error): ?>
                <div style="background: #fee; border: 2px solid #f44; color: #c33; padding: 1rem; border-radius: 15px; margin-bottom: 1.5rem;">
                    <?php echo e($error); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #0b2b40;">Имя пользователя или Email</label>
                    <input type="text" name="username" value="<?php echo e($_POST['username'] ?? ''); ?>" required style="width: 100%; padding: 0.8rem; border: 2px solid #d0dee7; border-radius: 15px;">
                </div>
                
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #0b2b40;">Пароль</label>
                    <input type="password" name="password" required style="width: 100%; padding: 0.8rem; border: 2px solid #d0dee7; border-radius: 15px;">
                </div>
                
                <button type="submit" class="btn-submit" style="margin-top: 1rem;">Войти</button>
            </form>
            
            <p style="margin-top: 2rem; text-align: center; color: #5a7f91;">
                Нет аккаунта? <a href="register.php" style="color: #1f5f7a; font-weight: 600;">Зарегистрироваться</a>
            </p>
            
            <hr style="margin: 2rem 0; border-color: #d0dee7;">
            
           
        </div>
    </div>
</main>

<?php require_once 'components/footer.php'; ?>