<?php
session_start();
$_SESSION['register_csrf'] = $_SESSION['register_csrf'] ?? bin2hex(random_bytes(32));
$errors = $_SESSION['register_errors'] ?? [];
$old = $_SESSION['register_old'] ?? [];
$success = $_SESSION['register_success'] ?? false;
unset($_SESSION['register_errors'], $_SESSION['register_old'], $_SESSION['register_success']);
function escape($value) { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
?>
<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Регистрация — Калькулятор</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f1f5f9;color:#172033;font:16px/1.5 system-ui,sans-serif}main{max-width:460px;margin:6vh auto;padding:32px;background:white;border-radius:16px;box-shadow:0 12px 40px #17203312}h1{margin-top:0}label{display:block;margin-top:18px}input{display:block;width:100%;padding:12px;border:1px solid #94a3b8;border-radius:7px;font:inherit}button{width:100%;padding:13px;margin-top:24px;border:0;border-radius:7px;background:#1d4ed8;color:white;font:inherit;cursor:pointer}a{color:#1d4ed8}.error{background:#fff1f2;padding:14px;color:#991b1b}.success{background:#ecfdf5;padding:14px;color:#166534}small{color:#475569}input:focus,button:focus,a:focus{outline:3px solid #93c5fd;outline-offset:2px}@media(max-width:500px){main{margin:16px;padding:24px}}
</style>
</head>
<body><main><h1>Регистрация</h1>
<?php if ($success): ?>
<p class="success" role="status">Вы зарегистрированы. Теперь можно <a href="login.html">войти в калькулятор</a>.</p>
<?php else: ?>
<?php if ($errors): ?><div class="error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= escape($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form action="register_service.php" method="post">
<input type="hidden" name="csrf" value="<?= escape($_SESSION['register_csrf']) ?>">
<label for="name">Имя</label><input id="name" name="name" required maxlength="50" autocomplete="name" value="<?= escape($old['name'] ?? '') ?>">
<label for="login">Логин</label><input id="login" name="login" required minlength="3" maxlength="32" pattern="[A-Za-z0-9_]{3,32}" autocomplete="username" aria-describedby="login-help" value="<?= escape($old['login'] ?? '') ?>"><small id="login-help">От 3 до 32 латинских букв, цифр или знаков подчёркивания.</small>
<label for="pwd">Пароль</label><input type="password" id="pwd" name="pwd" required minlength="8" maxlength="72" autocomplete="new-password" aria-describedby="password-help"><small id="password-help">От 8 символов, максимум 72 байта. Для кириллицы лимит достигается раньше.</small>
<label for="pwd_confirm">Повторите пароль</label><input type="password" id="pwd_confirm" name="pwd_confirm" required maxlength="72" autocomplete="new-password">
<button type="submit">Зарегистрироваться</button>
</form>
<?php endif; ?>
<p>Уже есть аккаунт? <a href="login.html">Войти</a></p>
</main></body></html>
