<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

$router->get('/login', 'AuthController@show_login');
$router->get('/register', 'AuthController@show_register');
$router->get('/', 'Controller@home');
$router->get('/logout', 'AuthController@logout');

$router->get('/profile', 'Controller@profile');
$router->post('/profile', 'Controller@profile');

$router->get('/laporan-penilaian', 'Controller@laporan_penilaian');

$router->post('/payment/callback', 'Controller@handleNotification');


$router->get('/cron/tagihan', 'Controller@cek_tagihan');


$router->group([
    'prefix' => 'admin',
    'middleware' => ['auth.jwt', 'session']
], function () use ($router) {
    $router->get('/', 'AdminController@home');
    $router->get('/users', 'AdminController@users');
    $router->post('/users', 'AdminController@users');
    $router->get('/layanan', 'AdminController@layanan');
    $router->post('/layanan', 'AdminController@layanan');
    $router->get('/tagihan', 'AdminController@tagihan');
    $router->post('/tagihan', 'AdminController@tagihan');
    $router->get('/registrasi', 'AdminController@registrasi');
    $router->post('/registrasi', 'AdminController@registrasi');
    $router->get('/settings', 'AdminController@settings');
    $router->post('/settings', 'AdminController@settings');
});


$router->group(['prefix' => 'peserta'], function () use ($router) {
    $router->group(['middleware' => 'auth.jwt'], function () use ($router) {
        $router->get('/', 'PesertaController@home');
        $router->get('/tagihan', 'PesertaController@tagihan');
        $router->post('/tagihan', 'PesertaController@tagihan');
        $router->get('/layanan', 'PesertaController@layanan');
        $router->post('/layanan', 'PesertaController@layanan');
        $router->get('/langganan', 'PesertaController@langganan');
        $router->post('/langganan', 'PesertaController@langganan');
    });
});

$router->group(['prefix' => 'api'], function () use ($router) {
    // Auth Routes
    $router->post('login', 'AuthController@login');
    $router->post('register', 'AuthController@register');
});
