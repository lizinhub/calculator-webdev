<?php
    session_start();
    require '../config.php';
    if(!isset($_SESSION['name'])) {
        http_response_code(401);
        echo('Вы не вошли в аккаунт!');
        exit;
    }

    $allowed = ['operation_date', 'operation', 'x', 'y', 'z'];

    $date_from = '2000-01-01'; // очень давно
    $date_to = '2100-01-01'; // очень нескоро

    if(!empty($_GET['date_from'])) {
        $date_from = $_GET['date_from'];
    }

    if(!empty($_GET['date_to'])) {
        $date_to = $_GET['date_to'];
    }

    $sort = 'operation_date';
    $dir = 'DESC';

    if(isset($_GET['sort']) && in_array($_GET['sort'], $allowed)) {
        $sort = $_GET['sort'];
            }
    if(isset($_GET['dir']) && $_GET['dir'] == 'ASC') {
        $dir = $_GET['dir'];
            }



    // Пустое поле не задаёт ограничение; ноль является допустимым значением.
    function readResultFilter($name) {
        if (!isset($_GET[$name]) || $_GET[$name] === '') {
            return null;
        }

        if (!is_string($_GET[$name]) || !is_numeric($_GET[$name])) {
            http_response_code(400);
            exit('Некорректное значение фильтра результата');
        }

        $value = (float) $_GET[$name];
        if (!is_finite($value)) {
            http_response_code(400);
            exit('Значение фильтра результата вне допустимого диапазона');
        }

        return $value;
    }

    $z_max = readResultFilter('z_max');
    $z_min = readResultFilter('z_min');

    if ($z_min !== null && $z_max !== null && $z_min > $z_max) {
        http_response_code(400);
        exit('Результат не меньше не может превышать Результат не больше');
    }

     $limit = $app_limit;

     if(isset($_GET['limit']) && $_GET['limit'] !=0) {
        $limit = $_GET['limit'];
     }

    $host = $db_host;
    $username = $db_username;
    $password_db = $db_password;
    $db = $db_name;

   

    $page = 1;

    if(!empty($_GET['page'])) {
        $page = (int) $_GET['page'];
    }

    if ($page < 1) {
        $page = 1;
    }

    $offset = ($page - 1) * $limit;

    $mysqli = new mysqli($host, $username, $password_db, $db, $db_port);

    // Обработка ошибки подключения к БД
    if($mysqli->connect_error) {
        die('Ошибка подключения к БД');
    }

    $login = $_SESSION['login'];

    //Подсчет количества элементов в БД

    $queryCount = "SELECT COUNT(*) as total FROM operation WHERE login = ? AND DATE(operation_date) BETWEEN ? AND ?
        AND (? IS NULL OR z <= ?)
        AND (? IS NULL OR z >= ?)";

    $resultCount = $mysqli->prepare($queryCount);
    $resultCount->bind_param('sssdddd', $login, $date_from, $date_to, $z_max, $z_max, $z_min, $z_min);
    $resultCount->execute();
    $row = $resultCount->get_result()->fetch_assoc();
    $total = $row['total'];
    $resultCount->close();

    $totalPages = ceil($total / $limit);
    if($totalPages == 0) {
        $totalPages = 1;
    }

    $sum = $total * $price_per_op;

    $query = "SELECT operation_date, x, y, z, operation FROM operation WHERE login = ? AND DATE(operation_date) BETWEEN ? AND ?
        AND (? IS NULL OR z <= ?)
        AND (? IS NULL OR z >= ?)
        ORDER BY $sort $dir LIMIT ? OFFSET ?";

    $result = $mysqli->prepare($query);
    $result->bind_param('sssddddii', $login, $date_from, $date_to, $z_max, $z_max, $z_min, $z_min, $limit, $offset);

    $result->execute();

    $calcs_db = $result->get_result();

    $calcs = array();

    while($row = $calcs_db->fetch_assoc()) {
        $calcs[] = $row;
    }

    $result->close();
    $mysqli->close();



    echo json_encode([
        'calcs' => $calcs,
        'total' => $total,
        'totalPages' => $totalPages,
        'sum' => $sum,
    ]);