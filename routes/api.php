<?php

use App\Http\Controllers\ProductsController;
use App\Http\Controllers\UserController;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/', function () {
    return responsee()->json([
        'message' => 'Welcome to papa'
    ]);
});
Route::middleware('throttle:3,1')->group(function () {
    Route::controller(UserController::class)->group(function () {
        Route::post('/register', 'register');
        Route::post('/login', 'login');
    });
});

Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::controller(UserController::class)->group(function () {
        Route::get('/getuser', 'getUser');
        Route::get('/user/{id}', 'showUser');
        Route::get('/edituser/{id}', 'editUser');
        Route::put('/updateuser/{id}', 'updateUser');
        Route::delete('/deleteuser/{id}', 'deleteUser');
    });
    Route::controller(ProductsController::class)->group(function () {
        Route::post('/addproduct', 'addProduct');
        Route::get('/products', 'getProducts');
        Route::get('/Products/{id}', 'getProductsbyId');
        Route::put('/updateproduct/{id}', 'updateProduct');
        Route::delete('/deleteproduct/{id}', 'deleteProduct');
    });
});
