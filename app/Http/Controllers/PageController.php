<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    #задание 24 "контроллеры" действия show1 show2 show3 выводят свой текст
    #задание 28 "маршруты для контроллеров" адреса /page1 /page2 /page3 вызывают show1 show2 show3
    public function show1()
    {
        return 'страница 1';
    }

    public function show2()
    {
        return 'страница 2';
    }

    public function show3()
    {
        return 'страница 3';
    }

    #задание 27 "маршруты для контроллеров" адреса /about и /contacts вызывают about и contacts
    public function about()
    {
        return 'о сайте';
    }

    public function contacts()
    {
        return 'контакты: test@example.com';
    }
}
