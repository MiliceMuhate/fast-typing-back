<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\WalletController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\PhraseController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // Phrase routes
    Route::get('phrases/random', [PhraseController::class, 'getRandomPhrase']);
    Route::post('phrases/generate', [PhraseController::class, 'generatePhrase']);
    Route::apiResource('phrases', PhraseController::class);

    // Wallet routes
    Route::apiResource('wallets', WalletController::class);
    
    // Transaction routes
    Route::post('transfer', [TransactionController::class, 'transfer']);
    Route::post('withdraw', [TransactionController::class, 'withdraw']);
    Route::get('transactions/{wallet}', [TransactionController::class, 'getTransactions']);
});