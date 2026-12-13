<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit;
}
$login = is_string($_POST['login'] ?? null) ? trim($_POST['login']) : '';
$pwd = is_string($_POST['pwd'] ?? null) ? $_POST['pwd'] : '';
require __DIR__ . '/config.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $db = new mysqli($db_host, $db_username, $db_password, $db_name, $db_port);
    $db->set_charset('utf8mb4');
    $query = $db->prepare('SELECT login, name, pwd_hash FROM `user` WHERE login = ?');
    $query->bind_param('s', $login);
    $query->execute();
    $user = $query->get_result()->fetch_assoc();
    if ($user && password_verify($pwd, $user['pwd_hash'])) {
        session_regenerate_id(true);
        $_SESSION['name'] = $user['name'];
        $_SESSION['login'] = $user['login'];
        header('Location: calc.php', true, 303);
        exit;
    }
    http_response_code(401);
    $message = 'Неверный логин или пароль.';
} catch (mysqli_sql_exception $exception) {
    http_response_code(503);
    error_log('Login database error: ' . $exception->getCode());
    $message = 'База данных временно недоступна.';
}
?>
<!doctype html><html lang="ru"><meta charset="utf-8"><title>Вход</title>
<p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p><a href="login.html">Вернуться ко входу</a></html>
