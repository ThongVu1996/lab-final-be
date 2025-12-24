<?php

use App\Http\Controllers\AuthController;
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

// Route xử lý đăng nhập cho Admin
Route::post('/login', [AuthController::class, 'login']);

// Route ví dụ cần bảo mật (nếu bạn dùng Sanctum sau này)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
