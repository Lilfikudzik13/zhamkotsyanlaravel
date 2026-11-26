<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

#задание 1 "введение" адрес /test выводит сообщение
Route::get('/test', function () {
    return 'это страница /test';
});

#задание 2 "введение" адрес /dir/test выводит сообщение
Route::get('/dir/test', function () {
    return 'это страница /dir/test';
});

#задание 3 "введение" маршруты /about и /contacts
#задание 21 "именованные маршруты" адрес /about имя about
#задание 27 "маршруты для контроллеров" адреса /about и /contacts вызывают about и contacts
Route::get('/about', [PageController::class, 'about'])->name('about');

Route::get('/contacts', [PageController::class, 'contacts']);

#задание 26 "маршруты для контроллеров" адрес /user/all вызывает действие all
Route::get('/user/all', [UserController::class, 'all']);

#задание 4 "параметры" адрес /user/вась выводит имя
#задание 32 "параметры в контроллерах" адрес /user/вась выводит имя из параметра
Route::get('/user/{name}', [UserController::class, 'show']);

#задание 5 "параметры" адрес /city/москва выводит город
#задание 34 "параметры в контроллерах" адрес /city/москва действие выводит название города
Route::get('/city/{name}', [CityController::class, 'show']);

#задание 6 "несколько параметров" адрес /user/петров/вась выводит фи
#задание 33 "параметры в контроллерах" адрес /user/петров/вась выводит фамилию и имя
Route::get('/user/{surname}/{name}', [UserController::class, 'showFull']);

#задание 7 "несколько параметров" адрес /city/россия/москва выводит страну и город
Route::get('/city/{country}/{name}', function ($country, $name) {
    return 'страна: ' . $country . ' город: ' . $name;
});

#задание 8 "несколько параметров" адрес /post/3/comment/15 выводит номер поста и номер комма
Route::get('/post/{id}/comment/{num}', function ($id, $num) {
    return 'пост: ' . $id . ' комментарий: ' . $num;
});

#задание 9 "необязательные параметры" адреса /page и /page/5
Route::get('/page/{num?}', function ($num = 1) {
    return 'страница: ' . $num;
});

#задание 10 "ограничения параметров" адрес /user/5 где id только число
Route::get('/user/{id}', function ($id) {
    return 'id пользователя: ' . $id;
})->where('id', '[0-9]+')->name('user');

#задание 11 "ограничения параметров" адрес /product/1234 где ровно 4 цифры должно быть
Route::get('/product/{code}', function ($code) {
    return 'код товара: ' . $code;
})->where('code', '[0-9]{4}');

#задание 12 "ограничения на несколько параметров" адрес /posts/2024-05-15 где date в формате год-месяц-день
Route::get('/posts/{date}', function ($date) {
    return 'дата: ' . $date;
})->where('date', '[0-9]{4}-[0-9]{2}-[0-9]{2}');

#задание 13 "ограничения на несколько параметров" адрес /2024/05/15 год месяц день
Route::get('/{year}/{month}/{day}', function ($year, $month, $day) {
    return 'год: ' . $year . ' месяц: ' . $month . ' день: ' . $day;
})->where('year', '[0-9]{4}')->where('month', '[0-9]{2}')->where('day', '[0-9]{2}');

#задание 14 "ограничения на несколько параметров" адрес /users/name где order только name surname age
Route::get('/users/{order}', function ($order) {
    return 'сортировка: ' . $order;
})->whereIn('order', ['name', 'surname', 'age']);

#задание 15 "шаблонные ограничения параметров" адрес /tag/php8 где slug буквы и цифры
Route::get('/tag/{slug}', function ($slug) {
    return 'тег: ' . $slug;
})->whereAlphaNumeric('slug');

#задание 18 "группировка маршрутов" адреса /admin/users и /admin/user/5
Route::prefix('admin')->group(function () {
    Route::get('/users', function () {
        return 'все пользователи';
    });
    Route::get('/user/{id}', function ($id) {
        return 'id пользователя: ' . $id;
    });
});

#задание 19 "группировка маршрутов" адреса /shop/product/all и /shop/product/5 и /shop/category/5
Route::prefix('shop')->group(function () {
    Route::get('/product/all', function () {
        return 'все товары';
    });
    Route::get('/product/{id}', function ($id) {
        return 'товар: ' . $id;
    });
    Route::get('/category/{id}', function ($id) {
        return 'категория: ' . $id;
    });
});

#задание 20 "именованные маршруты" адреса /user/profile и /user/5 имена profile и user
Route::get('/user/profile', function () {
    return 'профиль';
})->name('profile');


#!!КОНТРОЛЛЕРЫ!!

#задание 25 "маршруты для контроллеров" адрес /user вызывает действие show
Route::get('/user', [UserController::class, 'show']);

#задание 28 "маршруты для контроллеров" адреса /page1 /page2 /page3 вызывают show1 show2 show3
Route::get('/page1', [PageController::class, 'show1']);

Route::get('/page2', [PageController::class, 'show2']);

Route::get('/page3', [PageController::class, 'show3']);

#задание 31 "генерация контроллеров" адрес /article вызывает действие show
Route::get('/article', [ArticleController::class, 'show']);

#задание 35 "параметры в контроллерах" адрес /post/5 где id только число
Route::get('/post/{id}', [PostController::class, 'show'])->whereNumber('id');

Route::get('/users/{name}/city', [UserController::class, 'city']);

#задание 38 "применение параметров" адрес /users/index/2 выводит имя по индексу
Route::get('/users/index/{index}', [UserController::class, 'byIndex']);

#задание 39 "применение параметров" адрес /cities/msk выводит название города по ключу
Route::get('/cities/{key}', [CityController::class, 'byKey']);

#задание 40 "применение параметров" адрес /users/1/2 выводит имя по строке и столбцу
Route::get('/users/{row}/{col}', [UserController::class, 'byCoords']);
