<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WordController; //WordControllerを使うと宣言

//「/」アクセスしたらwelcomeビューを表示する
Route::get('/', function () {
    return view('welcome');
});

//wordsのCRUD操作のルートをまとめて設定する
//Route::resourceと書くだけで７つのURLが自動で作られる
Route::resource('words',WordController::class);
