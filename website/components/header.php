<?php

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="СтальСтандарт - продажа профнастила в Омске. Широкий ассортимент, доставка, монтаж. Более 20 видов покрытий и цветов RAL.">
    <meta name="keywords" content="профнастил, омск, металл, кровля, забор, доставка">
    <link rel="stylesheet" href="css/style.css">
    <title><?php echo isset($pageTitle) ? e($pageTitle) . ' - ' . e($siteConfig['name']) : e($siteConfig['name']) . ' - Профнастил в Омске'; ?></title>
</head>
<body>
    <header class="header">
        <div class="header-container">
            <div class="logo">
                <h1><?php echo e($siteConfig['name']); ?></h1>
                <span>профнастил • металл • <?php echo e($siteConfig['city']); ?></span>
                <div class="city-badge">г. <?php echo e($siteConfig['city']); ?></div>
            </div>
            <div class="contacts">
                <a href="tel:<?php echo e($siteConfig['phone_link']); ?>" class="phone"><?php echo e($siteConfig['phone']); ?></a>
                <small>ежедневно <?php echo e($siteConfig['work_hours']['weekdays']); ?></small><br>
                <small>доставка по <?php echo e($siteConfig['city']); ?>у и области</small>
            </div>
        </div>
    </header>

    
    <nav class="navbar">
        <ul class="nav-links">
            <?php foreach ($navLinks as $name => $link): ?>
            <li>
                <a href="<?php echo e($link); ?>" <?php echo isActive($link) ? 'style="border-bottom-color: #ffaa33; color: white;"' : ''; ?>>
                    <?php echo e($name); ?>
                </a>
            </li>
            <?php endforeach; ?>
            
            <?php if (isLoggedIn()): ?>
                <li><a href="profile.php">👤 <?php echo e(getCurrentUser()['username']); ?></a></li>
                <li><a href="cart.php"> Корзина (<?php echo getCartCount(); ?>)</a></li>
                <li><a href="logout.php"> Выход</a></li>
            <?php else: ?>
                <li><a href="login.php"> Вход</a></li>
                <li><a href="register.php"> Регистрация</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    