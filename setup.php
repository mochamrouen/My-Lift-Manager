<?php
require_once __DIR__ . '/config/config.php';
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en','km'], true)) { session_start(); $_SESSION['lang']=$_GET['lang']; header('Location: setup.php'); exit; }
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
$lang=$_SESSION['lang']??'en';
$message = '';
try {
    $server = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $server->exec('CREATE DATABASE IF NOT EXISTS `' . str_replace('`', '', DB_NAME) . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo = db();
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(190) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB");
    $pdo->exec("CREATE TABLE IF NOT EXISTS transactions (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, type ENUM('income','expense') NOT NULL, category VARCHAR(100) NOT NULL, amount DECIMAL(12,2) NOT NULL, description VARCHAR(255) DEFAULT '', transaction_date DATE NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX(user_id, transaction_date), CONSTRAINT fk_transaction_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB");
    $pdo->exec("CREATE TABLE IF NOT EXISTS backup_files (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, original_name VARCHAR(255) NOT NULL, stored_name VARCHAR(255) NOT NULL, file_size BIGINT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX(user_id), CONSTRAINT fk_file_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB");
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? ''); $password = $_POST['password'] ?? '';
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) throw new RuntimeException('Enter a name, valid email, and password with at least 8 characters.');
        if ((int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0) throw new RuntimeException('An account already exists. Go to login.');
        $stmt = $pdo->prepare('INSERT INTO users(name,email,password) VALUES(?,?,?)');
        $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
        $message = 'Account created. You can now sign in.';
    }
} catch (Throwable $ex) { $message = $ex->getMessage(); }
?>
<!doctype html><html lang="<?= $lang==='km'?'km':'en' ?>"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Setup · MyLife Manager</title><link rel="stylesheet" href="assets/style.css"></head><body class="auth-body"><div class="auth-card"><a class="brand" href="#"><span class="brand-icon">M</span><span>MyLife<span class="brand-light">Manager</span></span></a><div class="eyebrow">FIRST-TIME SETUP</div><div class="lang-switch"><a href="?lang=en">EN</a> / <a href="?lang=km">ខ្មែរ</a></div><h1><?= $lang==='km'?'បង្កើតគណនីរបស់អ្នក':'Create your account' ?></h1><p class="muted"><?= $lang==='km'?'វានឹងបង្កើត Database Tables និងគណនីចូលប្រើផ្ទាល់ខ្លួន។':'This creates the database tables and your private login.' ?></p><?php if ($message): ?><div class="alert info"><?= htmlspecialchars($message) ?></div><?php endif; ?><form method="post"><label><?= $lang==='km'?'ឈ្មោះរបស់អ្នក':'Your name' ?></label><input name="name" required><label><?= $lang==='km'?'អាសយដ្ឋានអ៊ីមែល':'Email address' ?></label><input type="email" name="email" required><label><?= $lang==='km'?'ពាក្យសម្ងាត់ (យ៉ាងតិច 8 តួអក្សរ)':'Password (8+ characters)' ?></label><input type="password" name="password" minlength="8" required><button class="primary full"><?= $lang==='km'?'បង្កើតគណនី':'Create account' ?></button></form><p class="muted tiny"><?= $lang==='km'?'បន្ទាប់ពីដំឡើងរួច សូមលុប ឬប្ដូរឈ្មោះ setup.php ដើម្បីសុវត្ថិភាព។':'After setup, delete or rename setup.php for security.' ?></p><a href="login.php" class="text-link"><?= $lang==='km'?'ទៅកាន់ទំព័រចូលគណនី →':'Go to sign in →' ?></a></div></body></html>
