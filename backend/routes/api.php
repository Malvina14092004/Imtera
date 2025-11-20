<?php

use App\Http\Controllers\YandexController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');

    if (!$token = auth()->attempt($credentials)) {
        return response()->json(['message' => 'Неверный логин или пароль1'], Response::HTTP_UNAUTHORIZED);
    }
    return response()->json([
        'access_token' => $token,
        'token_type' => 'bearer',
        'user' => auth()->user()
  ]);
});

Route::post('/yandex', [YandexController::class, 'getReviewsAndRatingByUrl']);

Route::middleware('auth:api')->get('/profile', function(Request $request){
    return auth()->user(); // JWT берёт пользователя из токена
});

