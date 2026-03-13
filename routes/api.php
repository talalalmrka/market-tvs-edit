<?php

use App\Http\Controllers\ScreenApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConfigController;
use App\Http\Controllers\SettingController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::group(['prefix' => 'screens'], function () {
    Route::get('/', [ScreenApiController::class, 'index'])->name('api.screens');
    Route::get('/user/{user:slug}', [ScreenApiController::class, 'user'])->name('api.screens.user');
    Route::get('/{screen:slug}', [ScreenApiController::class, 'show'])->name('api.screen');
});

/* Route::get('/screens', function (Request $request) {
    return ScreenResource::collection(Screen::all());
}); */
Route::get('/transitions', function (Request $request) {
    return [
        'options' => slide_transition_options(),
        'values' => slide_transition_values(),
        'transitions' => slide_transitions(),
    ];
});

Route::group(['prefix' => 'config'], function(){
	Route::get("/", [ConfigController::class, 'index'])->name('api.config');
	Route::get("/all", [ConfigController::class, 'all'])->name('api.config.all');
	Route::get("/sidebar-items", [ConfigController::class, 'sidebarItems'])->name('api.config.sidebar-items');
	Route::get("/sidebar", [ConfigController::class, 'sidebar'])->name('api.config.sidebar');
	Route::get("/files", [ConfigController::class, 'files'])->name('api.config.files');
	Route::get("/file/{path}", [ConfigController::class, 'file'])->name('api.config.file');
	Route::get("/items/{path}", [ConfigController::class, 'items'])->name('api.config.items');
	Route::get("/raw/{path}", [ConfigController::class, 'raw'])->name('api.config.raw');
	Route::get("/flat/{path}", [ConfigController::class, 'flat'])->name('api.config.flat');
	Route::get("/rules/{path}", [ConfigController::class, 'rules'])->name('api.config.rules');
	Route::get("/options/{path}", [ConfigController::class, 'options'])->name('api.config.options');
	Route::get("/{path}", [ConfigController::class, 'path'])->name('api.config.path');
});

Route::group(['prefix' => 'settings'], function(){
	Route::get("/", [SettingController::class, 'index'])->name('api.settings');
	Route::get("/seed", [SettingController::class, 'seed'])->name('api.settings.seed');
	Route::get("/sidebar-items", [SettingController::class, 'sidebarItems'])->name('api.settings.sidebar-items');
	Route::get("/sidebar", [SettingController::class, 'sidebar'])->name('api.settings.sidebar');
	Route::get("/{page}", [SettingController::class, 'page'])->name('api.settings.page');

	Route::get("/{key}", [SettingController::class, 'item'])->name('api.settings.item');
	Route::get("/{setting:key}", [SettingController::class, 'show'])->name('api.settings.show');
});