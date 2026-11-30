<?php

/*
 * Mobile API lists (api middleware) for the directory; registered by
 * DirectoryServiceProvider.
 */

use App\Modules\Directory\Http\Controllers\PublicDirectoryController;
use Illuminate\Support\Facades\Route;

Route::middleware('api')->prefix('api')->controller(PublicDirectoryController::class)->group(function () {
    Route::get('all_tombs', 'tombs');
    Route::get('all_weddings', 'weddings');
    Route::get('all_workers', 'workers');
});
