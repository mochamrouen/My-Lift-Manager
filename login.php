<?php
require_once __DIR__ . '/includes/functions.php';
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en','km'], true)) { $_SESSION['lang']=$_GET['lang']; header('Location: login.php'); exit; }
if (logged_in()) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1'); $stmt->execute([trim($_POST['email'] ?? '')]); $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) { session_regenerate_id(true); $_SESSION['user_id'] = $user['id']; $_SESSION['user_name'] = $user['name']; header('Location: index.php'); exit; }
    $error = 'Email or password is incorrect.';
}
?><!doctype html><html lang="<?= current_lang()==="km" ? "km" : "en" ?>"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Sign in · MyLife Manager</title><link rel="stylesheet" href="assets/style.css"></head><body class="auth-body"><div class="auth-card"><a class="brand" href="#"><span class="brand-icon">M</span><span>MyLife<span class="brand-light">Manager</span></span></a><div class="eyebrow"><?= e(t('WELCOME BACK')) ?></div><div class="lang-switch"><a href="?lang=en">EN</a> / <a href="?lang=km">ខ្មែរ</a></div><h1><?= current_lang()==='km'?'ចូលគណនី':'Sign in' ?></h1><p class="muted"><?= current_lang()==='km'?'ហិរញ្ញវត្ថុ និងឯកសាររបស់អ្នក នៅកន្លែងតែមួយ។':'Your finances and files, all in one place.' ?></p><?php if ($error): ?><div class="alert danger"><?= e($error) ?></div><?php endif; ?><form method="post"><label><?= current_lang()==='km'?'អាសយដ្ឋានអ៊ីមែល':'Email address' ?></label><input type="email" name="email" required autofocus><label><?= current_lang()==='km'?'ពាក្យសម្ងាត់':'Password' ?></label><input type="password" name="password" required><button class="primary full"><?= current_lang()==='km'?'ចូលគណនី →':'Sign in →' ?></button></form><p class="muted tiny"><?= current_lang()==='km'?'ប្រើលើកដំបូងមែនទេ?':'First time here?' ?> <a class="text-link" href="setup.php"><?= current_lang()==='km'?'បង្កើតគណនី':'Set up your account' ?></a></p></div></body></html>
