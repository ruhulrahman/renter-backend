<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix'=>'auth',
    'as'=>'.auth'
], function(){

    Route::post('login', 'AuthController@login');
    Route::post('register', 'AuthController@register');

});
