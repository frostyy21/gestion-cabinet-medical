<?php

use App\Http\Controllers\{AuthController, CrudController};
use Illuminate\Support\Facades\Route;

// Pages publiques
Route::view('/', 'accueil')->name('accueil');
Route::view('/mentions-legales', 'mentions')->name('mentions');

// Connexion, 2FA et mot de passe oublié
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::view('/2fa', 'auth.2fa')->name('2fa');
    Route::post('/2fa', [AuthController::class, 'verify'])->middleware('throttle:5,1');
    Route::view('/mot-de-passe-oublie', 'auth.forgot')->name('password.request');
    Route::post('/mot-de-passe-oublie', [AuthController::class, 'sendLink'])->middleware('throttle:3,1');
    Route::get('/reset/{token}', fn(string $token) => view('auth.reset', compact('token')))->name('password.reset');
    Route::post('/reset', [AuthController::class, 'reset'])->name('password.update');
});

// Espace connecté
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::view('/tableau-de-bord', 'dashboard')->name('dashboard');
    Route::get('/creneaux-disponibles', [CrudController::class, 'creneaux'])->name('creneaux');

    $droits = [
        'role:admin,secretaire,medecin' => ['rendez-vous', 'patients'],
        'role:admin,secretaire' => ['medecins', 'disponibilites'],
        'role:admin,medecin' => ['consultations', 'medicaments', 'ordonnances', 'details'],
    ];

    foreach ($droits as $middleware => $resources) {
        Route::middleware($middleware)->group(function () use ($resources) {
            foreach ($resources as $res) {
                Route::controller(CrudController::class)
                    ->prefix($res)
                    ->name("$res.")
                    ->group(function () use ($res) {
                        Route::get('/', 'index')->name('index')->defaults('r', $res);
                        Route::get('/create', 'create')->name('create')->defaults('r', $res);
                        Route::post('/', 'store')->name('store')->defaults('r', $res);
                        Route::get('/{id}/edit', 'edit')->whereNumber('id')->name('edit')->defaults('r', $res);
                        Route::put('/{id}', 'update')->whereNumber('id')->name('update')->defaults('r', $res);
                        Route::delete('/{id}', 'destroy')->whereNumber('id')->name('destroy')->defaults('r', $res);
                    });
            }
        });
    }
});
