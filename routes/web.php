<?php

use App\Http\Controllers\BreedController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ClientsController;
use App\Http\Controllers\GoogleCalendarController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\UserController;
use App\Models\Breed;
use App\Services\GoogleCalendarService;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('admin.blank');
});


Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
   Route::resource('propiedades', PropertyController::class)->names('properties');
   Route::resource('clients', 'App\Http\Controllers\PropertyController');
   Route::resource('appointments', 'App\Http\Controllers\PropertyController');


   Route::resource('calendario',CalendarController::class)->names('calendars');
   Route::get('event/calendar', [CalendarController::class,'event'])->name('calendars.event');

   Route::resource('usuarios', UserController::class)->names('users');

   Route::resource('clientes', ClientsController::class)->names('clients');
   Route::post('client/store-ajax', [ClientsController::class, 'storeAjax'])->name('clients.storeAjax');

   Route::resource('pets', PetController::class)->names('pets');

   Route::resource('racas', BreedController::class)->names('breeds');
   Route::post('breed/store-ajax', [BreedController::class, 'storeAjax'])->name('breeds.storeAjax');
});


Route::get('/test-calendar', function () {
    try {
        $event = GoogleCalendarService::storeEvent(auth()->user(), [
            'summary'     => 'Evento de Teste',
            'description' => 'Criado via Laravel',
            'start'       => now()->addHour()->format('Y-m-d\TH:i:sP'), // daqui 1 hora
            'end'         => now()->addHours(2)->format('Y-m-d\TH:i:sP'), // daqui 2 horas
            'timeZone'    => 'America/Sao_Paulo',
        ]);

        return 'Evento criado! ID: ' . $event->getId();
    } catch (\Exception $e) {
        return 'Erro: ' . $e->getMessage();
    }
})->middleware('auth');


Route::get('/google/connect', [GoogleCalendarController::class, 'connect'])->name('google.connect');
Route::get('/google/callback', [GoogleCalendarController::class, 'callback'])->name('google.callback');


require __DIR__.'/auth.php';
