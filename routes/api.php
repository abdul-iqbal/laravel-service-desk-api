<?php

use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware(['api.key', 'throttle:60,1'])->group(function (): void {
    Route::post('tickets/{ticket}/transition', [TicketController::class, 'transition']);
    Route::apiResource('tickets', TicketController::class)->only(['index', 'store', 'show', 'update']);
});
