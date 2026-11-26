<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    #задание 31 "генерация контроллеров" адрес /article действие show выводит текст
    public function show()
    {
        return 'статья';
    }
}
