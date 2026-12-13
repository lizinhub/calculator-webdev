<?php
session_start();
function redirectToRegister() {
    header('Location: register.php', true, 303);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Метод не поддерживается.');
}
function field($name) {
    return isset($_POST[$name]) && is_string($_POST[$name]) ? $_POST[$name] : '';
}
$name = trim(field('name'));
$login = trim(field('login'));
$pwd = field('pwd');
$confirmation = field('pwd_confirm');
$errors = [];
$csrf = field('csrf');
if (!isset($_SESSION['register_csrf']) || !hash_equals($_SESSION['register_csrf'], $csrf)) {
    $errors[] = 'Срок действия формы истёк. Обновите страницу и попробуйте снова.';
}
if (!preg_match('/\A[^\p{C}]{1,50}\z/u', $name)) {
    $errors[] = 'Введите имя длиной от 1 до 50 символов без управляющих символов.';
}
if (!preg_match('/\A[A-Za-z0-9_]{3,32}\z/', $login)) {
    $errors[] = 'Логин должен содержать от 3 до 32 латинских букв, цифр или знаков подчёркивания.';
}
if (strpos($pwd, "\0") !== false || !preg_match('/\A.{8,}\z/us', $pwd) || strlen($pwd) > 72) {
    $errors[] = 'Пароль должен содержать минимум 8 символов и занимать не больше 72 байт.';
}
if ($pwd !== $confirmation) {
    $errors[] = 'Пароли не совпадают.';
}
if (!$errors) {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    try {
        require __DIR__ . '/config.php';
        $db = new mysqli($db_host, $db_username, $db_password, $db_name, $db_port);
        $db->set_charset('utf8mb4');
        $query = $db->prepare('SELECT login FROM `user` WHERE login = ? LIMIT 1');
        $query->bind_param('s', $login);
        $query->execute();
        $query->store_result();
        if ($query->num_rows > 0) {
            $errors[] = 'Этот логин уже занят. Выберите другой.';
        } else {
            $hash = password_hash($pwd, PASSWORD_DEFAULT);
            $insert = $db->prepare('INSERT INTO `user` (login, name, pwd_hash) VALUES (?, ?, ?)');
            $insert->bind_param('sss', $login, $name, $hash);
            $insert->execute();
            $insert->close();
            $_SESSION['register_success'] = true;
            $_SESSION['register_csrf'] = bin2hex(random_bytes(32));
            unset($_SESSION['register_old'], $_SESSION['register_errors']);
        }
        $query->close();
        $db->close();
    } catch (mysqli_sql_exception $exception) {
        if ((int) $exception->getCode() === 1062) {
            $errors[] = 'Этот логин уже занят. Выберите другой.';
        } else {
            error_log('Registration database error: ' . $exception->getCode());
            $errors[] = 'Не удалось создать аккаунт. Попробуйте позже.';
        }
    }
}
if ($errors) {
    $_SESSION['register_errors'] = $errors;
    $_SESSION['register_old'] = ['name' => substr($name, 0, 200), 'login' => substr($login, 0, 128)];
}
redirectToRegister();
