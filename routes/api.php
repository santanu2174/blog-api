<?php

use App\Http\Controllers\UserAuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MemberController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/test', function () {
    return ["name"=>"santanu","channel"=>"code step by step"];
});

Route::post('signup',[UserAuthController::class,'signup']);
Route::post('login',[UserAuthController::class,'login']);

Route::group(['middleware'=>"auth:sanctum"],function(){
Route::get('users',[UserController::class,'list']);
Route::post('add',[UserController::class,'add']);
Route::post('add-user',[UserController::class,'addUser']);
Route::put('update-user',[UserController::class,'updateUser']);
Route::delete('deleteUser/{id}',[UserController::class,'deleteUser']);
Route::get('searchUser/{name}',[UserController::class,'seacrhUser']);
Route::resource('member',MemberController::class);
});

Route::get('login',[UserAuthController::class,'login'])->name('login');
