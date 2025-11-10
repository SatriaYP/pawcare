<?php
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('frontend.index'))->name('home');
Route::get('/about', fn() => view('frontend.about'));
Route::get('/services', fn() => view('frontend.services'));

require __DIR__ . '/auth.php';
require __DIR__ . '/profile.php';

Route::middleware(['auth', 'verified'])->group(function () {
    require __DIR__ . '/owner/pets.php';
    require __DIR__ . '/owner/appointments.php';
    require __DIR__ . '/owner/adoption.php';

    require __DIR__ . '/shelter/pets.php';
    require __DIR__ . '/shelter/appointments.php';
    require __DIR__ . '/shelter/adoption.php';

    require __DIR__ . '/vet/dashboard.php';
    require __DIR__ . '/vet/profile.php';
    require __DIR__ . '/vet/appointments.php';
});