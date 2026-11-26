<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    #задание 35 "параметры в контроллерах" адрес /post/5 где id только число
    public function show($id)
    {
        return 'номер поста: ' . $id;
    }
}
