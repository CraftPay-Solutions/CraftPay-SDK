<?php

use CraftPay\Sdk\Gateway\Http\Controllers\GatewayPaymentController;
use CraftPay\Sdk\Gateway\Http\Middleware\ValidateCraftPayRequest;
use Illuminate\Support\Facades\Route;

Route::prefix(config('craftpay.gateway.route_prefix', 'api/craftpay'))
    ->middleware(['api', ValidateCraftPayRequest::class])
    ->group(function () {
        Route::post('/payments/create', [GatewayPaymentController::class, 'create']);
    });
