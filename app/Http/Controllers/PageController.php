<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    // было: Route::get('/', function () { ... })->name('home')
    public function home()
    {
        return view('route', [
            'title' => 'Главная страница',
            'text' => 'Логика этой страницы перенесена из замыкания в PageController@home.',
            'route' => '/',
            'handler' => 'PageController@home',
        ]);
    }

    // было: Route::get('/about', function () { ... })
    public function about()
    {
        return view('route', [
            'title' => 'О проекте',
            'text' => 'Учебный проект по контроллерам Laravel.',
            'route' => '/about',
            'handler' => 'PageController@about',
        ]);
    }

    // было: Route::get('/catalog/{id}', function (string $id) { ... })
    public function catalog(string $id)
    {
        return view('route', [
            'title' => 'Товар №' . $id,
            'text' => 'Карточка товара из каталога.',
            'route' => '/catalog/' . $id,
            'handler' => 'PageController@catalog',
        ]);
    }

    // было: Route::get('/hello/{name?}', function (string $name = 'гость') { ... })
    public function hello(string $name = 'гость')
    {
        return view('route', [
            'title' => 'Привет, ' . $name . '!',
            'text' => 'Имя пришло из адреса в метод контроллера.',
            'route' => '/hello/' . $name,
            'handler' => 'PageController@hello',
        ]);
    }

    // было: Route::get('/user/{id}', function (string $id) { ... })
    public function show(string $id)
    {
        return view('route', [
            'title' => 'Страница пользователя №' . $id,
            'text' => 'Метод show принимает параметр {id} из адреса.',
            'route' => '/user/' . $id,
            'handler' => 'PageController@show',
        ]);
    }

    // было: Route::get('/posts/{post}/comments/{comment}', function (...) { ... })
    public function comment(string $post, string $comment)
    {
        return view('route', [
            'title' => 'Статья №' . $post . ', комментарий №' . $comment,
            'text' => 'Оба значения пришли в метод контроллера из адреса.',
            'route' => '/posts/' . $post . '/comments/' . $comment,
            'handler' => 'PageController@comment',
        ]);
    }

    // было: Route::get('/courses/{slug}', function (string $slug) { ... })
    public function course(string $slug)
    {
        return view('route', [
            'title' => 'Курс: ' . $slug,
            'text' => 'Страница курса по его короткому имени.',
            'route' => '/courses/' . $slug,
            'handler' => 'PageController@course',
        ]);
    }
}
