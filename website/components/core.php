<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$siteConfig = [
    'name' => 'СтальСтандарт',
    'phone' => '+7 (3812) 22-33-44',
    'phone_link' => '+73812223344',
    'email' => 'info@stalstd.ru',
    'address' => 'г. Омск, ул. 2-я Солнечная, д. 23',
    'work_hours' => [
        'weekdays' => '9:00–20:00',
        'weekend' => '10:00–18:00'
    ],
    'city' => 'Омск',
    'region' => 'Омская область'
];

$navLinks = [
    'Главная' => 'index.php',
    'Каталог' => 'catalog.php',
    'Услуги' => 'yslygi.php',
    'Доставка' => 'delivery.php',
    'Контакты' => 'contacts.php'
];

define('DB_DIR', __DIR__ . '/../database');
define('DB_PATH', DB_DIR . '/database.sqlite');

function getDB() {
    if (!file_exists(DB_DIR)) {
        if (!mkdir(DB_DIR, 0777, true)) {
            die('Не удалось создать папку database. Пожалуйста, создайте папку "database" в корне проекта и установите права 777.');
        }
    }
    if (!is_writable(DB_DIR)) {
        die('Папка database недоступна для записи. Установите права 777 на папку "database".');
    }
    try {
        $db = new PDO('sqlite:' . DB_PATH);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $db;
    } catch (PDOException $e) {
        die('Ошибка подключения к БД: ' . $e->getMessage());
    }
}

function initDatabase() {
    $db = getDB();
    
    // Создаём таблицы с проверкой IF NOT EXISTS
    $db->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE NOT NULL,
        email TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        full_name TEXT,
        phone TEXT,
        address TEXT,
        avatar TEXT,
        role TEXT DEFAULT 'user',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS categories (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        parent_id INTEGER DEFAULT NULL,
        name TEXT NOT NULL,
        slug TEXT NOT NULL UNIQUE,
        description TEXT,
        sort_order INTEGER DEFAULT 0,
        is_active INTEGER DEFAULT 1
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS products (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        category_id INTEGER NOT NULL,
        sku TEXT NOT NULL UNIQUE,
        name TEXT NOT NULL,
        slug TEXT NOT NULL UNIQUE,
        description TEXT,
        short_description TEXT,
        price REAL NOT NULL DEFAULT 0,
        old_price REAL,
        quantity INTEGER DEFAULT 0,
        thickness REAL,
        color TEXT,
        coating TEXT,
        type TEXT DEFAULT 'wall',
        is_active INTEGER DEFAULT 1,
        is_new INTEGER DEFAULT 0,
        is_hit INTEGER DEFAULT 0,
        sales_count INTEGER DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS cart (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        product_id INTEGER NOT NULL,
        product_name TEXT NOT NULL,
        product_price REAL NOT NULL,
        quantity INTEGER DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS orders (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        order_number TEXT UNIQUE NOT NULL,
        total_amount REAL NOT NULL,
        status TEXT DEFAULT 'pending',
        payment_method TEXT,
        delivery_address TEXT,
        delivery_date TEXT,
        notes TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS order_items (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        order_id INTEGER NOT NULL,
        product_id INTEGER NOT NULL,
        product_name TEXT NOT NULL,
        product_price REAL NOT NULL,
        quantity INTEGER NOT NULL
    )");

    // Проверяем, есть ли данные в категориях, и добавляем если пусто
    $stmt = $db->query("SELECT COUNT(*) FROM categories");
    if ($stmt->fetchColumn() == 0) {
        $db->exec("INSERT INTO categories (name, slug, description, sort_order) VALUES
            ('Стеновой профнастил', 'stenovoy-profnastil', 'Профнастил для стен и фасадов', 1),
            ('Кровельный профнастил', 'krovelnyy-profnastil', 'Профнастил для кровли', 2),
            ('Несущий профнастил', 'nesushchiy-profnastil', 'Профнастил для перекрытий', 3)
        ");
    }

    // Проверяем, есть ли товары
    $stmt = $db->query("SELECT COUNT(*) FROM products");
    if ($stmt->fetchColumn() == 0) {
        $db->exec("INSERT INTO products (category_id, sku, name, slug, price, old_price, quantity, thickness, color, coating, type, is_hit, is_new, sales_count) VALUES
            (1, 'C8-045-3005', 'С-8 (0.45 мм) RAL 3005', 's-8-045-ral-3005', 520.00, NULL, 1500, 0.45, 'RAL 3005', 'полиэстер', 'wall', 1, 0, 120),
            (2, 'MP20-05-3005', 'МП-20 (0.5 мм) RAL 3005', 'mp-20-05-ral-3005', 660.00, 720.00, 800, 0.50, 'RAL 3005', 'полиэстер', 'roof', 1, 1, 85),
            (3, 'N60-07', 'Н-60 (0.7 мм) оцинкованный', 'n-60-07-otsinkovannyy', 890.00, NULL, 500, 0.70, NULL, 'оцинковка', 'load-bearing', 1, 0, 45),
            (1, 'S21-05-8017', 'С-21 (0.5 мм) RAL 8017', 's-21-05-ral-8017', 610.00, 650.00, 1200, 0.50, 'RAL 8017', 'полиэстер', 'wall', 0, 0, 200),
            (2, 'NS35-055', 'НС-35 (0.55 мм) оцинкованный', 'ns-35-055-otsinkovannyy', 710.00, NULL, 900, 0.55, NULL, 'оцинковка', 'universal', 1, 0, 78),
            (1, 'C8-04-9003', 'С-8 (0.4 мм) RAL 9003', 's-8-04-ral-9003', 420.00, NULL, 2000, 0.40, 'RAL 9003', 'полиэстер', 'wall', 0, 1, 34),
            (2, 'MP20-045-8017', 'МП-20 (0.45 мм) RAL 8017', 'mp-20-045-ral-8017', 580.00, NULL, 700, 0.45, 'RAL 8017', 'полиэстер', 'roof', 0, 0, 52),
            (3, 'N75-08', 'Н-75 (0.8 мм) оцинкованный', 'n-75-08-otsinkovannyy', 1250.00, NULL, 300, 0.80, NULL, 'оцинковка', 'load-bearing', 0, 0, 22)
        ");
    }

    // Проверяем, есть ли пользователи
    $stmt = $db->query("SELECT COUNT(*) FROM users");
    if ($stmt->fetchColumn() == 0) {
        $hashedAdmin = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO users (username, email, password, full_name, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute(['admin', 'admin@stalstd.ru', $hashedAdmin, 'Администратор', 'admin']);

        $hashedUser = password_hash('user123', PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO users (username, email, password, full_name, phone, role) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['user', 'user@example.com', $hashedUser, 'Тестовый пользователь', '+7 (999) 123-45-67', 'user']);
    }
}

function getCurrentPage() {
    return basename($_SERVER['PHP_SELF']);
}

function isActive($link) {
    return getCurrentPage() === $link ? 'active' : '';
}

function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getCurrentUser() {
    if (!isLoggedIn()) return null;
    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch();
    } catch (Exception $e) {
        return null;
    }
}

function getCartCount() {
    if (!isLoggedIn()) return 0;
    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $result = $stmt->fetch();
        return (int)($result['total'] ?? 0);
    } catch (Exception $e) {
        return 0;
    }
}

// Функция проверки администратора
function isAdmin() {
    if (!isLoggedIn()) return false;
    $user = getCurrentUser();
    return $user && $user['role'] === 'admin';
}




initDatabase();
?>