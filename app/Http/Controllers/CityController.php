<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CityController extends Controller
{
    #задание 34 "параметры в контроллерах" адрес /city/москва действие выводит название города
    public function show($name)
    {
        return 'город: ' . $name;
    }

    #задание 39 "применение параметров" адрес /cities/msk действие выводит название города по ключу
    public function byKey($key)
    {
        $cities = [
            'msk' => 'moscow',
            'spb' => 'saint petersburg',
            'ekb' => 'yekaterinburg',
        ];

        if (!isset($cities[$key])) {
            return 'город не найден';
        }

        return $cities[$key];
    }
}
