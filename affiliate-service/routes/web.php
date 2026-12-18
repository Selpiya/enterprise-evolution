<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/campaigns', function () {
    return view('campaigns.index');
})->name('campaigns.index');

Route::get('/creators', function () {
    return view('creators.index');
})->name('creators.index');

Route::get('/affiliate-links', function () {
    return view('affiliate-links.index');
})->name('affiliate-links.index');

// PUBLIC AFFILIATE REDIRECT
Route::get(
    '/r/{code}',
    [\App\Http\Controllers\PublicAffiliateRedirectController::class, 'redirect']
)
    ->where('code', '[A-Za-z0-9]+')
    ->name('affiliate.redirect');

Route::get('/payouts', function () {
    return view('payouts.index');
})->name('payouts.index');

Route::get('/brands', function () {
    return view('brands.index');
})->name('brands.index');
