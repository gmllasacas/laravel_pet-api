<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return \Illuminate\Support\Facades\Redirect::to('login');
});

Route::get('/health', 'App\Http\Controllers\HealthController@index');

Route::group(['prefix' => 'login', 'as' => 'login.'], function () {
    Route::get('/', 'App\Http\Controllers\LoginController@index');
    Route::post('/', 'App\Http\Controllers\LoginController@signIn');
    Route::get('/sign-out', 'App\Http\Controllers\LoginController@signOut');
});

Route::get('/docs/{version?}', [
    'as' => 'docs_api_version',
    'uses' => 'App\Http\Controllers\api\v1\DocsController@index'
]);

Route::group(['prefix' => 'web', 'as' => 'web.'], function () {
    Route::get('/appointment/{appointment_id}/check-in/{signature}', 'App\Http\Controllers\api\v1\AppointmentController@checkIn');
});
