<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\NotifController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ReplyController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| GUEST (BELUM LOGIN)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
    Route::get('/registrasi', [AuthController::class, 'formRegistrasi'])->name('registrasi');
    Route::post('/login', [AuthController::class, 'login'])->name('action_login');
    Route::post('/registrasi', [AuthController::class, 'registrasi'])->name('action_registrasi');
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user'])->group(function () {

    // DASHBOARD USER
    Route::get('/', [HomeController::class, 'index'])->name('user.dashboard');
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::get('/seePost/{post}', [PostController::class, 'seePost'])->name('seePost');

    // EXPLORE & SEARCH
    Route::get('/explorePeople', [UserController::class, 'explorePeople'])->name('explorePeople');
    Route::get('/searching', [UserController::class, 'explorePeople'])->name('search');

    // PROFILE
    Route::get('/Profile/{people}', [UserController::class, 'seeProfile'])->name('seeProfile');


    Route::get('/home2', [HomeController::class, 'indexMyFollowing'])->name('home2');
    Route::get('/explore', [HomeController::class, 'searchRoute'])->name('searchRoute');

    // POST
    Route::get('/formPost', [PostController::class, 'formPost'])->name('formPost');
    Route::post('/createPost', [PostController::class, 'createPost'])->name('createPost');
    Route::delete('/deletePost/{post}', [PostController::class, 'deletePost'])->name('deletePost');

    // COMMENT
    Route::post('/sendComment/{post}', [CommentController::class, 'sendComment'])->name('sendComment');
    Route::delete('/deleteComment/{post}/{comment}', [CommentController::class, 'deleteComment'])->name('deleteComment');

    // REPLY
    Route::post('/sendReply/{post}/{comment}', [ReplyController::class, 'sendReply'])->name('sendReply');
    Route::delete('/deleteReply/{comment}/{reply}', [ReplyController::class, 'deleteReply'])->name('deleteReply');

    // MY PROFILE
    Route::get('/MyProfile', [UserController::class, 'myProfile'])->name('myProfile');
    Route::get('/editProfile', [UserController::class, 'editProfileForm'])->name('editProfileForm');
    Route::post('/editProfile', [UserController::class, 'editProfile'])->name('editProfile');
    Route::post('/confirmPassword', [UserController::class, 'confirmPassword'])->name('confirmPassword');

    // FOLLOW
    Route::post('/follow/{people}', [FollowController::class, 'follow'])->name('follow');
    Route::delete('/deleteFollower/{people}', [FollowController::class, 'deleteFollower'])->name('deleteFollower');
    Route::get('/seeFollower/{people}', [FollowController::class, 'seeFollower'])->name('seeFollower');
    Route::get('/seeFollowing/{people}', [FollowController::class, 'seeFollowing'])->name('seeFollowing');
    Route::get('/searchFollower/{people}', [FollowController::class, 'seeFollower'])->name('searchFollower');
    Route::get('/searchFollowing/{people}', [FollowController::class, 'seeFollowing'])->name('searchFollowing');

    // BOOKMARK
    Route::get('/MyBookmark', [BookmarkController::class, 'index'])->name('myBookmark');
    Route::post('/addBookmark/{post}', [BookmarkController::class, 'addBookmark'])->name('addBookmark');

    // LIKE
    Route::post('/likePost/{post}', [LikeController::class, 'likePost'])->name('likePost');
    Route::get('/seeWhoLike/{post}', [LikeController::class, 'seeWhoLike'])->name('seeWhoLike');
    Route::post('/likeComment/{post}/{comment}', [LikeController::class, 'likeComment'])->name('likeComment');

    // NOTIF
    Route::get('/myNotifikasi', [NotifController::class, 'myNotifikasi'])->name('myNotifikasi');
});

/*
|--------------------------------------------------------------------------
| AUTH (SEMUA YANG SUDAH LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
