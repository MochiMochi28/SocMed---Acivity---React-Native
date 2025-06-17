<?php

use App\Http\Controllers\PostCommentsController;
use App\Http\Controllers\PostsController;
use App\Http\Controllers\UserprofilesController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;




Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:api');
Route::post('changepassword', [AuthController::class, 'changePassword'])->middleware('auth:api');
Route::get("token", [AuthController::class, "checkToken"])->middleware("auth:api");


Route::get("loggedUser", [UserController::class, "user"])->middleware('auth:api');
Route::get("users",[UserController::class,"users"])->middleware('auth:api');
Route::get("userposts",[UserController::class,"allUserPosts"]);
Route::get("userpost/{userpost}",[UserController::class,"viewOtherProfile"])->middleware('auth:api');;


Route::patch('userprofile/{userprofile}', [UserprofilesController::class, "update"])->middleware('auth:api');


Route::group(['prefix' => 'user', 'middleware'=>'auth:api'], function (){
    Route::patch("/{post}", [UserController::class,"update"]);
    Route::get("/",[UserController::class,"index"]);
    Route::get("/{post}", [UserController::class,"show"]);
    Route::delete("/{post}", [UserController::class,"destroy"]);
});
Route::group(['prefix' => 'post', 'middleware'=>'auth:api'], function (){
    Route::post("/",[PostsController::class,"store"]);
    Route::patch("/{post}", [PostsController::class,"update"]);
    Route::get("/",[PostsController::class,"index"]);
    Route::get("/{post}", [PostsController::class,"show"]);
    Route::delete("/{post}", [PostsController::class,"destroy"]);
});

Route::group(['prefix' => 'comment', 'middleware'=>'auth:api'], function (){
    Route::post("/",[PostCommentsController::class,"store"]);
    Route::patch("/{comment}", [PostCommentsController::class,"update"]);
    Route::get("/",[PostCommentsController::class,"index"]);
    Route::get("/{comment}", [PostCommentsController::class,"show"]);
    Route::delete("/{comment}", [PostCommentsController::class,"destroy"]);
});

