<?php

use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/events');

// Veřejná část: seznam (index) a detail (show). Ostatní akce resource routy patří správě.
Route::resource('events', EventController::class);
Route::post('events/{event}/registrations', [RegistrationController::class, 'store'])->name('events.registrations.store');

// Správa: přehled všech akcí včetně nepublikovaných a seznam registrovaných.
Route::get('admin/events', [AdminEventController::class, 'index'])->name('admin.events.index');
Route::get('admin/events/{event}', [AdminEventController::class, 'show'])->name('admin.events.show');
