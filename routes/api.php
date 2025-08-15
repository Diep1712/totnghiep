<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebhookController; // Nhớ import

// Dán route webhook của bạn vào đây
Route::post('/webhooks/sepay', [WebhookController::class, 'handleSepay']);