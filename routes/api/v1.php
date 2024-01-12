<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix'=>'auth',
    'as'=>'.auth'
], function(){

    Route::post('login', 'AuthController@login');
    Route::post('register', 'AuthController@register');
    Route::get('user', 'AuthController@user')->middleware('auth:sanctum');

});

Route::group([
    'as'=>'.ajax',
    'middleware'=>['auth:sanctum']
], function(){
    Route::get('ajax/{name}', 'AjaxController@get')->name('get');
    Route::post('ajax/{name}', 'AjaxController@post')->name('post');
});

// Route::get('/download/{name}/{hash_args?}', [PdfDownloadController::class, 'index'])->name('index');
Route::get('/download/{name}/{hash_args?}', 'PdfDownloadController@index')->name('index');
