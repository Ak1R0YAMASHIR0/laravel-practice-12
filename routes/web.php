<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Маршруты приложения (Практическая работа №12)
|--------------------------------------------------------------------------
| Логика перенесена из замыканий в методы PageController.
| В файле остались только связки «адрес → [контроллер, метод]».
| Проверка: php artisan route:list
*/

// 1. Главная страница — именованный маршрут
Route::get('/', [PageController::class, 'home'])
    ->name('home');

// 2. Статическая страница «О проекте»
Route::get('/about', [PageController::class, 'about'])
    ->name('about');

// 3. Маршрут с обязательным параметром (только цифры) и именем
Route::get('/catalog/{id}', [PageController::class, 'catalog'])
    ->whereNumber('id')
    ->name('catalog.show');

// 4. Маршрут с необязательным параметром и именем
Route::get('/hello/{name?}', [PageController::class, 'hello'])
    ->name('hello');

// 5. Маршрут с параметром из примера урока
Route::get('/user/{id}', [PageController::class, 'show'])
    ->whereNumber('id')
    ->name('users.show');

// 6. Маршрут с двумя параметрами
Route::get('/posts/{post}/comments/{comment}', [PageController::class, 'comment'])
    ->name('comments.show');

// 7. Именованный маршрут с параметром и правилом (латиница, цифры, дефис)
Route::get('/courses/{slug}', [PageController::class, 'course'])
    ->where('slug', '[A-Za-z0-9-]+')
    ->name('courses.show');
