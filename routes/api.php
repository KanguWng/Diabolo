<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Feeds\JobsOfferController;
use App\Http\Controllers\Api\Feeds\PostController;
use App\Http\Controllers\Api\Feeds\ProductController;
use App\Http\Controllers\Api\Feeds\OfferInscriptionController;
use App\Http\Controllers\Api\User\UserController;
use App\Http\Controllers\Api\Profile\ProfileController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| These routes are loaded by the RouteServiceProvider and are assigned
| the "api" middleware group.
|
*/

// Rutas de autenticación API
Route::prefix('auth')->group(function () {
    // Registro de usuario
    Route::post('/register', [RegisterController::class, 'register']);

    // Login de usuario
    Route::post('/login', [LoginController::class, 'login']);

    // Rutas protegidas por autenticación Sanctum
    Route::middleware('auth:sanctum')->group(function () {
        
        // Logout de usuario
        Route::post('/logout', [LoginController::class, 'logout']);

        

        // Endpoint para obtener información del usuario autenticado
        Route::get('/me', function (Request $request) {
            return response()->json([
                'success' => true,
                'user' => $request->user()
            ]);
        });
    });        
});
        

Route::prefix('user')->group(function () {
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/profile', [UserController::class, 'update']);
            Route::get('/profiles/{id}', [ProfileController::class, 'show']);
            Route::post('/photo', [UserController::class, 'uploadProfilePhoto']);
            Route::put('/user/formations', [UserController::class, 'updateFormations']);
            Route::put('/user/abilities', [UserController::class, 'updateAbilities']);
            Route::delete('/profile/delete', [LoginController::class, 'deleteAccount']);

        });
});

Route::prefix('feeds')->group(function () {
    Route::middleware('auth:sanctum')->group(function () {
        Route::patch('/products/{id}/status', [ProductController::class, 'productStatus']);
        Route::get('posts/user/{userId}', [PostController::class, 'userPosts']);
        Route::apiResource('posts', PostController::class);
        Route::post('/posts/{postId}/comments', [PostController::class, 'storeComment']);
        Route::apiResource('jobs', JobsOfferController::class);
        Route::apiResource('products', ProductController::class);
        Route::delete('products/image/{id}', [ProductController::class, 'deleteImage']);
        Route::get('/posts/{postId}/likes', [PostController::class, 'likesOfPosts']);
        Route::get('/me/offers', [JobsOfferController::class, 'myOffers']);
        Route::get('/posts/{postId}/liked', [PostController::class, 'isLiked']);
        Route::apiResource('inscriptions', OfferInscriptionController::class);
        Route::post('/posts/{postId}/like-toggle', [PostController::class, 'likeToggle']);
        Route::delete('/posts/{postId}/comments/{commentId}', [PostController::class, 'destroyComment']);
    });
});