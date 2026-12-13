<?php
session_start(); //Подключаем сессионное хранилище
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Демо</title>
    <style>
        h2 {
            text-align: center;
            padding-block: 40px;
        }
        .night {
            background-color: black;
            color: white;
        }
        .evening {
            background-color: darkblue;
            color: white;
            }
        .afternoon {
            color: darkgreen;
            }
        .morning {
            background-color: orange;
            color: black;
            }
        .weekend {
            color: red;
            }
    </style>
</head>
<body>
    <?php

    echo "<h2>Привет, " . $_SESSION['name'] . "!</h2>";
    //$x = 2;
    //$y = 2;
    //$z =$x + $y;
    //echo "Это работает PHP!";
    //echo "$x + $y=$z";
    //echo "<h1>$x+$y=$z</h1>";    
    date_default_timezone_set("Europe/Moscow");
    //date_default_timezone_set("Asia/Yakutsk");
    //date_default_timezone_set("America/Los_Angeles");
    //date_default_timezone_set("Europe/London");
    $now = date("H:i:s");
    echo "<h2>Вы зашли на страницу в $now</h2>";
    $hour = date("H");
    if($hour < 6) {
        echo "<h2 class='night'>Доброй ночи!</h2>";
    }
    if($hour >= 6 and $hour < 12) {
        echo "<h2 class='morning'>Доброе утро!</h2>";
    }
    if($hour >= 12 and $hour < 18) {
        echo "<h2 class='afternoon'>Добрый день!</h2>";
    }
    if($hour >= 18) {
        echo "<h2 class='evening'>Добрый вечер!</h2>";
    }
    
    //Вывод информации о пользователе зашедшем на наш сервер
    echo "<pre>";
    //для вывода всего массива информации о пользователе
        //print_r($_SERVER);
    echo "Ваш браузер: " . $_SERVER['HTTP_USER_AGENT'] . "<br>";
    echo "Ваш IP-адрес: " . $_SERVER['REMOTE_ADDR'] . "<br>";
    echo "Ваш URL: " . $_SERVER['REQUEST_URI'] . "<br>";   
    echo "</pre>";

    $phrase = ['Не забудьте сохранить файл', 'Обязательно ставьте точку с запятой', 'PHP выполняется на сервере!', 'Кавычки снаружи двойные, а внутри одинарные'];
    $index = rand(0, count($phrase) -1);
    echo "<h2>Совет дня: " . $phrase[$index] . "</h2>";
    //echo $phrase[3];
        echo "<h2>";
    for($i=1; $i <= $hour; $i++) {
        echo "*";
    }
    echo "</h2>"; 
    
    // Вывод текущего дня недели на русском языке
    $weekday = date("N"); // 1 (понедельник) - 7 (воскресенье)
    $days = [
        1 => 'Понедельник',
        2 => 'Вторник',
        3 => 'Среда',
        4 => 'Четверг',
        5 => 'Пятница',
        6 => 'Суббота',
        7 => 'Воскресенье'
    ];
    
    if($weekday == 6 || $weekday == 7) {
        echo "<h2 class='weekend'>Сегодня выходной!</h2>";
    } else {
        echo "<h2>Сегодня " . $days[$weekday] . "</h2>";
    }
    
    ?>

    
</body>
</html>