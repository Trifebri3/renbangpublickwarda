<?php

use App\Http\Controllers\PortalApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('portal-api')->group(function () {
    Route::get('/summary', [PortalApiController::class, 'summary']);
    Route::get('/map-locations', [PortalApiController::class, 'mapLocations']);
    Route::get('/programs', [PortalApiController::class, 'programs']);
    Route::get('/agendas', [PortalApiController::class, 'agendas']);
    Route::get('/articles', [PortalApiController::class, 'articles']);
    Route::get('/articles/{slug}', [PortalApiController::class, 'article']);
    Route::get('/impacts', [PortalApiController::class, 'impacts']);
    Route::get('/gallery', [PortalApiController::class, 'gallery']);
    Route::get('/organization', [PortalApiController::class, 'organization']);
});

Route::get('/{any?}', function () {
    return view('app');
})->where('any', '^(?!portal-api|up).*$');
