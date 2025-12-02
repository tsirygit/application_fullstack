<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\LogoutController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\Auth\VerifyEmailController;
use App\Http\Controllers\Api\Auth\ResetPasswordController;
use App\Http\Controllers\Api\commentaire\CommentaireController;
use App\Http\Controllers\Api\publication\PublicationController;
use App\Http\Controllers\Api\commentaire\CommentaireReponseController;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/register', RegisterController::class, 'register');
Route::post('/login', LoginController::class, 'login');
Route::post('/logout',LogoutController::class,'logout');
Route::post('/password/email', [ResetPasswordController::class, 'ResetLinkSendEmail'])->name('SendEmail');
Route::post('/password/reset', [ResetPasswordController::class, 'ResetPassword'])->name('ResetPassword');
Route::post('/email/verify/send', [VerifyEmailController::class, 'SendEmail']);
Route::post('/email/verify', [VerifyEmailController::class, 'verify'])->name('verify-email');

Route::middleware(['auth:sanctum'])->apiResource('publication', PublicationController::class);
Route::middleware(['auth:sanctum'])->apiResource('commentaire', CommentaireController::class);
Route::middleware(['auth:sanctum'])->apiResource('commentaire_reponse', CommentaireReponseController::class);
