<?php

use App\Http\Controllers\Web\LikeController;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminUserController;

use App\Http\Controllers\Web\RegisterController;
use App\Http\Controllers\Web\LoginController as WebLogin;
use App\Http\Controllers\Web\PostController as WebPost;
use App\Http\Controllers\Web\JobController as WebJob;
use App\Http\Controllers\Web\MarketplaceController as WebMarketplace;
use App\Http\Controllers\Web\ProfileController;

use App\Http\Controllers\Control\GeneralController;
use App\Http\Controllers\Control\CommentsController;
use App\Http\Controllers\Control\MarketplaceController;
use App\Http\Controllers\Control\OfferController;
use App\Http\Controllers\Control\PostController;
use App\Http\Controllers\Control\AnaliticController;

use Illuminate\Support\Facades\Route;


// Públicas
Route::get('/', fn() => view('home'))->name('home');
Route::get('/login', fn() => view('auth.login'))->name('login');
Route::get('/register', fn() => view('auth.register'))->name('register');
Route::post('/login', [WebLogin::class, 'login'])->name('login.submit');
Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');
Route::post('/logout', [WebLogin::class, 'logout'])->name('logout');
Route::post('/logoutAdmin', [GeneralController::class, 'logoutAdmin'])->name('admin.logout.submit');
 
// Protegidas (usuario autenticado)
Route::middleware('auth')->group(function () {
    Route::get('/inicio', [HomeController::class, 'index'])->name('profile');
    Route::resource('myprofile', ProfileController::class);
    Route::resource('marketplace', WebMarketplace::class);
    Route::resource('post', WebPost::class);
    Route::resource('job', WebJob::class);
    Route::get('/artist-profile/{id}', [ProfileController::class, 'show2'])
    ->name('artist.profile');
    Route::post('/job-offers/{id}/apply', [WebJob::class, 'apply'])->name('job.apply');
    Route::post('/posts/{post}/like', [LikeController::class, 'toggle'])->name('posts.like');
    Route::post('/comment', [CommentsController::class, 'store'])->name('comments.create');
    Route::delete('/comment/{comment}', [CommentsController::class, 'destroy'])->name('comments.destroy');
    // Panel de administración
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/general', [GeneralController::class, 'index'])->name('general');
        Route::resource('users', AdminUserController::class);
        Route::resource('comments', CommentsController::class);
        Route::resource('marketplace', MarketplaceController::class);
        Route::resource('work', OfferController::class);
        Route::resource('posts', PostController::class);
        Route::resource('analitics', AnaliticController::class);
        Route::delete('/product-image/{id}', [MarketplaceController::class, 'deleteImage'])->name('destroy.image.product');
        Route::delete('/post-image/{id}', [PostController::class, 'deleteImage'])->name('destroy.image.post');
        Route::post('/logout', [GeneralController::class, 'logoutAdmin'])->name('logout');
    });
});
 