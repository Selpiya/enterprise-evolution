<?php

use App\Http\Controllers\Api\V1\MonitoringTransaksiAffiliateController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // API khusus Admin.
    Route::middleware(['jwt', 'role:admin', 'throttle:oidc-api'])->group(function () {

        Route::get(
            '/monitoring/ringkasan',
            [MonitoringTransaksiAffiliateController::class, 'ringkasan']
        );

        Route::get(
            '/monitoring/transaksi-affiliate',
            [MonitoringTransaksiAffiliateController::class, 'index']
        );

        Route::get(
            '/monitoring/transaksi-affiliate/{transaction_id}',
            [MonitoringTransaksiAffiliateController::class, 'show']
        );
    });

    // API khusus Creator.
    Route::prefix('creator/me')
        ->middleware(['jwt', 'role:creator', 'throttle:oidc-api'])
        ->group(function () {

            Route::get(
                '/ringkasan',
                [MonitoringTransaksiAffiliateController::class, 'ringkasanSaya']
            );

            Route::get(
                '/transaksi-affiliate',
                [MonitoringTransaksiAffiliateController::class, 'transaksiSaya']
            );

            Route::get(
                '/clicks',
                [MonitoringTransaksiAffiliateController::class, 'klikSaya']
            );

        });
});
