<?php
    session_start();
    require '../config.php';
    //Проверка может ли пользователь выполнить действие
     if(!isset($_SESSION['name'])){
        // echo("<h2>Вы не вошли в аккаунт! <br /> Через 3 секунды вы будите перенаправлены на страницу логина</h2> <br />");
        // echo("<a href='login.html'>Воойти в аккаунт</a>");
        // echo("<meta http-equiv='refresh' content='3; url=login.html'></meta>");
        // die();
        http_response_code(401);
        echo('Вы не вошли в аккаунт!');
        exit;
  }
    $login = $_SESSION['login'];
    $operation = $_REQUEST['operation'];
    $x = $_REQUEST['x'];
    $y = $_REQUEST['y'];



    $allowed = ['plus', 'minus', 'mult'];
    if(!in_array($operation, $allowed, true)) {
        http_response_code(400);
        echo('Операция не содержится в списке допустимых!');
        exit;
    }

    if(!is_numeric($x) || !is_numeric($y)) {
        http_response_code(400);
        echo('Операнды х и у должны быть числами!');
        exit;
    }

    //Подключиться к БД
    $host = $db_host;
    $username = $db_username;
    $password_db = $db_password;
    $db = $db_name;

    $mysqli = new mysqli($host, $username, $password_db, $db, $db_port);

    //Проверка на ошибку подключения к БД
    if($mysqli->connect_error) {
        die('Ошибка подключения к БД');
    }

    //Подготовить запрос

    $query = "INSERT INTO operation (login, operation, x, y, z) VALUES(?, ?, ?, ?, ?)";
   
    $z = 0;
    //Выполнить вычисления

    if($operation === 'plus'){
        $z = $x + $y;
    }
    elseif($operation === 'minus'){
        $z = $x - $y;
    }
    elseif($operation === 'mult'){
        $z = $x * $y;
    }
    else {
        $z = 0;
    }


    //Выполнение запроса
    //Работа по отправке запроса
    //Собщаем mysqli какой запрос выполнить
    $result = $mysqli->prepare($query);

    //Далее прокидываю внутрь запроса параметры вместо "?"

    $result->bind_param('ssddd', $login, $operation, $x, $y, $z);
    //Выполняем наконец-то запрос
    $result->execute();
    //Закрываем конекцию
    $result->close();
    $mysqli->close();

    
    //Направить результат клиенту для вывода на интерфейс

    echo($z);