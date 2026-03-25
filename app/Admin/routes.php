<?php

use Illuminate\Routing\Router;
use App\Admin\Controllers\PostController;

Route::group([
    'prefix'        => config('admin.route.prefix'),
    'namespace'     => config('admin.route.namespace'),
    'middleware'    => config('admin.route.middleware'),
    'as'            => config('admin.route.prefix') . '.',
], function (Router $router) {

    $router->get('/', 'HomeController@index')->name('home');

    // 👇これ追加
    $router->resource('posts', PostController::class);

});