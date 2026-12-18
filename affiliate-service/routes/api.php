<?php

use App\Http\Controllers\Api\V1\PayoutController;
use App\Http\Controllers\Api\V1\AffiliateLinkController;
use App\Http\Controllers\Api\V1\CreatorCampaignController;
use App\Http\Controllers\Api\V1\CreatorController;
use App\Http\Controllers\Api\V1\CampaignController;
use App\Http\Controllers\Api\V1\BrandController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\TransaksiAffiliateController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // =====================================
    // ADMIN API
    // =====================================

    Route::middleware(['jwt', 'role:admin', 'throttle:oidc-api'])->group(function () {

        // TRANSAKSI AFFILIATE

        Route::post(
            '/transaksi-affiliate',
            [TransaksiAffiliateController::class, 'store']
        );

        Route::get(
            '/transaksi-affiliate/{transaction_id}',
            [TransaksiAffiliateController::class, 'show']
        );

        // BRAND MANAGEMENT

        Route::apiResource('brands', BrandController::class)
            ->only(['index', 'store', 'show', 'update']);

        // PRODUCT MANAGEMENT

        Route::apiResource('products', ProductController::class)
            ->only(['index', 'store', 'show', 'update']);

        // CAMPAIGN MANAGEMENT

        Route::apiResource('campaigns', CampaignController::class)
            ->only(['index', 'store', 'show', 'update']);

        // CREATOR MANAGEMENT

        Route::apiResource('creators', CreatorController::class)
            ->only(['index', 'store', 'show', 'update']);

        // CREATOR CAMPAIGN MANAGEMENT

        Route::get(
            '/campaigns/{campaign}/creators',
            [CreatorCampaignController::class, 'index']
        );

        Route::post(
            '/campaigns/{campaign}/creators',
            [CreatorCampaignController::class, 'store']
        );

        Route::patch(
            '/campaigns/{campaign}/creators/{creator}',
            [CreatorCampaignController::class, 'update']
        );

        // AFFILIATE LINK MANAGEMENT

        Route::get(
            '/affiliate-links',
            [AffiliateLinkController::class, 'index']
        );

        Route::post(
            '/affiliate-links',
            [AffiliateLinkController::class, 'store']
        );

        Route::get(
            '/affiliate-links/{affiliateLink}',
            [AffiliateLinkController::class, 'show']
        );

        // PAYOUT / PENCAIRAN DANA
        Route::apiResource('payouts', PayoutController::class)
         ->only(['index', 'store', 'show', 'update']
         );

    });

    // =====================================
    // CREATOR API
    // =====================================

    Route::prefix('creator/me')
        ->middleware(['jwt', 'role:creator', 'throttle:oidc-api'])
        ->group(function () {

            // Melihat campaign yang diikuti Creator.
            Route::get(
                '/campaigns',
                [CreatorCampaignController::class, 'mine']
            );

            // Melihat affiliate link milik Creator.

            Route::get(
                '/affiliate-links',
                [AffiliateLinkController::class, 'mine']
            );

            // Melihat riwayat pencairan dana milik Creator (read-only).
            Route::get(
                '/payouts',
                [PayoutController::class, 'mine']
            );

        });
});
