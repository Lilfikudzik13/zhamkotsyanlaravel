<?php

namespace App\Http\Controllers;

class UserController extends Controller
{
    #задание 22 "контроллеры" действие show выводит текст
    #задание 25 "маршруты для контроллеров" адрес /user вызывает действие show
    #задание 32 "параметры в контроллерах" адрес /user/вась выводит имя из параметра
    public function show($name = 'гость')
    {
        return 'имя пользователя: ' . $name;
    }

    #задание 23 "контроллеры" действия all и info выводят свой текст
    #задание 26 "маршруты для контроллеров" адрес /user/all вызывает действие all
    public function all()
    {
        return 'все пользователи';
    }

    public function info()
    {
        return 'информация о пользователях';
    }

    #задание 33 "параметры в контроллерах" адрес /user/петров/вась выводит фамилию и имя
    public function showFull($surname, $name)
    {
        return 'фамилия: ' . $surname . ' имя: ' . $name;
    }

    #задание 36 "применение параметров" адрес /users/вась/city выводит город юзера
    #задание 37 "применение параметров" если юзера нет выводит сообщение
    public function city($name)
    {
        $users = [
            'user1' => 'city1',
            'user2' => 'city2',
            'user3' => 'city3',
            'user4' => 'city4',
            'user5' => 'city5',
        ];

        if (!isset($users[$name])) {
            return 'пользователь не найден';
        }

        return $users[$name];
    }

    #задание 38 "применение параметров" адрес /users/index/2 выводит имя по индексу
    public function byIndex($index)
    {
        $users = [
            'user1',
            'user2',
            'user3',
            'user4',
            'user5',
        ];

        return $users[$index];
    }

    #задание 40 "применение параметров" адрес /users/1/2 выводит имя по строке и столбцу
    public function byCoords($row, $col)
    {
        $users = [
            ['user1', 'user2', 'user3'],
            ['user4', 'user5', 'user6'],
            ['user7', 'user8', 'user9'],
        ];

        return $users[$row][$col];
    }
}
