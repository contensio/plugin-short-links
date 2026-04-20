<?php

use Contensio\ShortLinks\Http\Controllers\Admin\ShortLinkController;
use Contensio\ShortLinks\Http\Controllers\Admin\ShortLinkSettingsController;
use Illuminate\Support\Facades\Route;

Route::prefix(config('contensio.route_prefix', 'account'))
    ->middleware(['web', 'contensio.auth', 'contensio.admin'])
    ->group(function () {
        Route::get('/short-links',              [ShortLinkController::class, 'index'])  ->name('contensio-short-links.index');
        Route::get('/short-links/create',       [ShortLinkController::class, 'create']) ->name('contensio-short-links.create');
        Route::post('/short-links',             [ShortLinkController::class, 'store'])  ->name('contensio-short-links.store');
        Route::get('/short-links/{id}/edit',    [ShortLinkController::class, 'edit'])   ->name('contensio-short-links.edit');
        Route::put('/short-links/{id}',         [ShortLinkController::class, 'update']) ->name('contensio-short-links.update');
        Route::delete('/short-links/{id}',      [ShortLinkController::class, 'destroy'])->name('contensio-short-links.destroy');

        Route::get('/settings/short-links',  [ShortLinkSettingsController::class, 'show']) ->name('contensio-short-links.settings');
        Route::post('/settings/short-links', [ShortLinkSettingsController::class, 'save']) ->name('contensio-short-links.settings.save');
    });
