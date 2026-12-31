<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Temporary UI routes - backend will replace with controllers
|--------------------------------------------------------------------------
| These GET routes only render placeholder Blade views so frontend work can
| start. They do not implement authentication, policies, or controller logic.
*/

Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');
Route::view('/forgot-password', 'auth.forgot-password')->name('password.request');

Route::view('/dashboard', 'dashboard.index')->name('dashboard');

Route::view('/monitors', 'monitors.index')->name('monitors.index');
Route::view('/monitors/create', 'monitors.create')->name('monitors.create');
Route::get('/monitors/{monitor}', function (string $monitor) {
    return view('monitors.show', ['monitor' => $monitor]);
})->name('monitors.show');
Route::get('/monitors/{monitor}/edit', function (string $monitor) {
    return view('monitors.edit', ['monitor' => $monitor]);
})->name('monitors.edit');

Route::view('/incidents', 'incidents.index')->name('incidents.index');
Route::get('/incidents/{incident}', function (string $incident) {
    return view('incidents.show', ['incident' => $incident]);
})->name('incidents.show');

Route::view('/alert-channels', 'alert-channels.index')->name('alert-channels.index');
Route::view('/alert-channels/create', 'alert-channels.create')->name('alert-channels.create');
Route::get('/alert-channels/{alertChannel}/edit', function (string $alertChannel) {
    return view('alert-channels.edit', ['alertChannel' => $alertChannel]);
})->name('alert-channels.edit');

Route::view('/alerts', 'alerts.index')->name('alerts.index');

Route::view('/workspaces/settings', 'workspaces.settings')->name('workspaces.settings');
Route::view('/workspaces/members', 'workspaces.members')->name('workspaces.members');

Route::get('/status/{slug}', function (string $slug) {
    return view('status.show', ['slug' => $slug]);
})->name('status.show');
